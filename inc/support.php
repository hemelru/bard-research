<?php
/**
 * The page "Support the Academy": its figures, its form, and the button in the main menu.
 * The form takes no payment. It writes an email or a WhatsApp message that the visitor sends.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

/**
 * What this website can count itself: papers, batches, institutions and countries.
 *
 * @return string
 */
function rc_facts() {
	$c = array();
	$n = rc_core() && post_type_exists( 'rc_network' ) ? rc_items( 'rc_network' ) : array();
	foreach ( $n as $p ) {
		$c[ rc_get( $p->ID, 'country' ) ] = 1;
	}
	unset( $c[''] );
	$o = '';
	foreach ( array( 'g_f1' => count( rc_papers() ), 'g_f2' => count( rc_core() ? rc_items( 'rc_batch' ) : array() ), 'g_f3' => count( $n ), 'g_f4' => count( $c ) ) as $k => $x ) { // phpcs:ignore WordPress.Arrays
		$o .= $x ? '<p><b data-nt>' . (int) $x . '</b> <span>' . esc_html( rc_l( $k ) ) . '</span></p>' : '';
	}
	return $o ? '<div class="spf">' . $o . '</div>' : '';
}
add_shortcode( 'rc_facts', 'rc_facts' );

add_shortcode(
	'rc_give',
	function () {
		$mail = rc_email();
		$wa   = rc_whatsapp( '' );
		if ( ! $mail && ! $wa ) {
			return '';
		}
		$set = function ( $name, $legend, $l ) {
			$o = '<fieldset><legend>' . esc_html( rc_l( $legend ) ) . '</legend><div class="spr">';
			$n = 0;
			foreach ( $l as $id => $k ) {
				$o .= '<label><input type="radio" name="' . esc_attr( $name ) . '" id="' . esc_attr( 'give-' . $id ) . '"' . ( $n++ ? '' : ' checked' ) . '><span>' . esc_html( rc_l( $k ) ) . '</span></label>';
			}
			return $o . '</div></fieldset>';
		};
		$sub = rc_l( 'g_sub' );
		return '<form class="spo" id="gf" data-m="' . esc_attr( $mail ) . '" data-w="' . esc_attr( $wa ) . '">'
			. $set( 'area', 'g_what', array( 'urgent' => 'g_urgent', 'training' => 'g_talent', 'internship' => 'g_intern', 'mentor' => 'g_mentor', 'workshop' => 'g_workshop', 'seminar' => 'g_seminar', 'conference' => 'g_conf', 'travel' => 'g_travel', 'general' => 'g_need' ) ) // phpcs:ignore WordPress.Arrays
			. $set( 'way', 'g_how', array( 'once' => 'g_once', 'month' => 'g_month', 'person' => 'g_person', 'study' => 'g_study', 'time' => 'g_time', 'things' => 'g_things', 'host' => 'g_host' ) ) // phpcs:ignore WordPress.Arrays
			. '<div class="sp2"><label>' . esc_html( rc_l( 'g_name' ) ) . '<input type="text" name="name" autocomplete="name"></label><label>' . esc_html( rc_l( 'g_amount' ) ) . '<input type="text" name="amount" autocomplete="off"></label></div><label>' . esc_html( rc_l( 'g_msg' ) ) . '<textarea name="msg" rows="4"></textarea></label>'
			. '<p class="go">' . ( $mail ? '<a class="btn" data-k="m" href="' . esc_url( 'mailto:' . $mail . '?subject=' . rawurlencode( $sub ) ) . '">' . esc_html( rc_l( 'g_mail' ) ) . '</a>' : '' ) . ( $wa ? '<a class="btn alt" data-k="w" target="_blank" rel="noopener noreferrer" href="' . esc_url( rc_whatsapp( $sub ) ) . '">' . esc_html( rc_l( 'g_wa' ) ) . '</a>' : '' ) . '</p>'
			. '<p class="note">' . esc_html( rc_l( 'g_open' ) ) . '</p><p class="note spn">' . esc_html( rc_l( 'g_safe' ) ) . '</p><span hidden class="gsub">' . esc_html( $sub ) . '</span></form>';
	}
);

/**
 * Adds the page and its button at the end of the main menu.
 *
 * @param bool $save Whether to add them.
 * @return bool Whether there is something to add.
 */
function rc_seed_support( $save = true ) {
	$ids = (array) get_option( 'rc_pages', array() );
	if ( ! rc_core() || get_option( 'rc_support_seeded' ) || empty( $ids['home'] ) ) {
		return false;
	}
	if ( ! $save ) {
		return true;
	}
	update_option( 'rc_support_seeded', 1, false ); // Once only, so a removed page does not come back.
	$d = json_decode( (string) file_get_contents( get_template_directory() . '/inc/seed.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
	$s = $d['support'];

	$ids['support'] = (int) wp_insert_post(
		wp_slash(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'post_title'     => $s['title'],
				'post_name'      => $s['slug'],
				'post_excerpt'   => $s['description'],
				'post_content'   => strtr( $s['body'], array( '{{assets}}' => get_template_directory_uri() . '/assets', '{{board}}' => esc_url( rc_link( 'board' ) ) ) ), // phpcs:ignore WordPress.Arrays
				'menu_order'     => 10,
				'comment_status' => 'closed',
				'page_template'  => 'templates/sections.php',
				'meta_input'     => array( '_rc_seed' => 'page-support' ),
			)
		)
	);
	update_option( 'rc_pages', $ids );
	$loc = get_nav_menu_locations();
	if ( ! empty( $loc['primary'] ) ) {
		wp_update_nav_menu_item(
			$loc['primary'],
			0,
			array(
				'menu-item-title'     => wp_slash( $s['title'] ),
				'menu-item-status'    => 'publish',
				'menu-item-object-id' => $ids['support'],
				'menu-item-object'    => 'page',
				'menu-item-type'      => 'post_type',
				'menu-item-classes'   => 'sup',
			)
		);
	}
	return true;
}

add_action(
	'admin_post_rc_support',
	function () {
		check_admin_referer( 'rc_support' );
		if ( ! current_user_can( 'switch_themes' ) || ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'researchcraft' ), 403 );
		}
		rc_seed_support();
		wp_safe_redirect( admin_url( 'edit.php?post_type=page' ) );
		exit;
	}
);

add_action(
	'admin_notices',
	function () {
		$s = get_current_screen();
		if ( $s && 'appearance_page_rc-guide' === $s->id && current_user_can( 'switch_themes' ) && get_option( 'rc_setup_v2' ) && rc_seed_support( false ) ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'This version has a page where people can support the Academy. The button adds the page and a link at the end of the main menu.', 'researchcraft' ) . '</p><p><a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=rc_support' ), 'rc_support' ) ) . '">' . esc_html__( 'Add the support page', 'researchcraft' ) . '</a></p></div>';
		}
	}
);
