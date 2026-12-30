<?php
/**
 * Visitor counter at the bottom of every page: online now, today, this week, this month, this year, last year and in total.
 *
 * A visitor counts once a day. To tell visitors apart, the website keeps a code made from the address and the browser
 * with a random key. The key and all codes are deleted when the day is over. No cookies are used and no address is stored.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

/**
 * Names of the two tables: visitors for each day, and the codes of today.
 *
 * @return string[]
 */
function rc_visit_tables() {
	global $wpdb;
	return array( $wpdb->prefix . 'rc_visits', $wpdb->prefix . 'rc_visitors' );
}

add_action(
	'init',
	function () {
		if ( '1' === get_option( 'rc_visits_db' ) ) {
			return;
		}
		global $wpdb;
		list( $d, $v ) = rc_visit_tables();
		$c             = $wpdb->get_charset_collate();
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( "CREATE TABLE $d (\n  day date NOT NULL,\n  n int unsigned NOT NULL DEFAULT 0,\n  PRIMARY KEY  (day)\n) $c;" );
		dbDelta( "CREATE TABLE $v (\n  code char(32) NOT NULL,\n  day date NOT NULL,\n  seen int unsigned NOT NULL DEFAULT 0,\n  PRIMARY KEY  (code),\n  KEY seen (seen)\n) $c;" );
		update_option( 'rc_visits_db', '1' );
		add_option( 'rc_visits_since', wp_date( 'Y-m-d' ), '', false );
	}
);

// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared -- own tables with fixed names, always the current figures.

/**
 * The figures of the counter.
 *
 * @return int[]
 */
function rc_visit_figures() {
	global $wpdb;
	list( $d, $v ) = rc_visit_tables();
	$now           = new DateTimeImmutable( 'now', wp_timezone() );
	$back          = ( (int) $now->format( 'w' ) - (int) get_option( 'start_of_week', 1 ) + 7 ) % 7;
	$y             = (int) $now->format( 'Y' );
	$r             = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT SUM(IF(day=%s,n,0)) today, SUM(IF(day>=%s,n,0)) week, SUM(IF(day>=%s,n,0)) month, SUM(IF(day>=%s,n,0)) year, SUM(IF(day>=%s AND day<%s,n,0)) last, SUM(n) total FROM $d",
			$now->format( 'Y-m-d' ),
			$now->modify( '-' . $back . ' days' )->format( 'Y-m-d' ),
			$now->format( 'Y-m-01' ),
			$y . '-01-01',
			( $y - 1 ) . '-01-01',
			$y . '-01-01'
		),
		ARRAY_A
	);
	$o             = array( 'online' => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $v WHERE seen>%d", time() - 150 ) ) );
	foreach ( array( 'today', 'week', 'month', 'year', 'last', 'total' ) as $k ) {
		$o[ $k ] = isset( $r[ $k ] ) ? (int) $r[ $k ] : 0;
	}
	return $o;
}

/**
 * Counts the visitor of this request once a day and notes that he or she is online.
 */
function rc_visit_count() {
	global $wpdb;
	list( $d, $v ) = rc_visit_tables();
	$s             = function ( $k ) {
		return isset( $_SERVER[ $k ] ) ? substr( sanitize_text_field( wp_unslash( $_SERVER[ $k ] ) ), 0, 400 ) : '';
	};
	$ua            = $s( 'HTTP_USER_AGENT' );
	if ( '' === $ua || preg_match( '/bot|crawl|spider|slurp|preview|headless|lighthouse|monitor|curl|wget|python|scan/i', $ua ) ) {
		return;
	}
	$day = wp_date( 'Y-m-d' );
	$key = get_option( 'rc_visits_key' );
	if ( ! is_array( $key ) || $key['day'] !== $day ) {
		$key = array(
			'day' => $day,
			'key' => bin2hex( random_bytes( 16 ) ),
		);
		update_option( 'rc_visits_key', $key, false );
		$wpdb->query( $wpdb->prepare( "DELETE FROM $v WHERE day<>%s", $day ) );
	}
	// Behind a proxy the first address is the same for everyone, so the address it passes on belongs to the code too.
	$code = substr( hash_hmac( 'sha256', $s( 'REMOTE_ADDR' ) . '|' . $s( 'HTTP_CF_CONNECTING_IP' ) . '|' . $s( 'HTTP_X_FORWARDED_FOR' ) . '|' . $ua, $key['key'] ), 0, 32 );
	if ( $wpdb->query( $wpdb->prepare( "UPDATE $v SET seen=%d WHERE code=%s", time(), $code ) ) || $wpdb->get_var( $wpdb->prepare( "SELECT 1 FROM $v WHERE code=%s", $code ) ) ) {
		return;
	}
	if ( (int) $wpdb->get_var( "SELECT COUNT(*) FROM $v" ) >= 100000 ) { // Someone is flooding the counter.
		return;
	}
	if ( $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO $v (code,day,seen) VALUES (%s,%s,%d)", $code, $day, time() ) ) ) {
		$wpdb->query( $wpdb->prepare( "INSERT INTO $d (day,n) VALUES (%s,1) ON DUPLICATE KEY UPDATE n=n+1", $day ) );
	}
}
// phpcs:enable

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'bard-research/v1',
			'/visit',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true', // Open to every visitor: it only adds one to a counter, once a day.
				'args'                => array( 'own' => array( 'sanitize_callback' => 'absint' ) ),
				'callback'            => function ( $q ) {
					if ( '1' !== rc_set( 'visits_on' ) ) {
						return new WP_Error( 'off', 'Off', array( 'status' => 404 ) );
					}
					if ( ! $q['own'] ) {
						rc_visit_count();
					}
					$r = new WP_REST_Response( rc_visit_figures() );
					$r->header( 'Cache-Control', 'no-store' );
					return $r;
				},
			)
		);
	}
);

/**
 * The counter for the bottom of the page.
 *
 * @return string
 */
function rc_visits() {
	if ( '1' !== rc_set( 'visits_on' ) || '1' !== get_option( 'rc_visits_db' ) ) {
		return '';
	}
	$o = '';
	foreach ( rc_visit_figures() as $k => $n ) {
		$o .= '<li class="v-' . $k . '"><b data-nt data-v="' . $k . '">' . esc_html( number_format( $n ) ) . '</b><span>' . esc_html( rc_l( 'v_' . $k ) ) . '</span></li>';
	}
	return '<section class="vis dark" id="visitors" data-url="' . esc_url( rest_url( 'bard-research/v1/visit' ) ) . '"' . ( current_user_can( 'edit_posts' ) ? ' data-own="1"' : '' ) . '><div class="in"><div><h2>' . esc_html( rc_l( 'v_title' ) ) . '</h2><ul>' . $o . '</ul><p><span>' . esc_html( rc_l( 'v_since' ) ) . '</span> <span data-nt>' . esc_html( get_option( 'rc_visits_since' ) ) . '</span>. <span>' . esc_html( rc_l( 'v_note' ) ) . '</span></p></div></div></section>';
}

add_action(
	'admin_init',
	function () {
		if ( function_exists( 'wp_add_privacy_policy_content' ) ) {
			wp_add_privacy_policy_content( 'Bard Research', '<p>' . esc_html__( 'This website counts its visitors. To count each visitor once a day, it makes a code from the address and the browser with a random key. The key and the codes are deleted when a new day starts. The counter uses no cookies and does not store addresses.', 'researchcraft' ) . '</p>' );
		}
	}
);
