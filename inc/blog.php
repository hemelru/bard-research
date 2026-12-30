<?php
/**
 * The blog: cards, writers, the form for guest writers, and the page in the main menu.
 * Articles are ordinary WordPress posts. The writer of each one is set in the box "Writer" under the text.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

/**
 * The page that shows the latest posts.
 *
 * @return int 0 when there is none.
 */
function rc_blog_id() {
	return 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_for_posts' ) : 0;
}

/**
 * Who wrote a post. Without a name in the box "Writer", the post is by the Academy itself.
 * A member of the team or the board gets the photo and position of the profile, unless the box has its own.
 *
 * @param WP_Post $p Post.
 * @return array name, role, photo, link, own (true for the Academy).
 */
function rc_writer( $p ) {
	$n = trim( (string) rc_get( $p->ID, 'by' ) );
	$w = array(
		'name'  => $n ? $n : get_bloginfo( 'name' ),
		'role'  => (string) rc_get( $p->ID, 'role' ),
		'photo' => rc_pic( (string) rc_get( $p->ID, 'photo' ), '', 'rc-face' ),
		'link'  => (string) rc_get( $p->ID, 'link' ),
		'own'   => ! $n,
	);
	foreach ( $n && rc_core() ? array( 'rc_person', 'rc_board' ) : array() as $t ) {
		foreach ( post_type_exists( $t ) ? rc_items( $t ) : array() as $x ) {
			if ( rc_text( $x->post_title ) === $n ) {
				$w['photo'] = $w['photo'] || 'none' === rc_get( $p->ID, 'photo' ) ? $w['photo'] : rc_post_pic( $x, 'rc-face' );
				$w['role']  = $w['role'] ? $w['role'] : (string) rc_get( $x->ID, 'role' );
				break 2;
			}
		}
	}
	return $w;
}

/**
 * Photo, name and position of the writer, with the date and the reading time.
 *
 * @param WP_Post $p Post.
 * @return string
 */
function rc_byline( $p ) {
	$w = rc_writer( $p );
	$i = $w['photo'] ? '<img src="' . esc_url( $w['photo'] ) . '" alt="" width="52" height="52" loading="lazy">' : ( $w['own'] ? '<span class="bya" aria-hidden="true"></span>' : '<span class="byi" aria-hidden="true">' . esc_html( mb_strtoupper( mb_substr( preg_replace( '/^((Md|Dr|Prof|Professor)\.?\s+)+/iu', '', $w['name'] ), 0, 1 ) ) ) . '</span>' );
	$n = esc_html( $w['name'] );
	$n = $w['link'] && is_singular() ? '<a href="' . esc_url( $w['link'] ) . '"' . rc_new_tab( $w['link'] ) . '>' . $n . '</a>' : $n;
	// Words are counted by spaces, which works for every language of the website.
	$m = max( 1, (int) round( count( preg_split( '/\s+/u', trim( wp_strip_all_tags( strip_shortcodes( $p->post_content ) ) ) ) ) / 200 ) );
	return '<div class="by">' . $i . '<div><b' . ( $w['own'] ? '' : ' data-nt' ) . '>' . $n . '</b>' . ( $w['role'] ? '<span class="byr">' . esc_html( $w['role'] ) . '</span>' : '' )
		. '<span class="byd"><time datetime="' . esc_attr( get_the_date( 'Y-m-d', $p ) ) . '">' . esc_html( get_post_time( 'j', false, $p ) . ' ' . gmdate( 'F', gmmktime( 0, 0, 0, (int) get_post_time( 'n', false, $p ), 1 ) ) . ' ' . get_post_time( 'Y', false, $p ) ) . '</time><span><b data-nt>' . (int) $m . '</b> <span>' . esc_html( rc_l( 'b_min' ) ) . '</span></span></span></div></div>';
}

/**
 * The first topic of a post. The standard category that WordPress gives by itself does not count.
 *
 * @param WP_Post $p Post.
 * @return WP_Term|null
 */
function rc_topic( $p ) {
	foreach ( (array) get_the_category( $p->ID ) as $c ) {
		if ( (int) get_option( 'default_category' ) !== (int) $c->term_id || 'uncategorized' !== $c->slug ) {
			return $c;
		}
	}
	return null;
}

/**
 * Colours and drawing of a section of the blog.
 *
 * @param string $slug Slug of the category.
 * @return array Background, text, second colour, drawing.
 */
function rc_topic_icon( $slug ) {
	$l = array(
		'research-methodology' => array( '#0f6b63', '#fff', '#8fdccf', 'M46 24h28M52 24v24L30 86a6 6 0 0 0 5 10h50a6 6 0 0 0 5-10L68 48V24M40 72h40M52 84h.1M66 80h.1' ),
		'research-design' => array( '#d5daf5', '#171a45', '#f0b544', 'M26 92V40l22-14 22 14v52M26 92h70V56H70M48 26v66M80 68h6M80 80h6' ),
		'research-integrity' => array( '#262b6b', '#fff', '#f0b544', 'M60 22l34 12v24c0 20-14 32-34 40-20-8-34-20-34-40V34zM44 58l12 12 22-24' ),
		'trends-in-research' => array( '#fbe9c6', '#171a45', '#0f6b63', 'M24 90l24-26 16 14 32-42M78 36h18v18M24 100h74' ),
		'researchers' => array( '#f6dcd3', '#171a45', '#7c2d4b', 'M48 52a14 14 0 1 0 0-28 14 14 0 0 0 0 28zM24 92c0-18 10-28 24-28s24 10 24 28M78 52a11 11 0 1 0-4-21M80 64c10 2 16 12 16 28' ),
		'journals' => array( '#cfe8e3', '#171a45', '#262b6b', 'M34 24h46a6 6 0 0 1 6 6v58H40a8 8 0 0 0-8 8V26zM32 96a8 8 0 0 0 8 8h46V88M46 40h26M46 52h26' ),
		'indexes' => array( '#3b2a5c', '#fff', '#f0b544', 'M28 36h14v14H28zM28 62h14v14H28zM28 88h14v10H28zM54 43h44M54 69h34M54 93h24' ),
		'academic-writing' => array( '#e3ecd2', '#171a45', '#0f6b63', 'm30 88 6-22 40-40 16 16-40 40zM66 36l16 16M30 100h62' ),
		'data-and-software' => array( '#171a45', '#fff', '#6cc7bb', 'M22 30h76v52H22zM46 98h28M60 82v16M36 68V56M50 68V44M64 68V52M78 68V38' ),
		'ai-in-research' => array( '#4a5191', '#fff', '#f0b544', 'M40 36h40v40H40zM52 48h16v16H52zM50 36V24M70 36V24M50 88V76M70 88V76M40 46H28M40 66H28M92 46H80M92 66H80' ),
		'funding' => array( '#f0b544', '#171a45', '#262b6b', 'M60 98a36 36 0 1 0 0-72 36 36 0 0 0 0 72zM72 50c-3-5-7-6-12-6-7 0-11 4-11 8 0 12 23 6 23 18 0 5-5 9-12 9-6 0-10-2-13-7M60 36v8M60 79v8' ),
		'phd-and-careers' => array( '#7c2d4b', '#fff', '#f0a58c', 'M18 48l42-18 42 18-42 18zM36 56v22c12 12 36 12 48 0V56M102 48v26' ),
		'opinion' => array( '#262b6b', '#fff', '#f0b544', 'M34 26h52a10 10 0 0 1 10 10v30a10 10 0 0 1-10 10H60L44 90V76H34a10 10 0 0 1-10-10V36a10 10 0 0 1 10-10zM40 44h40M40 57h26' ),
		'critique' => array( '#7c2d4b', '#fff', '#f0a58c', 'M53 75a26 26 0 1 0 0-52 26 26 0 0 0 0 52zM72 68l24 24M42 43h22M42 55h15' ),
		'news' => array( '#f0b544', '#171a45', '#262b6b', 'M24 28h60v56a8 8 0 0 0 8 8H32a8 8 0 0 1-8-8zM84 44h14v40a7 7 0 0 1-14 0M36 42h36v16H36zM36 68h36M36 79h24' ),
		'post' => array( '#4a5191', '#fff', '#f0b544', 'm30 88 6-22 40-40 16 16-40 40zM66 36l16 16M30 96h62' ),
	);
	$x    = isset( $l[ $slug ] ) ? $l[ $slug ] : $l['post'];
	$x[3] = '<svg viewBox="0 0 120 116" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="' . esc_attr( $x[3] ) . '"/></svg>';
	return $x;
}

// [rc_sections]: every section of the blog with its description, also the ones without a post.
add_shortcode(
	'rc_sections',
	function () {
		$o = '';
		foreach ( rc_topic_list() as $c ) {
			$i  = rc_topic_icon( $c->slug );
			$o .= '<a href="' . esc_url( get_category_link( $c ) ) . '"><span class="bsi" style="background:' . esc_attr( $i[0] ) . ';color:' . esc_attr( $i[1] ) . '" aria-hidden="true">' . $i[3] . '</span><span><b>' . esc_html( rc_text( $c->name ) ) . '</b><span>' . esc_html( rc_text( wp_strip_all_tags( $c->description ) ) ) . '</span></span></a>';
		}
		return $o ? '<div class="bse">' . $o . '</div>' : '';
	}
);

/**
 * The sections of the blog in the order in which they were made.
 *
 * @param bool $used Only sections with a post.
 * @return WP_Term[]
 */
function rc_topic_list( $used = false ) {
	return array_filter(
		get_categories(
			array(
				'orderby'    => 'term_id',
				'hide_empty' => $used,
			)
		),
		function ( $c ) {
			return 'uncategorized' !== $c->slug;
		}
	);
}

/**
 * The picture of a post, or a drawn cover in the colour of its topic.
 *
 * @param WP_Post $p    Post.
 * @param string  $size Image size.
 * @return string
 */
function rc_blog_cover( $p, $size = 'medium_large' ) {
	if ( has_post_thumbnail( $p ) ) {
		return '<span class="bcv">' . get_the_post_thumbnail( $p, $size, array( 'alt' => '' ) ) . '</span>';
	}
	$t = rc_topic( $p );
	$d = rc_topic_icon( $t ? $t->slug : 'post' );
	return '<span class="bcv" style="background:' . esc_attr( $d[0] ) . ';color:' . esc_attr( $d[1] ) . ';--bk:' . esc_attr( $d[2] ) . '" aria-hidden="true">' . $d[3] . '</span>';
}

/**
 * A post in a list.
 *
 * @param WP_Post $p   Post.
 * @param bool    $big Whether it is the first, large one.
 * @param string  $h   Heading level.
 * @return string
 */
function rc_blog_card( $p, $big = false, $h = 'h2' ) {
	$t = rc_topic( $p );
	return '<article class="bcd' . ( $big ? ' big' : '' ) . '">' . rc_blog_cover( $p, $big ? 'large' : 'medium_large' ) . '<div>'
		. ( $t ? '<p class="bct">' . esc_html( rc_text( $t->name ) ) . '</p>' : '' )
		. '<' . $h . '><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( rc_text( get_the_title( $p ) ) ) . '</a></' . $h . '>'
		. '<p class="bex">' . esc_html( rc_text( wp_strip_all_tags( get_the_excerpt( $p ) ) ) ) . '</p>' . rc_byline( $p ) . '</div></article>';
}

/**
 * The topics as links. Each one opens the posts of that topic.
 *
 * @return string
 */
function rc_topics() {
	$o = '';
	foreach ( rc_topic_list( true ) as $c ) {
		$o .= '<a href="' . esc_url( get_category_link( $c ) ) . '"' . ( is_category( $c->term_id ) ? ' aria-current="page"' : '' ) . '>' . esc_html( rc_text( $c->name ) ) . '</a>';
	}
	$b = rc_blog_id() ? get_permalink( rc_blog_id() ) : home_url( '/' );
	return $o ? '<nav class="btp" aria-label="' . esc_attr( rc_l( 'b_topics' ) ) . '"><a href="' . esc_url( $b ) . '"' . ( is_home() ? ' aria-current="page"' : '' ) . '>' . esc_html( rc_l( 'b_all' ) ) . '</a>' . $o . '<a class="bsa" href="' . esc_url( $b . '#sections' ) . '">' . esc_html( rc_l( 'b_secs' ) ) . '</a></nav>' : '';
}

/**
 * Links that share a post. They open the other website only when they are pressed.
 *
 * @param WP_Post $p Post.
 * @return string
 */
function rc_share( $p ) {
	$u = rawurlencode( get_permalink( $p ) );
	$t = rawurlencode( rc_text( get_the_title( $p ) ) );
	$o = '';
	foreach ( array(
		'LinkedIn' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $u,
		'Facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . $u,
		'WhatsApp' => 'https://wa.me/?text=' . $t . '%20' . $u,
	) as $n => $x ) {
		$o .= '<a data-nt href="' . esc_url( $x ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $n ) . '</a>';
	}
	return '<p class="bsh"><b>' . esc_html( rc_l( 'b_share' ) ) . '</b>' . $o . '<a href="' . esc_url( 'mailto:?subject=' . $t . '&body=' . $u ) . '">' . esc_html( rc_l( 'b_email' ) ) . '</a></p>';
}

// [rc_write]: the form for guest writers. It writes an email or a WhatsApp message and sends nothing itself.
add_shortcode(
	'rc_write',
	function () {
		$mail = rc_email();
		$wa   = rc_whatsapp( '' );
		if ( ! $mail && ! $wa ) {
			return '';
		}
		$sub = rc_l( 'b_sub' );
		$k   = '';
		foreach ( rc_topic_list() as $c ) {
			$k .= '<label><input type="radio" name="area" id="' . esc_attr( 'write-' . $c->slug ) . '"' . ( $k ? '' : ' checked' ) . '><span>' . esc_html( rc_text( $c->name ) ) . '</span></label>';
		}
		$in = function ( $n, $l, $auto = 'off' ) {
			return '<label>' . esc_html( rc_l( $l ) ) . '<input type="text" name="' . $n . '" autocomplete="' . $auto . '"></label>';
		};
		return '<form class="spo bwr" id="gf" data-m="' . esc_attr( $mail ) . '" data-w="' . esc_attr( $wa ) . '">'
			. ( $k ? '<fieldset><legend>' . esc_html( rc_l( 'b_kind' ) ) . '</legend><div class="spr">' . $k . '</div></fieldset>' : '' )
			. '<div class="sp2">' . $in( 'name', 'b_name', 'name' ) . $in( 'inst', 'b_inst', 'organization' ) . '</div><div class="bw1">' . $in( 'title', 'b_title' ) . '</div><label>' . esc_html( rc_l( 'b_text' ) ) . '<textarea name="msg" rows="6"></textarea></label>'
			. '<p class="go">' . ( $mail ? '<a class="btn" data-k="m" href="' . esc_url( 'mailto:' . $mail . '?subject=' . rawurlencode( $sub ) ) . '">' . esc_html( rc_l( 'g_mail' ) ) . '</a>' : '' ) . ( $wa ? '<a class="btn alt" data-k="w" target="_blank" rel="noopener noreferrer" href="' . esc_url( rc_whatsapp( $sub ) ) . '">' . esc_html( rc_l( 'g_wa' ) ) . '</a>' : '' ) . '</p>'
			. '<p class="note">' . esc_html( rc_l( 'b_note' ) ) . '</p><span hidden class="gsub">' . esc_html( $sub ) . '</span></form>';
	}
);

/**
 * Puts the sections of the blog under Blog in the main menu, once. They are ordinary menu items after that.
 */
function rc_blog_submenu() {
	$loc = get_nav_menu_locations();
	if ( get_option( 'rc_blog_menu' ) || empty( $loc['primary'] ) || ! rc_blog_id() ) {
		return;
	}
	update_option( 'rc_blog_menu', 1, false );
	$all = (array) wp_get_nav_menu_items( $loc['primary'] );
	$top = 0;
	foreach ( $all as $i ) {
		if ( 'page' === $i->object && (int) $i->object_id === rc_blog_id() && ! (int) $i->menu_item_parent ) {
			$top = (int) $i->ID;
		}
	}
	foreach ( $all as $i ) {
		if ( $top && (int) $i->menu_item_parent === $top ) {
			return; // Somebody already put items there.
		}
	}
	$d = json_decode( (string) file_get_contents( get_template_directory() . '/inc/seed.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
	foreach ( $top ? array_keys( $d['blog']['topics'] ) : array() as $slug ) {
		$t = get_term_by( 'slug', $slug, 'category' );
		if ( $t ) {
			wp_update_nav_menu_item(
				$loc['primary'],
				0,
				array(
					'menu-item-title'     => wp_slash( rc_text( $t->name ) ),
					'menu-item-status'    => 'publish',
					'menu-item-object-id' => $t->term_id,
					'menu-item-object'    => 'category',
					'menu-item-type'      => 'taxonomy',
					'menu-item-parent-id' => $top,
				)
			);
		}
	}
}

// Websites that got the blog with version 3.4.0 get the sections in the menu after the update.
add_action(
	'admin_init',
	function () {
		if ( get_option( 'rc_setup_v2' ) && get_option( 'rc_blog_seeded' ) && ! get_option( 'rc_blog_menu' ) && current_user_can( 'edit_theme_options' ) && ! wp_doing_ajax() ) {
			rc_blog_submenu();
		}
	}
);

/**
 * Adds the page, its topics, the first posts and a link in the main menu.
 *
 * @param bool $save Whether to add them.
 * @return bool Whether there is something to add.
 */
function rc_seed_blog( $save = true ) {
	$ids = (array) get_option( 'rc_pages', array() );
	if ( get_option( 'rc_blog_seeded' ) || empty( $ids['home'] ) || 'page' !== get_option( 'show_on_front' ) ) {
		return false;
	}
	if ( ! $save ) {
		return true;
	}
	update_option( 'rc_blog_seeded', 1, false ); // Once only, so removed pages and posts do not come back.
	$d    = json_decode( (string) file_get_contents( get_template_directory() . '/inc/seed.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
	$s    = $d['blog'];
	$link = function ( $t ) {
		return strtr( $t, array( '{{training}}' => esc_url( rc_link( 'training' ) ), '{{publications}}' => esc_url( rc_link( 'publications' ) ), '{{research}}' => esc_url( rc_link( 'research' ) ) ) ); // phpcs:ignore WordPress.Arrays
	};
	// A website that already has a page for its posts keeps it.
	$id = get_option( 'rc_setup_v2' ) ? rc_blog_id() : 0; // On a new installation the page belongs to the earlier website.
	if ( ! $id ) {
		$id = (int) wp_insert_post(
			wp_slash(
				array(
					'post_type'      => 'page',
					'post_status'    => 'publish',
					'post_title'     => $s['title'],
					'post_name'      => $s['slug'],
					'post_excerpt'   => $s['description'],
					'post_content'   => $s['body'],
					'menu_order'     => 11,
					'comment_status' => 'closed',
					'meta_input'     => array( '_rc_seed' => 'page-blog' ),
				)
			)
		);
		update_option( 'page_for_posts', $id );
	}
	$ids['blog'] = $id;
	update_option( 'rc_pages', $ids );
	$cat = array();
	foreach ( $s['topics'] as $slug => $x ) {
		$t            = get_term_by( 'slug', $slug, 'category' );
		$t            = $t ? array( 'term_id' => $t->term_id ) : wp_insert_term( $x[0], 'category', array( 'slug' => $slug, 'description' => $x[1] ) ); // phpcs:ignore WordPress.Arrays
		$cat[ $slug ] = is_wp_error( $t ) ? 0 : (int) $t['term_id'];
	}
	// The sample post of WordPress itself, if nobody changed it, becomes a draft.
	$h = get_post( 1 );
	if ( $h && 'post' === $h->post_type && 'publish' === $h->post_status && 'hello-world' === $h->post_name && $h->post_date === $h->post_modified ) {
		wp_update_post( array( 'ID' => 1, 'post_status' => 'draft' ) ); // phpcs:ignore WordPress.Arrays
	}
	foreach ( $s['posts'] as $n => $p ) {
		wp_insert_post(
			wp_slash(
				array(
					'post_type'     => 'post',
					'post_status'   => 'publish',
					'post_title'    => $p['title'],
					'post_name'     => $p['slug'],
					'post_excerpt'  => $p['excerpt'],
					'post_content'  => $link( $p['body'] ),
					'post_category' => array( $cat[ $p['topic'] ] ),
					'post_date'     => wp_date( 'Y-m-d H:i:s', time() - 60 * ( $n + 1 ) ),
					'meta_input'    => array( '_rc_seed' => 'post-' . $p['slug'] ),
				)
			)
		);
	}
	// In the menu, Blog stands before Contact and About after Home.
	$loc = get_nav_menu_locations();
	if ( empty( $loc['primary'] ) ) {
		return true;
	}
	$is = function ( $i, $k ) use ( $ids ) {
		return ! empty( $ids[ $k ] ) && 'page' === $i->object && (int) $i->object_id === (int) $ids[ $k ] && ! (int) $i->menu_item_parent;
	};
	$all = (array) wp_get_nav_menu_items( $loc['primary'] );
	if ( ! array_filter( $all, function ( $i ) use ( $is ) { return $is( $i, 'blog' ); } ) ) { // phpcs:ignore WordPress.Arrays, Squiz, Generic, PEAR
		wp_update_nav_menu_item(
			$loc['primary'],
			0,
			array(
				'menu-item-title'     => wp_slash( $s['title'] ),
				'menu-item-status'    => 'publish',
				'menu-item-object-id' => $id,
				'menu-item-object'    => 'page',
				'menu-item-type'      => 'post_type',
			)
		);
		$all = (array) wp_get_nav_menu_items( $loc['primary'] );
	}
	$pick = array();
	foreach ( $all as $n => $i ) {
		foreach ( array( 'about', 'blog' ) as $k ) {
			if ( $is( $i, $k ) ) {
				$pick[ $k ] = $i;
				unset( $all[ $n ] );
			}
		}
	}
	$new = array();
	foreach ( $all as $i ) {
		if ( isset( $pick['blog'] ) && '#contact' === substr( $i->url, -8 ) ) {
			$new[] = $pick['blog'];
			unset( $pick['blog'] );
		}
		$new[] = $i;
		if ( isset( $pick['about'] ) && $is( $i, 'home' ) ) {
			$new[] = $pick['about'];
			unset( $pick['about'] );
		}
	}
	foreach ( array_merge( $new, array_values( $pick ) ) as $n => $i ) {
		wp_update_post( array( 'ID' => $i->ID, 'menu_order' => $n + 1 ) ); // phpcs:ignore WordPress.Arrays
	}
	rc_blog_submenu();
	return true;
}

add_action(
	'admin_post_rc_blog',
	function () {
		check_admin_referer( 'rc_blog' );
		if ( ! current_user_can( 'switch_themes' ) || ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'researchcraft' ), 403 );
		}
		rc_seed_blog();
		wp_safe_redirect( admin_url( 'edit.php' ) );
		exit;
	}
);

add_action(
	'admin_notices',
	function () {
		$s = get_current_screen();
		if ( $s && 'appearance_page_rc-guide' === $s->id && current_user_can( 'switch_themes' ) && get_option( 'rc_setup_v2' ) && rc_seed_blog( false ) ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'This version has a blog where researchers and critics can share their thoughts and news. The button adds the page, its sections, three first posts and a link before Contact in the main menu. It also moves About next to Home.', 'researchcraft' ) . '</p><p><a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=rc_blog' ), 'rc_blog' ) ) . '">' . esc_html__( 'Add the blog', 'researchcraft' ) . '</a></p></div>';
		}
	}
);
