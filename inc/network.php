<?php
/**
 * The collaboration network: a map of the world and a list of institutions, [rc_network].
 * Map outlines: Natural Earth (public domain). Flags: flag-icons (MIT). Both come with the theme, so nothing is loaded from other websites.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

/**
 * Flag of a country, when the theme has it.
 *
 * @param string $c Two-letter code.
 * @return string
 */
function rc_flag( $c ) {
	return preg_match( '/^[a-z]{2}$/', $c ) && is_readable( get_template_directory() . '/assets/map/flags/' . $c . '.svg' ) ? '<img class="flg" src="' . esc_url( get_template_directory_uri() . '/assets/map/flags/' . $c . '.svg' ) . '" alt="" width="24" height="18" loading="lazy">' : '';
}

/**
 * First letters of a name, for an institution without a logo.
 *
 * @param string $n Name.
 * @return string
 */
function rc_initials( $n ) {
	if ( preg_match( '/\(([A-Z]{2,6})\)/', $n, $m ) ) {
		return $m[1];
	}
	$w = array_diff( preg_split( '/[^\p{L}\']+/u', $n, -1, PREG_SPLIT_NO_EMPTY ), array( 'The', 'the', 'of', 'and', 'for', 'in' ) );
	return implode( '', array_map( function ( $x ) { return mb_strtoupper( mb_substr( $x, 0, 1 ) ); }, array_slice( $w, 0, 4 ) ) ); // phpcs:ignore Generic.Functions.OpeningFunctionBraceKernighanRitchie
}

/**
 * The map and the list. [rc_network view="home"] shows the logos only, with a button to the Research page.
 *
 * @param array $a Attributes.
 * @return string
 */
function rc_network( $a = array() ) {
	static $done = false;
	$mini        = is_array( $a ) && isset( $a['view'] ) && 'home' === $a['view'];
	$cap         = $mini ? 24 : 12;
	$l           = $done || ! function_exists( 'rcc_country' ) ? array() : rc_items( 'rc_network' );
	$map         = json_decode( (string) file_get_contents( get_template_directory() . '/assets/map/world.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
	if ( ! $l || ! $map ) {
		return '';
	}
	$done = true;
	usort(
		$l,
		function ( $a, $b ) {
			$d = (int) rc_get( $b->ID, 'docs' ) - (int) rc_get( $a->ID, 'docs' );
			return $d ? $d : strcmp( $a->post_title, $b->post_title );
		}
	);
	$xy   = function ( $lat, $lon ) use ( $map ) { // Mercator, as in world.json.
		return array( ( $lon - $map['lon'] ) * $map['k'], ( $map['top'] - rad2deg( log( tan( M_PI / 4 + deg2rad( $lat ) / 2 ) ) ) ) * $map['k'] );
	};
	$c    = array();
	$list = '';
	foreach ( $l as $n => $p ) {
		$k  = rc_get( $p->ID, 'country' );
		$cn = rcc_country( $k );
		$t  = rc_text( $p->post_title );
		$dc = (int) rc_get( $p->ID, 'docs' );
		$u  = rc_post_pic( $p, 'medium' );
		$pl = rc_get( $p->ID, 'place' );
		$un = rc_get( $p->ID, 'units' );
		if ( '' !== $cn ) {
			$c += array( $k => array( 'n' => 0, 'p' => array(), 'name' => $cn ) ); // phpcs:ignore WordPress.Arrays
			++$c[ $k ]['n'];
			$la = rc_get( $p->ID, 'lat' );
			$lo = rc_get( $p->ID, 'lon' );
			if ( is_numeric( $la ) && is_numeric( $lo ) && abs( $la ) < 80 ) {
				$c[ $k ]['p'][] = $xy( (float) $la, (float) $lo );
			}
		}
		$list .= '<li data-c="' . esc_attr( $k ) . '" data-n="' . $dc . '"><span class="nl">' . ( $u ? '<img src="' . esc_url( $u ) . '" alt="" loading="lazy">' : '<span class="ni" aria-hidden="true" data-nt>' . esc_html( rc_get( $p->ID, 'short' ) ? rc_get( $p->ID, 'short' ) : rc_initials( $t ) ) . '</span>' ) . '</span><div><h3 data-nt>' . esc_html( $t ) . '</h3>' . ( '' !== $un ? '<p class="nu" data-nt>' . esc_html( $un ) . '</p>' : '' ) . '<p class="nc">' . rc_flag( $k ) . '<span>' . ( '' !== $pl ? '<span data-nt>' . esc_html( $pl ) . '</span>, ' : '' ) . '<span>' . esc_html( $cn ) . '</span></span></p>' . ( $dc ? '<p class="nd"><b data-nt>' . $dc . '</b> <span>' . esc_html( rc_l( 1 === $dc ? 'net_docs1' : 'net_docs' ) ) . '</span></p>' : '' ) . '</div></li>';
	}
	uasort(
		$c,
		function ( $a, $b ) {
			return $b['n'] - $a['n'] ? $b['n'] - $a['n'] : strcmp( $a['name'], $b['name'] );
		}
	);
	// One dot for each country, in the middle of its institutions. Dots that would cover each other move apart a little.
	$dot = array();
	foreach ( $c as $k => $v ) {
		if ( $v['p'] ) {
			$dot[ $k ] = array( array_sum( array_column( $v['p'], 0 ) ) / count( $v['p'] ), array_sum( array_column( $v['p'], 1 ) ) / count( $v['p'] ), 8.5 + 2.6 * sqrt( $v['n'] ) );
		}
	}
	for ( $i = 0; $i < 60; $i++ ) {
		foreach ( $dot as $a => $p ) {
			foreach ( $dot as $b => $q ) {
				$dx = $dot[ $b ][0] - $dot[ $a ][0];
				$dy = $dot[ $b ][1] - $dot[ $a ][1];
				$s  = sqrt( $dx * $dx + $dy * $dy );
				$m  = $dot[ $a ][2] + $dot[ $b ][2] + 1;
				if ( $a < $b && $s < $m ) {
					$s             = max( $s, .1 );
					$g             = ( $m - $s ) / 4 / $s;
					$dot[ $a ][0] -= $dx * $g;
					$dot[ $a ][1] -= $dy * $g;
					$dot[ $b ][0] += $dx * $g;
					$dot[ $b ][1] += $dy * $g;
				}
			}
		}
	}
	$land = '';
	foreach ( $map['c'] as $k => $path ) {
		$land .= '<path' . ( isset( $c[ $k ] ) ? ' class="on" data-c="' . esc_attr( $k ) . '"' : '' ) . ' d="' . esc_attr( $path ) . '"></path>';
	}
	// The offices with a place on the map. Each one stands on the dot of its country. Lines start at the nearer office.
	$hub = array();
	foreach ( array( 'Dhaka' => array( 'bd', 23.76, 90.36 ), 'Budapest' => array( 'hu', 47.47, 19.08 ) ) as $n => $h ) { // phpcs:ignore WordPress.Arrays
		foreach ( rc_offices() as $o ) {
			if ( isset( $o['name'] ) && false !== stripos( $o['name'], $n ) ) {
				$hub[ $h[0] ] = array( isset( $dot[ $h[0] ] ) ? $dot[ $h[0] ] : array_merge( $xy( $h[1], $h[2] ), array( 0 ) ), rc_text( $o['name'] ) );
			}
		}
	}
	$hub = $hub ? $hub : array( 'bd' => array( isset( $dot['bd'] ) ? $dot['bd'] : array_merge( $xy( 23.76, 90.36 ), array( 0 ) ), '' ) );
	$arc = '';
	if ( isset( $hub['bd'], $hub['hu'] ) ) {
		$p    = $hub['bd'][0];
		$q    = $hub['hu'][0];
		$arc .= sprintf( '<path class="hh" d="M%.1f %.1fQ%.1f %.1f %.1f %.1f"></path>', $p[0], $p[1], ( $p[0] + $q[0] ) / 2, ( $p[1] + $q[1] ) / 2 - abs( $q[0] - $p[0] ) * .3 - 12, $q[0], $q[1] );
	}
	$dots = '';
	$seen = array();
	foreach ( $dot as $k => $v ) {
		if ( ! isset( $hub[ $k ] ) ) {
			$to = null;
			foreach ( $hub as $h ) {
				if ( ! $to || hypot( $h[0][0] - $v[0], $h[0][1] - $v[1] ) < hypot( $to[0] - $v[0], $to[1] - $v[1] ) ) {
					$to = $h[0];
				}
			}
			$dx   = $v[0] - $to[0];
			$arc .= sprintf( '<path data-c="%s" d="M%.1f %.1fQ%.1f %.1f %.1f %.1f"></path>', esc_attr( $k ), $to[0], $to[1], ( $to[0] + $v[0] ) / 2, ( $to[1] + $v[1] ) / 2 - abs( $dx ) * .24 - 12, $v[0], $v[1] );
		}
		$dots .= sprintf( '<g data-c="%1$s" transform="translate(%2$.1f %3$.1f)"><circle class="pl" r="%4$.1f" style="animation-delay:-%6$.1fs"></circle><circle class="pl" r="%4$.1f" style="animation-delay:-%7$.1fs"></circle><circle class="ct" r="%4$.1f"></circle><text dy=".36em" data-nt>%5$d</text></g>', esc_attr( $k ), $v[0], $v[1], $v[2], $c[ $k ]['n'], count( $seen ) * .37, count( $seen ) * .37 + 1.2 );
		$seen[] = $k;
	}
	$pin = '';
	foreach ( $hub as $k => $h ) {
		$pin .= sprintf( '<g class="hq" transform="translate(%.1f %.1f)"><path d="M0 0C-3-7-9-10-9-17a9 9 0 0 1 18 0C9-10 3-7 0 0z"></path><circle cy="-17" r="3.4"></circle>%s</g>', $h[0][0], $h[0][1] - $h[0][2] + 2, '' !== $h[1] ? ( 'hu' === $k ? '<text class="ls" x="-13" y="-15">' : '<text y="-31">' ) . esc_html( $h[1] ) . '</text>' : '' );
	}
	$chip = '<button type="button" data-c="" aria-pressed="true"><span>' . esc_html( rc_l( 'net_all' ) ) . '</span> <b data-nt>' . count( $l ) . '</b></button>';
	foreach ( $c as $k => $v ) {
		$chip .= '<button type="button" data-c="' . esc_attr( $k ) . '" aria-pressed="false">' . rc_flag( $k ) . '<span>' . esc_html( $v['name'] ) . '</span> <b data-nt>' . $v['n'] . '</b></button>';
	}
	return '<div class="net' . ( $mini ? ' mini' : '' ) . '" id="net" data-cap="' . $cap . '"><div class="ns"><p><b data-nt>' . count( $l ) . '</b> <span>' . esc_html( rc_l( 'net_inst' ) ) . '</span></p><p><b data-nt>' . count( $c ) . '</b> <span>' . esc_html( rc_l( 'net_ctry' ) ) . '</span></p></div>'
		. '<div class="nm2"><div class="nw"><svg viewBox="0 0 ' . (int) $map['w'] . ' ' . (int) $map['h'] . '" role="img" aria-label="' . esc_attr( rc_l( 'net_map' ) ) . '"><g class="ld">' . $land . '</g><g class="ar">' . $arc . '</g><g class="dt">' . $dots . '</g>' . $pin . '</svg></div><p class="tip" hidden></p></div>'
		. '<p class="hint">' . esc_html( rc_l( 'net_hint' ) ) . ( count( $hub ) > 1 ? ' <span>' . esc_html( rc_l( 'net_two' ) ) . '</span>' : '' ) . '</p><div class="nk" role="group" aria-label="' . esc_attr( rc_l( 'net_pick' ) ) . '">' . $chip . '</div>'
		. ( $mini ? '' : '<p class="so"><label for="nsort">' . esc_html( rc_l( 'net_sort' ) ) . '</label> <select id="nsort"><option value="n">' . esc_html( rc_l( 'net_most' ) ) . '</option><option value="a">' . esc_html( rc_l( 'net_az' ) ) . '</option></select></p>' )
		. '<ul class="nls">' . $list . '</ul>' . ( $mini ? '<p class="go"><a class="btn" href="' . esc_url( rc_link( 'research' ) . '#collaboration-network' ) . '">' . esc_html( rc_l( 'net_full' ) ) . '</a></p>' : ( count( $l ) > $cap ? '<p class="go"><button type="button" class="btn nmr">' . esc_html( rc_l( 'net_more' ) ) . '</button></p>' : '' ) ) . '<p class="note">' . esc_html( rc_l( 'net_src' ) ) . '</p></div>';
}
add_shortcode( 'rc_network', 'rc_network' );

/**
 * Adds the institutions, the section on the Research page and on the home page, and a link under Research & Development in the main menu.
 * Projects & Collaboration moves under Research & Development as well.
 *
 * @param bool $save Whether to add them.
 * @return bool Whether there is something to add.
 */
function rc_seed_network( $save = true ) {
	$ids = (array) get_option( 'rc_pages', array() );
	if ( ! rc_core() || ! post_type_exists( 'rc_network' ) || get_option( 'rc_network_seeded' ) || empty( $ids['projects'] ) || empty( $ids['research'] ) ) {
		return false;
	}
	if ( ! $save ) {
		return true;
	}
	update_option( 'rc_network_seeded', 1, false ); // Once only, so a removed institution does not come back.
	$d = json_decode( (string) file_get_contents( get_template_directory() . '/inc/seed.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
	$w = $d['network'];
	foreach ( $w['items'] as $n => $i ) {
		$m = array( '_rc_seed' => 'network-' . ( $n + 1 ) );
		foreach ( array_diff_key( $i, array( 'name' => 1 ) ) as $k => $v ) {
			$m[ '_rc_' . $k ] = (string) $v;
		}
		wp_insert_post( wp_slash( array( 'post_type' => 'rc_network', 'post_status' => 'publish', 'post_title' => $i['name'], 'menu_order' => $n + 1, 'meta_input' => $m ) ) ); // phpcs:ignore WordPress.Arrays
	}
	// Research page: after the Ethical Review Board, or after the title. Home page: at the end.
	foreach ( array( 'research' => $w['section'], 'home' => $w['home'] ) as $k => $html ) { // phpcs:ignore WordPress.Arrays
		$p = ! empty( $ids[ $k ] ) ? get_post( $ids[ $k ] ) : null;
		if ( ! $p || false !== strpos( $p->post_content, '[rc_network' ) ) {
			continue;
		}
		$end  = "</section>\n<!-- /wp:group -->";
		$from = strpos( $p->post_content, '[rc_board' );
		$at   = 'home' === $k ? false : strpos( $p->post_content, $end, $from ? $from : 0 );
		$at   = false === $at ? strlen( rtrim( $p->post_content ) ) : $at + strlen( $end );
		wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => substr( $p->post_content, 0, $at ) . "\n\n" . $html . substr( $p->post_content, $at ) ) ) ); // phpcs:ignore WordPress.Arrays
	}
	$loc   = get_nav_menu_locations();
	$items = ! empty( $loc['primary'] ) ? (array) wp_get_nav_menu_items( $loc['primary'] ) : array();
	$top   = 0;
	foreach ( $items as $i ) {
		if ( 'page' === $i->object && (int) $i->object_id === (int) $ids['research'] && ! (int) $i->menu_item_parent ) {
			$top = (int) $i->ID;
		}
	}
	if ( $top ) {
		wp_update_nav_menu_item(
			$loc['primary'],
			0,
			array(
				'menu-item-title'     => wp_slash( $w['title'] ),
				'menu-item-status'    => 'publish',
				'menu-item-url'       => get_permalink( $ids['research'] ) . '#collaboration-network',
				'menu-item-type'      => 'custom',
				'menu-item-parent-id' => $top,
			)
		);
		foreach ( $items as $i ) {
			if ( 'page' === $i->object && (int) $i->object_id === (int) $ids['projects'] && ! (int) $i->menu_item_parent ) {
				update_post_meta( $i->ID, '_menu_item_menu_item_parent', (string) $top );
				wp_update_post(
					array(
						'ID'         => $i->ID,
						'menu_order' => count( $items ) + 2,
					)
				);
			}
		}
	}
	return true;
}

add_action(
	'admin_post_rc_network',
	function () {
		check_admin_referer( 'rc_network' );
		if ( ! current_user_can( 'switch_themes' ) || ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'researchcraft' ), 403 );
		}
		rc_seed_network();
		wp_safe_redirect( admin_url( 'edit.php?post_type=rc_network' ) );
		exit;
	}
);

add_action(
	'admin_notices',
	function () {
		$s = get_current_screen();
		if ( $s && 'appearance_page_rc-guide' === $s->id && current_user_can( 'switch_themes' ) && get_option( 'rc_setup_v2' ) && rc_seed_network( false ) ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'This version has a collaboration network with a map. The button adds the institutions, a section on the Research page and on the home page, and a link in the menu. Projects & Collaboration moves under Research & Development.', 'researchcraft' ) . '</p><p><a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=rc_network' ), 'rc_network' ) ) . '">' . esc_html__( 'Add the collaboration network', 'researchcraft' ) . '</a></p></div>';
		}
	}
);
