<?php
/**
 * First activation: creates the pages, menus and starter content from inc/seed.json, a file that comes with the theme.
 * Each item is marked, so a run that was cut short can be repeated without making anything twice.
 * Nothing that already exists on the site is deleted. Earlier pages that have an address the new pages need move to old-..., see rc_free_slugs().
 * The papers, partners and other lists need the Bangladesh Academy for Research and Development Core plugin; without it the setup waits for the plugin.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_switch_theme',
	function () {
		if ( get_option( 'rc_setup_v2' ) ) {
			rc_front( true );
		} elseif ( rc_core() ) {
			rc_setup();
		} else {
			update_option( 'rc_auto_setup', 1, false );
		}
	}
);

// The setup runs as soon as the plugin is active, for example when it was activated after the theme.
add_action(
	'admin_init',
	function () {
		if ( rc_core() && get_option( 'rc_auto_setup' ) && ! get_option( 'rc_setup_v2' ) && current_user_can( 'switch_themes' ) && ! wp_doing_ajax() ) {
			delete_option( 'rc_auto_setup' );
			rc_setup();
		}
	}
);
// When another theme is chosen, the old home page setting comes back.
add_action(
	'switch_theme',
	function () {
		rc_front( false );
	}
);

/**
 * Puts the section about the Ethical Board on the Research page, after the title of the page.
 *
 * @param bool $save Whether to add it.
 * @return bool Whether it is missing.
 */
function rc_board_section( $save = true ) {
	$ids = (array) get_option( 'rc_pages', array() );
	$p   = ! empty( $ids['research'] ) && ! empty( $ids['board'] ) ? get_post( $ids['research'] ) : null;
	if ( ! $p || false !== strpos( $p->post_content, '[rc_board' ) ) {
		return false;
	}
	if ( $save ) {
		$d   = json_decode( (string) file_get_contents( get_template_directory() . '/inc/seed.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
		$end = "</section>\n<!-- /wp:group -->";
		$at  = strpos( $p->post_content, $end );
		$at  = false === $at ? strlen( $p->post_content ) : $at + strlen( $end );
		wp_update_post(
			wp_slash(
				array(
					'ID'           => $p->ID,
					'post_content' => substr( $p->post_content, 0, $at ) . "\n\n" . $d['board']['section'] . substr( $p->post_content, $at ),
				)
			)
		);
	}
	return true;
}

/**
 * Adds the Ethical Board: its page, its members and a link under Research & Development in the main menu.
 *
 * @param bool $save Whether to add them.
 * @return bool Whether there is something to add.
 */
function rc_seed_board( $save = true ) {
	$ids = (array) get_option( 'rc_pages', array() );
	if ( ! rc_core() || ! post_type_exists( 'rc_board' ) || get_option( 'rc_board_seeded' ) || empty( $ids['research'] ) ) {
		return false;
	}
	if ( ! $save ) {
		return true;
	}
	update_option( 'rc_board_seeded', 1, false ); // Once only, so a removed page or member does not come back.
	$d = json_decode( (string) file_get_contents( get_template_directory() . '/inc/seed.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
	$b = $d['board'];
	foreach ( $b['members'] as $n => $p ) {
		wp_insert_post(
			wp_slash(
				array(
					'post_type'    => 'rc_board',
					'post_status'  => 'publish',
					'post_title'   => $p['name'],
					'post_name'    => $p['slug'],
					'post_content' => $p['body'],
					'menu_order'   => $n + 1,
					'meta_input'   => array(
						'_rc_seed'     => 'board-' . $p['slug'],
						'_rc_role'     => $p['role'],
						'_rc_overview' => $p['overview'],
						'_rc_file'     => $p['file'],
					),
				)
			)
		);
	}
	$ids['board'] = (int) wp_insert_post(
		wp_slash(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'post_title'     => $b['title'],
				'post_name'      => $b['slug'],
				'post_excerpt'   => $b['description'],
				'post_content'   => $b['body'],
				'menu_order'     => 9,
				'comment_status' => 'closed',
				'page_template'  => 'templates/sections.php',
				'meta_input'     => array( '_rc_seed' => 'page-board' ),
			)
		)
	);
	update_option( 'rc_pages', $ids );
	rc_board_section();
	$loc = get_nav_menu_locations();
	foreach ( ! empty( $loc['primary'] ) ? (array) wp_get_nav_menu_items( $loc['primary'] ) : array() as $i ) {
		if ( 'page' === $i->object && (int) $i->object_id === (int) $ids['research'] && ! (int) $i->menu_item_parent ) {
			wp_update_nav_menu_item(
				$loc['primary'],
				0,
				array(
					'menu-item-title'     => wp_slash( $b['title'] ),
					'menu-item-status'    => 'publish',
					'menu-item-object-id' => $ids['board'],
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-parent-id' => $i->ID,
				)
			);
			break;
		}
	}
	return true;
}

/**
 * Makes the theme's Home page the front page, or brings back the earlier setting.
 *
 * @param bool $on True when the theme is switched on.
 */
function rc_front( $on ) {
	$p = (array) get_option( 'rc_pages', array() );
	if ( $on && ! empty( $p['home'] ) ) {
		if ( (int) get_option( 'page_on_front' ) === (int) $p['home'] && 'page' === get_option( 'show_on_front' ) ) {
			return; }
		update_option( 'rc_front_before', array( get_option( 'show_on_front' ), (int) get_option( 'page_on_front' ), (int) get_option( 'page_for_posts' ) ) );
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $p['home'] );
		if ( ! empty( $p['blog'] ) && 'publish' === get_post_status( $p['blog'] ) ) {
			update_option( 'page_for_posts', (int) $p['blog'] );
		}
		rc_swap_slugs( true );
		return;
	}
	$b = get_option( 'rc_front_before' );
	if ( ! $on && is_array( $b ) ) {
		update_option( 'show_on_front', $b[0] );
		update_option( 'page_on_front', $b[1] );
		update_option( 'page_for_posts', isset( $b[2] ) ? $b[2] : 0 );
		rc_swap_slugs( false );
	}
}

/**
 * Gives a page another address, without touching anything else of it.
 *
 * @param int    $id   Page ID.
 * @param string $slug Last part of the address.
 */
function rc_set_slug( $id, $slug ) {
	global $wpdb;
	$wpdb->update( $wpdb->posts, array( 'post_name' => $slug ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- the page must keep its date and its page builder data.
	clean_post_cache( $id );
}

/**
 * Before the first setup: pages of the earlier website that have an address the new pages need, such as /blog/, move to /old-blog/.
 * They keep their content. When another theme is chosen, they get their address back.
 *
 * @param array $d Content of seed.json.
 */
function rc_free_slugs( $d ) {
	$l = array( $d['board']['slug'], $d['support']['slug'], $d['blog']['slug'] );
	foreach ( $d['pages'] as $k => $p ) {
		if ( 'home' !== $k ) { // The home page has no address of its own.
			$l[] = $p['slug'];
		}
	}
	$o = (array) get_option( 'rc_old_slugs', array() );
	foreach ( $l as $s ) {
		$p = get_page_by_path( $s );
		if ( $p && ! get_post_meta( $p->ID, '_rc_seed', true ) ) {
			rc_set_slug( $p->ID, wp_unique_post_slug( 'old-' . $s, $p->ID, $p->post_status, 'page', 0 ) );
			$o[ $p->ID ] = $s;
		}
	}
	if ( $o ) {
		update_option( 'rc_old_slugs', $o, false );
	}
}

/**
 * Exchanges the addresses of the earlier pages and the new ones when the theme is switched off or on again.
 *
 * @param bool $on True when the theme is switched on.
 */
function rc_swap_slugs( $on ) {
	$ids = array_map( 'intval', (array) get_option( 'rc_pages', array() ) );
	foreach ( (array) get_option( 'rc_old_slugs', array() ) as $id => $s ) {
		$old = get_post( $id );
		$now = get_page_by_path( $on ? 'new-' . $s : $s );
		if ( ! $old || 'page' !== $old->post_type || 'trash' === $old->post_status || ! $now || ! in_array( (int) $now->ID, $ids, true ) ) {
			continue;
		}
		if ( $on && $old->post_name === $s ) {
			rc_set_slug( $old->ID, 'old-' . $s );
			rc_set_slug( $now->ID, $s );
		} elseif ( ! $on ) {
			rc_set_slug( $now->ID, 'new-' . $s );
			rc_set_slug( $old->ID, $s );
		}
	}
}

add_action(
	'admin_notices',
	function () {
		$s = get_current_screen();
		if ( ! $s || 'appearance_page_rc-guide' !== $s->id || ! current_user_can( 'edit_pages' ) ) {
			return;
		}
		$l = '';
		foreach ( array_keys( (array) get_option( 'rc_old_slugs', array() ) ) as $id ) {
			if ( 'publish' === get_post_status( $id ) ) {
				$l .= '<li><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a> (' . esc_html( wp_parse_url( get_permalink( $id ), PHP_URL_PATH ) ) . ') <a href="' . esc_url( (string) get_edit_post_link( $id ) ) . '">' . esc_html__( 'Edit', 'researchcraft' ) . '</a></li>';
			}
		}
		if ( $l ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'These pages of your earlier website moved to a new address, because the new pages use the old one. They are still public. When you do not need them any more, set them to draft or delete them.', 'researchcraft' ) . '</p><ul class="ul-disc">' . $l . '</ul></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		}
	}
);

/**
 * Creates the starter content. Runs once; can be repeated safely.
 */
function rc_setup() {
	if ( ! rc_core() ) {
		return;
	}
	$file = get_template_directory() . '/inc/seed.json';
	$d    = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
	if ( ! is_array( $d ) || empty( $d['pages'] ) ) {
		return;
	}
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 300 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions -- many items on a slow host.
	}
	// The starter text is the theme's own file, so the HTML filters are paused while it is saved
	// (without this "R&D" could be stored as "R&amp;D"). They are restored even if something fails.
	kses_remove_filters();
	try {
		rc_seed( $d );
	} finally {
		kses_init();
		wp_defer_term_counting( false );
	}
}

/**
 * Saves the starter content.
 *
 * @param array $d Content of seed.json.
 */
function rc_seed( $d ) {
	wp_defer_term_counting( true );
	if ( ! get_option( 'permalink_structure' ) ) { // Readable addresses, unless the site already has its own setting.
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
		flush_rewrite_rules();
	}

	// Items left by version 1 of this theme become drafts, so nothing appears twice.
	if ( get_option( 'rc_setup_done' ) && ! get_option( 'rc_setup_started' ) ) {
		foreach ( get_posts(
			array(
				'post_type'      => array_keys( rc_types() ),
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
			)
		) as $id ) {
			wp_update_post(
				array(
					'ID'          => $id,
					'post_status' => 'draft',
				)
			); }
	}
	update_option( 'rc_setup_started', 1, false );
	rc_free_slugs( $d );

	$find = function ( $key ) {
		$f = get_posts( array( 'post_type' => array_merge( array( 'page' ), array_keys( rc_types() ) ), 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => '_rc_seed', 'meta_value' => $key ) ); // phpcs:ignore
		return $f ? (int) $f[0] : 0;
	};
	$add  = function ( $key, $type, $title, $order, $meta, $body = '', $more = array() ) use ( $find ) {
		$id = $find( $key );
		if ( $id ) {
			return $id; }
		$m = array( '_rc_seed' => $key );
		foreach ( $meta as $k => $v ) {
			$m[ '_rc_' . $k ] = $v; }
		return (int) wp_insert_post(
			wp_slash(
				$more + array(
					'post_type'    => $type,
					'post_status'  => 'publish',
					'post_title'   => $title,
					'menu_order'   => $order,
					'post_content' => $body,
					'meta_input'   => $m,
				)
			)
		);
	};
	$meta = function ( $t, $a ) {
		foreach ( $a as $k => $v ) {
			if ( '' !== $v && ! metadata_exists( 'term', $t, 'rc_' . $k ) ) {
				update_term_meta( $t, 'rc_' . $k, $v );
			}
		} };

	// Pages first: the other texts link to them.
	$ids = array();
	$i   = 0;
	foreach ( $d['pages'] as $k => $p ) {
		$ids[ $k ] = $add(
			'page-' . $k,
			'page',
			$p['title'],
			++$i,
			array(),
			'',
			array(
				'post_name'      => $p['slug'],
				'post_excerpt'   => $p['description'],
				'comment_status' => 'closed',
				'page_template'  => 'templates/sections.php',
			)
		);
	}
	update_option( 'rc_pages', $ids );
	$link = function ( $s ) use ( $ids ) {
		return preg_replace_callback(
			'/\{\{(\w+)\}\}/',
			function ( $m ) use ( $ids ) {
				return 'home' === $m[1] ? home_url( '/' ) : esc_url( get_permalink( $ids[ $m[1] ] ) );
			},
			$s
		);
	};
	foreach ( $d['pages'] as $k => $p ) {
		if ( '' === get_post_field( 'post_content', $ids[ $k ] ) ) {
			wp_update_post(
				wp_slash(
					array(
						'ID'           => $ids[ $k ],
						'post_content' => $link( $p['body'] ),
					)
				)
			); }
	}
	rc_front( true );

	$sub = array();
	$pub = array();
	$par = array();
	foreach ( $d['subjects'] as $n => $s ) {
		$sub[ $n + 1 ] = rc_term( $s, 'rc_subject' );
		$meta( $sub[ $n + 1 ], array( 'order' => $n + 1 ) ); }
	foreach ( $d['publishers'] as $k => $p ) {
		$pub[ $k ] = rc_term( $p['name'], 'rc_publisher' );
		$meta(
			$pub[ $k ],
			array(
				'file'   => $p['file'],
				'colour' => $p['colour'],
				'text'   => $p['text'],
			)
		); }
	foreach ( $d['journals'] as $n => $j ) {
		$meta(
			rc_term( $n, 'rc_journal' ),
			array(
				'publisher' => $pub[ $j['publisher'] ],
				'file'      => $j['file'],
				'cover_file' => isset( $j['cover'] ) ? $j['cover'] : '',
				'full'      => $j['full'] ? $j['full'] : '',
				'colour'    => $j['colour'],
				'scopus'    => $j['scopus'],
				'ajg'       => $j['ajg'],
				'abdc'      => $j['abdc'],
				'wos'       => $j['wos'],
				'impact'    => $j['impact'],
			)
		);
	}
	foreach ( $d['partners'] as $n => $p ) {
		$par[ $p['id'] ] = $add(
			'partner-' . $p['id'],
			'rc_partner',
			$p['name'],
			$n + 1,
			array_diff_key(
				$p,
				array(
					'id'   => 1,
					'name' => 1,
				)
			)
		);
	}
	foreach ( $d['papers'] as $p ) {
		$key = 'paper-' . md5( $p['doi'] );
		if ( $find( $key ) ) {
			continue; }
		$id = $add(
			$key,
			'rc_paper',
			$p['title'],
			0,
			array(
				'doi'      => $p['doi'],
				'date'     => $p['date'],
				'main'     => $sub[ $p['subjects'][0] ],
				'home'     => empty( $p['home'] ) ? '0' : '1',
				'featured' => isset( $p['pos'] ) ? '1' : '0',
				'pos'      => $p['pos'] ?? 0,
				'art'      => $p['art'] ?? 0,
				'cover'    => $p['cover'] ?? '',
				'sdg'      => $p['sdg'] ?? '',
				'authors'  => $p['authors'] ?? '',
				'unis'     => $p['unis'] ?? '',
			)
		);
		wp_set_object_terms(
			$id,
			array_map(
				function ( $s ) use ( $sub ) {
					return (int) $sub[ $s ];
				},
				$p['subjects']
			),
			'rc_subject'
		);
		rc_set_journal( $id, $p['journal'], '', true );
		foreach ( $p['partners'] as $k ) {
			add_post_meta( $id, '_rc_partner', $par[ $k ] ); }
	}
	foreach ( $d['people'] as $p ) {
		$m               = array_diff_key(
			$p,
			array(
				'id'   => 1,
				'name' => 1,
				'body' => 1,
			)
		);
		$m['teach']      = $p['instructor'];
		$m['about']      = $p['about'] ? '1' : '0';
		$m['instructor'] = $p['instructor'] ? '1' : '0';
		$add( 'person-' . $p['id'], 'rc_person', $p['name'], $p['about'] ? $p['about'] : 9, $m, $p['body'] );
	}
	foreach ( $d['batches'] as $n => $b ) {
		$add(
			'batch-' . ( $n + 1 ),
			'rc_batch',
			$b['title'],
			$n + 1,
			array_diff_key(
				$b,
				array(
					'title' => 1,
					'body'  => 1,
				)
			),
			$link( $b['body'] )
		); }
	foreach ( $d['events'] as $n => $e ) {
		$add( 'event-' . ( $n + 1 ), 'rc_event', $e[0], $n + 1, array(), $link( $e[1] ) ); }
	foreach ( $d['jobs'] as $n => $j ) {
		$add(
			'job-' . ( $n + 1 ),
			'rc_job',
			$j[0],
			$n + 1,
			array(
				'kind' => $j[1],
				'soon' => '1',
			)
		); }
	foreach ( $d['faqs'] as $n => $q ) {
		$add( 'faq-' . ( $n + 1 ), 'rc_faq', $q[1], $n + 1, array( 'group' => $q[0] ), $link( $q[2] ) ); }

	rc_seed_reviews();

	$menu           = function ( $name, $items ) {
		$m = wp_get_nav_menu_object( $name );
		if ( $m ) {
			return $m->term_id; }
		$m = wp_create_nav_menu( $name );
		if ( is_wp_error( $m ) ) {
			return 0; }
		foreach ( $items as $i ) {
			wp_update_nav_menu_item(
				$m,
				0,
				wp_slash(
					array(
						'menu-item-title'   => $i[0],
						'menu-item-status'  => 'publish',
						'menu-item-classes' => $i[2] ?? '',
					) + ( is_int( $i[1] ) ? array(
						'menu-item-object-id' => $i[1],
						'menu-item-object'    => 'page',
						'menu-item-type'      => 'post_type',
					) : array(
						'menu-item-url'  => $i[1],
						'menu-item-type' => 'custom',
					) )
				)
			);
		}
		return $m;
	};
	$loc            = get_theme_mod( 'nav_menu_locations', array() );
	$loc['primary'] = $menu(
		'Bangladesh Academy for Research and Development website menu',
		array(
			array( 'Home', $ids['home'] ),
			array( 'About', $ids['about'] ),
			array( 'Research & Development', $ids['research'], 'w2' ),
			array( 'Projects & Collaboration', $ids['projects'], 'w2' ),
			array( 'Training', $ids['training'] ),
			array( 'Publications', $ids['publications'] ),
			array( 'Events', $ids['events'] ),
			array( 'Contact', '#contact' ),
			array( 'FAQ', '#faq', 'nf' ),
			array( 'My account', $ids['account'], 'ac' ),
		)
	);
	$loc['footer']  = $menu( 'Bangladesh Academy for Research and Development website footer', array( array( 'FAQ', '#faq' ), array( 'Projects & Collaboration', $ids['projects'] ), array( 'Career', $ids['career'] ) ) );
	set_theme_mod( 'nav_menu_locations', $loc );
	rc_seed_board();
	rc_seed_network();
	rc_seed_support();
	rc_seed_about();
	rc_seed_blog();
	update_option( 'rc_setup_v2', RC_VER );
}

/**
 * Adds the reviews that come with the theme, once. Needs the Reviews type of the plugin.
 */
function rc_seed_reviews() {
	if ( ! isset( rc_types()['rc_review'] ) || RC_VER === get_option( 'rc_reviews_checked' ) ) {
		return;
	}
	$d = json_decode( (string) file_get_contents( get_template_directory() . '/inc/seed.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
	$done = get_option( 'rc_reviews_seeded', array() ); // IDs already added, so a removed review does not come back.
	$done = is_array( $done ) ? $done : array( 'vasa' );
	update_option( 'rc_reviews_checked', RC_VER, false );
	foreach ( ! empty( $d['reviews'] ) ? $d['reviews'] : array() as $n => $r ) {
		if ( in_array( $r['id'], $done, true ) ) {
			continue;
		}
		$done[] = $r['id'];
		wp_insert_post(
			wp_slash(
				array(
					'post_type'   => 'rc_review',
					'post_status' => 'publish',
					'post_title'  => $r['name'],
					'menu_order'  => $n + 1,
					'meta_input'  => array(
						'_rc_seed' => 'review-' . $r['id'],
						'_rc_role' => $r['role'],
						'_rc_text' => $r['text'],
						'_rc_file' => $r['file'],
					),
				)
			)
		);
	}
	update_option( 'rc_reviews_seeded', $done, false );
}

// Papers that came with an earlier version get their development goals once. Papers that already have the field stay as they are.
add_action(
	'admin_init',
	function () {
		if ( ! get_option( 'rc_setup_v2' ) || get_option( 'rc_sdg_done' ) || ! function_exists( 'rcc_sdgs' ) || ! current_user_can( 'switch_themes' ) || wp_doing_ajax() ) {
			return;
		}
		update_option( 'rc_sdg_done', 1, false );
		$d = json_decode( (string) file_get_contents( get_template_directory() . '/inc/seed.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
		$g = array_column( $d['papers'], 'sdg', 'doi' );
		foreach ( rc_papers() as $p ) {
			$doi = rc_get( $p->ID, 'doi' );
			if ( isset( $g[ $doi ] ) && ! metadata_exists( 'post', $p->ID, '_rc_sdg' ) ) {
				update_post_meta( $p->ID, '_rc_sdg', $g[ $doi ] );
			}
		}
	}
);

// Original covers of journals that came with this version. A cover chosen in the dashboard stays.
add_action(
	'admin_init',
	function () {
		if ( ! get_option( 'rc_setup_v2' ) || RC_VER === get_option( 'rc_covers_done' ) || ! rc_core() || ! current_user_can( 'switch_themes' ) || wp_doing_ajax() ) {
			return;
		}
		update_option( 'rc_covers_done', RC_VER, false );
		$d = json_decode( (string) file_get_contents( get_template_directory() . '/inc/seed.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
		foreach ( $d['journals'] as $n => $j ) {
			$t = isset( $j['cover'] ) ? get_term_by( 'name', $n, 'rc_journal' ) : null;
			if ( ! $t && isset( $j['cover'] ) ) {
				$t = get_term_by( 'name', esc_html( $n ), 'rc_journal' );
			}
			if ( $t && ! metadata_exists( 'term', $t->term_id, 'rc_cover_file' ) ) {
				update_term_meta( $t->term_id, 'rc_cover_file', $j['cover'] );
			}
			if ( $t && $j['file'] && ! metadata_exists( 'term', $t->term_id, 'rc_file' ) ) {
				update_term_meta( $t->term_id, 'rc_file', $j['file'] );
			}
		}
	}
);

// French and Arabic came later: a site that offered every earlier language gets them once.
add_action(
	'admin_init',
	function () {
		if ( ! get_option( 'rc_setup_v2' ) || get_option( 'rc_langs_done' ) || ! current_user_can( 'switch_themes' ) || wp_doing_ajax() ) {
			return;
		}
		update_option( 'rc_langs_done', 1, false );
		$s = (array) get_option( 'rc_settings', array() );
		if ( isset( $s['langs'] ) && ! array_diff( array( 'de', 'hu', 'bn' ), (array) $s['langs'] ) ) {
			$s['langs'] = array( 'de', 'hu', 'bn', 'fr', 'ar' );
			remove_filter( 'sanitize_option_rc_settings', 'rc_sanitize_settings' ); // It only accepts the settings form.
			update_option( 'rc_settings', $s );
			add_filter( 'sanitize_option_rc_settings', 'rc_sanitize_settings' );
		}
	}
);

// The same for Chinese and Spanish.
add_action(
	'admin_init',
	function () {
		if ( ! get_option( 'rc_setup_v2' ) || get_option( 'rc_langs_done2' ) || ! current_user_can( 'switch_themes' ) || wp_doing_ajax() ) {
			return;
		}
		update_option( 'rc_langs_done2', 1, false );
		$s = (array) get_option( 'rc_settings', array() );
		if ( isset( $s['langs'] ) && ! array_diff( array( 'de', 'hu', 'bn', 'fr', 'ar' ), (array) $s['langs'] ) ) {
			$s['langs'] = array( 'de', 'hu', 'bn', 'fr', 'ar', 'zh', 'es' );
			remove_filter( 'sanitize_option_rc_settings', 'rc_sanitize_settings' ); // It only accepts the settings form.
			update_option( 'rc_settings', $s );
			add_filter( 'sanitize_option_rc_settings', 'rc_sanitize_settings' );
		}
	},
	11
);

// The same for authors and universities.
add_action(
	'admin_init',
	function () {
		if ( ! get_option( 'rc_setup_v2' ) || get_option( 'rc_authors_done' ) || ! rc_core() || ! current_user_can( 'switch_themes' ) || wp_doing_ajax() ) {
			return;
		}
		update_option( 'rc_authors_done', 1, false );
		$d = json_decode( (string) file_get_contents( get_template_directory() . '/inc/seed.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
		$g = array_column( $d['papers'], null, 'doi' );
		foreach ( rc_papers() as $p ) {
			$doi = rc_get( $p->ID, 'doi' );
			foreach ( isset( $g[ $doi ] ) ? array( 'authors', 'unis' ) : array() as $k ) {
				if ( ! metadata_exists( 'post', $p->ID, '_rc_' . $k ) ) {
					update_post_meta( $p->ID, '_rc_' . $k, wp_slash( $g[ $doi ][ $k ] ) );
				}
			}
		}
	}
);

// Sites that were set up before the theme had reviews get them once, after the plugin is updated.
add_action(
	'admin_init',
	function () {
		if ( get_option( 'rc_setup_v2' ) && RC_VER !== get_option( 'rc_reviews_checked' ) && current_user_can( 'switch_themes' ) && ! wp_doing_ajax() ) {
			rc_seed_reviews();
		}
	}
);

add_action(
	'admin_post_rc_setup',
	function () {
		check_admin_referer( 'rc_setup' );
		if ( current_user_can( 'switch_themes' ) ) {
			rc_setup();
		}
		wp_safe_redirect( admin_url( 'themes.php?page=rc-guide' ) );
		exit;
	}
);

add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'switch_themes' ) || ! rc_core() ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! get_option( 'rc_setup_v2' ) ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'The Bangladesh Academy for Research and Development starter content is not complete yet.', 'researchcraft' ) . ' <a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=rc_setup' ), 'rc_setup' ) ) . '">' . esc_html__( 'Finish the setup', 'researchcraft' ) . '</a></p></div>';
		} elseif ( $screen && 'themes' === $screen->id && isset( $_GET['activated'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only decides whether to show a message.
			echo '<div class="notice notice-success"><p>' . esc_html__( 'The Bangladesh Academy for Research and Development pages, papers and menus are ready.', 'researchcraft' ) . ' <a href="' . esc_url( admin_url( 'themes.php?page=rc-guide' ) ) . '">' . esc_html__( 'Open the guide', 'researchcraft' ) . '</a></p></div>';
		}
	}
);

// Version 3.6 keeps only the papers that Scopus lists for the Academy. A site set up earlier is brought in line once.
// The other papers go to the trash, where they can be restored.
add_action(
	'admin_init',
	function () {
		if ( ! get_option( 'rc_setup_v2' ) || get_option( 'rc_scopus_done' ) || ! rc_core() || ! current_user_can( 'switch_themes' ) || wp_doing_ajax() ) {
			return;
		}
		update_option( 'rc_scopus_done', 1, false );
		$d    = json_decode( (string) file_get_contents( get_template_directory() . '/inc/seed.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
		$have = array();
		foreach ( get_posts( array( 'post_type' => 'rc_paper', 'post_status' => array( 'publish', 'draft', 'private', 'pending', 'future' ), 'posts_per_page' => -1 ) ) as $p ) { // phpcs:ignore WordPress.Arrays
			$doi = rc_get( $p->ID, 'doi' );
			if ( in_array( $doi, $d['gone'], true ) ) {
				wp_trash_post( $p->ID );
			} else {
				$have[ $doi ] = $p->ID;
			}
		}
		$par = array();
		foreach ( $d['partners'] as $p ) {
			$f = get_posts( array( 'post_type' => 'rc_partner', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => '_rc_seed', 'meta_value' => 'partner-' . $p['id'] ) ); // phpcs:ignore
			if ( $f ) {
				$par[ $p['id'] ] = $f[0];
			}
		}
		foreach ( $d['papers'] as $p ) {
			if ( isset( $have[ $p['doi'] ] ) ) {
				$id = $have[ $p['doi'] ];
				foreach ( array( 'date', 'unis' ) as $k ) {
					update_post_meta( $id, '_rc_' . $k, wp_slash( $p[ $k ] ) );
				}
				update_post_meta( $id, '_rc_pos', $p['pos'] ?? 0 );
				delete_post_meta( $id, '_rc_partner' );
			} else {
				$sub = array();
				foreach ( $p['subjects'] as $n ) {
					$sub[] = (int) rc_term( $d['subjects'][ $n - 1 ], 'rc_subject' );
				}
				$j   = $d['journals'][ $p['journal'] ];
				$pub = $d['publishers'][ $j['publisher'] ];
				$t   = rc_term( $p['journal'], 'rc_journal' );
				$u   = rc_term( $pub['name'], 'rc_publisher' );
				foreach ( array(
					$u => array_diff_key( $pub, array( 'name' => 1 ) ),
					$t => array_merge( array_diff_key( $j, array( 'cover' => 1 ) ), array( 'publisher' => $u ) ),
				) as $x => $l ) {
					foreach ( $l as $k => $v ) {
						if ( $v && ! metadata_exists( 'term', $x, 'rc_' . $k ) ) {
							update_term_meta( $x, 'rc_' . $k, $v );
						}
					}
				}
				$m = array(
					'_rc_seed' => 'paper-' . md5( $p['doi'] ),
					'_rc_main' => $sub[0],
				);
				foreach ( array( 'doi', 'date', 'sdg', 'authors', 'unis' ) as $k ) {
					$m[ '_rc_' . $k ] = $p[ $k ];
				}
				$id = (int) wp_insert_post( wp_slash( array( 'post_type' => 'rc_paper', 'post_status' => 'publish', 'post_title' => $p['title'], 'meta_input' => $m ) ) ); // phpcs:ignore WordPress.Arrays
				wp_set_object_terms( $id, $sub, 'rc_subject' );
				rc_set_journal( $id, $p['journal'], '', true );
			}
			foreach ( $p['partners'] as $k ) {
				if ( isset( $par[ $k ] ) ) {
					add_post_meta( $id, '_rc_partner', $par[ $k ] );
				}
			}
		}
		// The texts that named the other papers or their journals. A text you changed yourself stays as it is.
		$from = array();
		$to   = array();
		foreach ( $d['swap'] as $s ) {
			$from[] = $s[0];
			$to[]   = $s[1];
			$from[] = str_replace( '&', '&amp;', $s[0] );
			$to[]   = str_replace( '&', '&amp;', $s[1] );
		}
		foreach ( get_posts( array( 'post_type' => array( 'page', 'rc_person', 'rc_faq' ), 'post_status' => 'any', 'posts_per_page' => -1 ) ) as $p ) { // phpcs:ignore WordPress.Arrays
			$c = str_replace( $from, $to, $p->post_content );
			if ( $c !== $p->post_content ) {
				wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => $c ) ) ); // phpcs:ignore WordPress.Arrays
			}
			$b = (string) get_post_meta( $p->ID, '_rc_bio', true );
			$c = str_replace( $from, $to, $b );
			if ( $c !== $b ) {
				update_post_meta( $p->ID, '_rc_bio', wp_slash( $c ) );
			}
		}
		$s = (array) get_option( 'rc_settings', array() );
		if ( isset( $s['social'] ) && is_array( $s['social'] ) && ! in_array( 'scopus', array_column( $s['social'], 'net' ), true ) ) {
			$s['social'][] = array(
				'net'   => 'scopus',
				'url'   => rc_setting_defaults()['sc_url'],
				'where' => 'both',
			);
			remove_filter( 'sanitize_option_rc_settings', 'rc_sanitize_settings' ); // It only accepts the settings form.
			update_option( 'rc_settings', $s );
			add_filter( 'sanitize_option_rc_settings', 'rc_sanitize_settings' );
		}
	},
	12
);

// Version 3.7: the new introduction on the home page, if the old one was not changed, and the quartile of one journal.
add_action(
	'admin_init',
	function () {
		if ( ! get_option( 'rc_setup_v2' ) || get_option( 'rc_hero_done' ) || ! rc_core() || ! current_user_can( 'switch_themes' ) || wp_doing_ajax() ) {
			return;
		}
		update_option( 'rc_hero_done', 1, false );
		$d = json_decode( (string) file_get_contents( get_template_directory() . '/inc/seed.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
		foreach ( get_posts( array( 'post_type' => 'page', 'post_status' => 'any', 'posts_per_page' => -1 ) ) as $p ) { // phpcs:ignore WordPress.Arrays
			$c = (string) preg_replace_callback(
				'~<!-- wp:paragraph \{[^}]*\} -->\s*<p class="lead">' . preg_quote( $d['hero'][0], '~' ) . '</p>\s*<!-- /wp:paragraph -->~',
				function () use ( $d ) {
					return $d['hero'][1];
				},
				$p->post_content
			);
			$e = str_replace( $d['hero'][0], $d['hero'][2], $p->post_excerpt );
			if ( $c && ( $c !== $p->post_content || $e !== $p->post_excerpt ) ) {
				wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => $c, 'post_excerpt' => $e ) ) ); // phpcs:ignore WordPress.Arrays
			}
		}
		$t = get_term_by( 'name', 'Ianna Journal of Interdisciplinary Studies', 'rc_journal' );
		if ( $t && 'indexed' === get_term_meta( $t->term_id, 'rc_scopus', true ) ) {
			update_term_meta( $t->term_id, 'rc_scopus', 'Q2' );
		}
	},
	13
);

// Version 3.8: events have their own page, and the questions and reviews stand on the home page only.
add_action(
	'admin_init',
	function () {
		$ids = (array) get_option( 'rc_pages', array() );
		if ( ! get_option( 'rc_setup_v2' ) || get_option( 'rc_events_done' ) || empty( $ids['home'] ) || ! rc_core() || ! current_user_can( 'switch_themes' ) || wp_doing_ajax() ) {
			return;
		}
		update_option( 'rc_events_done', 1, false );
		if ( empty( $ids['events'] ) ) {
			$d = json_decode( (string) file_get_contents( get_template_directory() . '/inc/seed.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
			$p = $d['pages']['events'];
			rc_free_slugs( $d ); // An earlier page at /events/ moves to /old-events/ and keeps its content.
			$ids['events'] = (int) wp_insert_post(
				wp_slash(
					array(
						'post_type'      => 'page',
						'post_status'    => 'publish',
						'post_title'     => $p['title'],
						'post_name'      => $p['slug'],
						'post_excerpt'   => $p['description'],
						'post_content'   => $p['body'],
						'menu_order'     => 11,
						'comment_status' => 'closed',
						'page_template'  => 'templates/sections.php',
						'meta_input'     => array( '_rc_seed' => 'page-events' ),
					)
				)
			);
			update_option( 'rc_pages', $ids );
			foreach ( array_unique( array_filter( get_nav_menu_locations() ) ) as $m ) {
				foreach ( (array) wp_get_nav_menu_items( $m ) as $i ) {
					if ( $i instanceof WP_Post && 'custom' === $i->type && '/#events' === substr( $i->url, -8 ) ) {
						update_post_meta( $i->ID, '_menu_item_type', 'post_type' );
						update_post_meta( $i->ID, '_menu_item_object', 'page' );
						update_post_meta( $i->ID, '_menu_item_object_id', $ids['events'] );
						update_post_meta( $i->ID, '_menu_item_url', '' );
					}
				}
			}
		}
		$s = (array) get_option( 'rc_settings', array() );
		if ( isset( $s['reviews_where'] ) && 'two' === $s['reviews_where'] ) {
			$s['reviews_where'] = 'home';
			remove_filter( 'sanitize_option_rc_settings', 'rc_sanitize_settings' ); // It only accepts the settings form.
			update_option( 'rc_settings', $s );
			add_filter( 'sanitize_option_rc_settings', 'rc_sanitize_settings' );
		}
	},
	14
);

// Version 3.9: jobs have their own page, so the About page no longer shows a part about them.
add_action(
	'admin_init',
	function () {
		$ids = (array) get_option( 'rc_pages', array() );
		if ( ! get_option( 'rc_setup_v2' ) || get_option( 'rc_about_done' ) || empty( $ids['about'] ) || ! current_user_can( 'switch_themes' ) || wp_doing_ajax() ) {
			return;
		}
		update_option( 'rc_about_done', 1, false );
		$p = get_post( $ids['about'] );
		if ( ! $p || ! preg_match( '~<!-- wp:group \{[^}]*"careers"[^}]*\} -->\s*<section id="careers".*?</section>\s*<!-- /wp:group -->~s', $p->post_content, $m ) || 1 !== substr_count( $m[0], '<section' ) ) {
			return;
		}
		wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => trim( str_replace( $m[0], '', $p->post_content ) ) ) ) ); // phpcs:ignore WordPress.Arrays
	},
	15
);

// Version 3.9.1: vision and mission stand further down the home page, so the short ones beside the introduction go.
add_action(
	'admin_init',
	function () {
		$ids = (array) get_option( 'rc_pages', array() );
		if ( ! get_option( 'rc_setup_v2' ) || get_option( 'rc_hvm_done' ) || empty( $ids['home'] ) || ! current_user_can( 'switch_themes' ) || wp_doing_ajax() ) {
			return;
		}
		update_option( 'rc_hvm_done', 1, false );
		$p = get_post( $ids['home'] );
		$c = $p ? preg_replace( '~\s*<!-- wp:group \{[^}]*"hvm"[^}]*\} -->\s*<div class="wp-block-group hvm">(?:(?!<div).)*?</div>\s*<!-- /wp:group -->~s', '', $p->post_content, 1 ) : '';
		if ( $c && $c !== $p->post_content ) {
			wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => $c ) ) ); // phpcs:ignore WordPress.Arrays
		}
	},
	16
);

/**
 * Adds an advisor or a resource person that comes with the theme.
 *
 * @param array $p Person.
 * @param int   $n Place in the list.
 */
function rc_seed_person( $p, $n ) {
	$m = array( '_rc_seed' => $p['group'] . '-' . sanitize_title( $p['name'] ), '_rc_about' => '0', '_rc_instructor' => '0' ); // phpcs:ignore WordPress.Arrays
	foreach ( array( 'role', 'file', 'group', 'overview', 'scholar', 'orcid' ) as $k ) {
		if ( ! empty( $p[ $k ] ) ) {
			$m[ '_rc_' . $k ] = $p[ $k ];
		}
	}
	wp_insert_post( wp_slash( array( 'post_type' => 'rc_person', 'post_status' => 'publish', 'post_title' => $p['name'], 'post_content' => $p['body'], 'menu_order' => 20 + $n, 'meta_input' => $m ) ) ); // phpcs:ignore WordPress.Arrays
}

/**
 * Puts Our Story, Honorable Advisory Board, Our Team and Distinguished Resource Persons under About, once: four pages, their people and the menu.
 * The team moves from About to its own page. About keeps its introduction and leads to the four pages.
 */
function rc_seed_about() {
	$ids = (array) get_option( 'rc_pages', array() );
	if ( get_option( 'rc_about_pages' ) || empty( $ids['about'] ) || ! rc_core() || ! post_type_exists( 'rc_person' ) ) {
		return;
	}
	update_option( 'rc_about_pages', 1, false ); // Once only, so a removed page or person does not come back.
	$d = json_decode( (string) file_get_contents( get_template_directory() . '/inc/seed.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
	$d = $d['aboutsub'];
	foreach ( $d['people'] as $n => $p ) {
		rc_seed_person( $p, $n );
	}
	$loc = get_nav_menu_locations();
	$top = 0;
	foreach ( ! empty( $loc['primary'] ) ? (array) wp_get_nav_menu_items( $loc['primary'] ) : array() as $i ) {
		if ( 'page' === $i->object && (int) $i->object_id === (int) $ids['about'] && ! (int) $i->menu_item_parent ) {
			$top = (int) $i->ID;
		}
	}
	foreach ( $d['pages'] as $k => $p ) {
		$ids[ $k ] = (int) wp_insert_post(
			wp_slash(
				array(
					'post_type'      => 'page',
					'post_status'    => 'publish',
					'post_title'     => $p['title'],
					'post_name'      => $p['slug'],
					'post_excerpt'   => $p['description'],
					'post_content'   => $p['body'],
					'menu_order'     => 6,
					'comment_status' => 'closed',
					'page_template'  => 'templates/sections.php',
					'meta_input'     => array( '_rc_seed' => 'page-' . $k ),
				)
			)
		);
		if ( $top && $ids[ $k ] ) {
			wp_update_nav_menu_item(
				$loc['primary'],
				0,
				array(
					'menu-item-title'     => $p['title'],
					'menu-item-status'    => 'publish',
					'menu-item-object-id' => $ids[ $k ],
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-parent-id' => $top,
				)
			);
		}
		$d['links'] = str_replace( '{{' . $k . '}}', (string) get_permalink( $ids[ $k ] ), $d['links'] );
	}
	update_option( 'rc_pages', $ids );
	// The team on About gives way to links to the four pages. If somebody has rebuilt the page, the links are added at its end.
	$p   = get_post( $ids['about'] );
	$new = "<!-- wp:group {\"tagName\":\"section\",\"className\":\"sec\"} -->\n<section class=\"wp-block-group sec\"><!-- wp:group {\"className\":\"in\"} -->\n<div class=\"wp-block-group in\">" . $d['links'] . "</div>\n<!-- /wp:group --></section>\n<!-- /wp:group -->";
	if ( $p ) {
		$c = preg_replace_callback(
			'~<!-- wp:group \{[^}]*\} -->\s*<section(?:(?!<section).)*?\[rc_team\].*?</section>\s*<!-- /wp:group -->~s',
			function () use ( $new ) {
				return $new;
			},
			$p->post_content,
			1,
			$n
		);
		wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => $n ? $c : rtrim( $p->post_content ) . "\n\n" . $new ) ) ); // phpcs:ignore WordPress.Arrays
	}
	// "Meet the team" on the Career page leads to the team.
	$p = ! empty( $ids['career'] ) ? get_post( $ids['career'] ) : null;
	$a = (string) get_permalink( $ids['about'] ) . '">Meet the team';
	if ( $p && false !== strpos( $p->post_content, $a ) ) {
		wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => str_replace( $a, get_permalink( $ids['team'] ) . '">Meet the team', $p->post_content ) ) ) ); // phpcs:ignore WordPress.Arrays
	}
}

// Version 3.11.0: websites that are already set up get the four pages after the update.
add_action(
	'admin_init',
	function () {
		if ( get_option( 'rc_setup_v2' ) && ! get_option( 'rc_about_pages' ) && current_user_can( 'switch_themes' ) && ! wp_doing_ajax() ) {
			rc_seed_about();
		}
	},
	17
);

// Version 3.11.1: corrections to the resource persons on websites that have version 3.11.0. Positions that were changed by hand stay.
add_action(
	'admin_init',
	function () {
		if ( ! get_option( 'rc_about_pages' ) || get_option( 'rc_resource_done' ) || ! rc_core() || ! current_user_can( 'switch_themes' ) || wp_doing_ajax() ) {
			return;
		}
		update_option( 'rc_resource_done', 1, false );
		$new = array(
			'Md. Nazmus Sakib'        => array( 'Lecturer, ', 'Assistant Professor, ' ),
			'Dr. Rabiul Basher Rubel' => array( 'Associate Professor, ', 'Professor, ' ),
		);
		foreach ( rc_items( 'rc_person', array( 'meta_key' => '_rc_group', 'meta_value' => 'resource' ) ) as $p ) { // phpcs:ignore WordPress
			$n = rc_text( $p->post_title );
			$r = (string) rc_get( $p->ID, 'role' );
			if ( in_array( $n, array( 'Dr. Syed Abidur Rahman', 'Dr. Md. Alamgir Hossain', 'Dr. Md. Sohel Rana' ), true ) ) {
				wp_trash_post( $p->ID );
			} elseif ( isset( $new[ $n ] ) && 0 === strpos( $r, $new[ $n ][0] ) ) {
				update_post_meta( $p->ID, '_rc_role', wp_slash( $new[ $n ][1] . substr( $r, strlen( $new[ $n ][0] ) ) ) );
			}
		}
	},
	18
);

// Version 3.11.2 and later: people added to the theme after 3.11.0 come to websites that already have the pages. Each is added once.
add_action(
	'admin_init',
	function () {
		$new  = array( 'Dr. Mohammad Imtiaz Hossain' => 40, 'Professor Dr. László Vasa' => 3 ); // phpcs:ignore WordPress.Arrays
		$done = (int) get_option( 'rc_resource_2' );
		if ( ! get_option( 'rc_about_pages' ) || $done >= count( $new ) || ! rc_core() || ! current_user_can( 'switch_themes' ) || wp_doing_ajax() ) {
			return;
		}
		update_option( 'rc_resource_2', count( $new ), false );
		$have = array_map( 'rc_text', wp_list_pluck( rc_items( 'rc_person', array( 'post_status' => array( 'publish', 'draft', 'private', 'trash' ) ) ), 'post_title' ) );
		$d    = json_decode( (string) file_get_contents( get_template_directory() . '/inc/seed.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
		foreach ( $d['aboutsub']['people'] as $p ) {
			if ( isset( array_slice( $new, $done, null, true )[ $p['name'] ] ) && ! in_array( $p['name'], $have, true ) ) {
				rc_seed_person( $p, $new[ $p['name'] ] );
			}
		}
	},
	19
);

// Version 3.11.3: his card looks like the others, without the two links that version 3.11.2 added.
add_action(
	'admin_init',
	function () {
		if ( ! get_option( 'rc_about_pages' ) || get_option( 'rc_resource_3' ) || ! rc_core() || ! current_user_can( 'switch_themes' ) || wp_doing_ajax() ) {
			return;
		}
		update_option( 'rc_resource_3', 1, false );
		foreach ( rc_items( 'rc_person', array( 'meta_key' => '_rc_seed', 'meta_value' => 'resource-dr-mohammad-imtiaz-hossain' ) ) as $p ) { // phpcs:ignore WordPress
			delete_post_meta( $p->ID, '_rc_scholar' );
			delete_post_meta( $p->ID, '_rc_orcid' );
		}
	},
	20
);

// Version 3.11.4 and 3.11.5: corrected affiliations in the profile of Professor Dr. László Vasa. A profile that was rewritten by hand stays.
add_action(
	'admin_init',
	function () {
		if ( ! get_option( 'rc_about_pages' ) || 2 === (int) get_option( 'rc_resource_4' ) || ! rc_core() || ! current_user_can( 'switch_themes' ) || wp_doing_ajax() ) {
			return;
		}
		update_option( 'rc_resource_4', 2, false );
		$d = json_decode( (string) file_get_contents( get_template_directory() . '/inc/seed.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
		$b = array_column( $d['aboutsub']['people'], 'body', 'name' );
		foreach ( rc_items( 'rc_person', array( 'meta_key' => '_rc_group', 'meta_value' => 'advisor' ) ) as $p ) { // phpcs:ignore WordPress
			$n = rc_text( $p->post_title );
			if ( 'Professor Dr. László Vasa' === $n && isset( $b[ $n ] ) && preg_match( '~<li>(Honorary Professor, ESIL University|Al-Farabi Kazakh National University)~', $p->post_content ) ) {
				wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => $b[ $n ] ) ) ); // phpcs:ignore WordPress.Arrays
			}
		}
	},
	21
);
