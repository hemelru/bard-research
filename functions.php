<?php
/**
 * Bangladesh Academy for Research and Development theme. The content types live in the Bangladesh Academy for Research and Development Core plugin; this theme draws them.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

define( 'RC_VER', '3.12.1' );
define( 'RC_FONT', 'https://fonts.googleapis.com/css2?family=Source+Serif+4:ital,opsz,wght@0,8..60,400..700;1,8..60,400..700&family=Source+Sans+3:wght@400..800&family=Noto+Serif+Bengali:wght@400..700&family=Anek+Bangla:wght@400..800&family=Noto+Naskh+Arabic:wght@400..700&family=Noto+Sans+Arabic:wght@400..800&display=swap' );

if ( ! defined( 'RCC_VER' ) ) {
	require get_template_directory() . '/inc/no-core.php';
}
foreach ( array( 'settings', 'render', 'shortcodes', 'network', 'support', 'visits', 'blog', 'setup' ) as $rc_file ) {
	require get_template_directory() . '/inc/' . $rc_file . '.php';
}
if ( is_admin() ) {
	require get_template_directory() . '/inc/admin-settings.php';
	require get_template_directory() . '/inc/admin-translations.php';
	require get_template_directory() . '/inc/admin-rename.php';
}
unset( $rc_file );

/**
 * Whether the Bangladesh Academy for Research and Development Core plugin is active.
 *
 * @return bool
 */
function rc_core() {
	return defined( 'RCC_VER' );
}

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'researchcraft', get_template_directory() . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 108,
				'width'       => 400,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);
		add_theme_support( 'editor-styles' );
		add_editor_style( array( rc_font_url(), 'assets/css/main.css', 'assets/css/wordpress.css', 'assets/css/editor.css' ) );
		add_post_type_support( 'page', 'excerpt' );
		add_image_size( 'rc-face', 264, 264, true );
		register_nav_menus(
			array(
				'primary' => __( 'Main menu', 'researchcraft' ),
				'footer'  => __( 'Footer links', 'researchcraft' ),
			)
		);
	}
);

// The translations look texts up word for word, so quotes and dashes must stay as typed.
add_filter( 'run_wptexturize', '__return_false' );
// Groups keep exactly the structure that the design expects.
remove_filter( 'render_block_core/group', 'wp_restore_group_inner_container', 10 );
// No emoji script from WordPress.org: the site works with a strict Content Security Policy and sends nothing to other servers.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );

/**
 * Address of the font style sheet for the chosen font setting.
 *
 * @return string Empty for system fonts.
 */
function rc_font_url() {
	$f = rc_set( 'fonts' );
	if ( 'google' === $f ) {
		return RC_FONT;
	}
	return 'system' === $f ? '' : 'assets/css/fonts.css';
}

/**
 * Which of the theme's own pages this is: home, research, projects, training, publications, about, career, account.
 *
 * @return string
 */
function rc_page_key() {
	if ( is_home() && ! is_front_page() ) {
		return 'blog';
	}
	if ( ! is_page() && ! is_front_page() ) {
		return '';
	}
	return (string) array_search( (int) get_queried_object_id(), array_map( 'intval', (array) get_option( 'rc_pages', array() ) ), true );
}

/**
 * Address of one of the theme's pages, if it is published (and, for My account, switched on).
 *
 * @param string $key Page key.
 * @return string Empty when the page is not available.
 */
function rc_page_url( $key ) {
	$p = (array) get_option( 'rc_pages', array() );
	if ( 'account' === $key && ! rc_account_on() ) {
		return '';
	}
	return isset( $p[ $key ] ) && 'publish' === get_post_status( $p[ $key ] ) ? (string) get_permalink( $p[ $key ] ) : '';
}

/**
 * Address of one of the theme's pages, or the home page.
 *
 * @param string $key Page key.
 * @return string
 */
function rc_link( $key ) {
	$u = rc_page_url( $key );
	return $u ? $u : home_url( '/' );
}

// My account is a demo. When it is switched off, its page does not exist for visitors.
add_action(
	'template_redirect',
	function () {
		if ( 'account' === rc_page_key() && ! rc_account_on() && ! current_user_can( 'edit_pages' ) ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
		}
	}
);

/**
 * Settings and texts the scripts need, printed as data (not as a script), so a strict Content Security Policy can allow scripts from this website only.
 */
function rc_print_config() {
	$u     = get_template_directory_uri() . '/assets';
	$pages = array();
	$seen  = array();
	foreach ( (array) get_option( 'rc_pages', array() ) as $k => $id ) {
		$seen[] = (int) $id; // Hidden pages, such as My account when it is off, are not searched either.
		if ( rc_page_url( $k ) ) {
			$pages[] = array(
				'k' => $k,
				'u' => get_permalink( $id ),
				't' => rc_text( get_the_title( $id ) ),
			);
		}
	}
	// Other pages in the main menu are searched too.
	$loc = get_nav_menu_locations();
	foreach ( ! empty( $loc['primary'] ) ? (array) wp_get_nav_menu_items( $loc['primary'] ) : array() as $i ) {
		if ( 'page' === $i->object && ! in_array( (int) $i->object_id, $seen, true ) && 'publish' === get_post_status( $i->object_id ) && count( $pages ) < 20 ) {
			$pages[] = array(
				'k' => 'p' . $i->object_id,
				'u' => get_permalink( $i->object_id ),
				't' => rc_text( get_the_title( $i->object_id ) ),
			);
			$seen[]  = (int) $i->object_id;
		}
	}
	// So are the latest posts of the blog.
	foreach ( rc_blog_id() ? get_posts( array( 'numberposts' => 12 ) ) : array() as $p ) {
		$pages[] = array(
			'k' => 'b' . $p->ID,
			'u' => get_permalink( $p ),
			't' => rc_text( get_the_title( rc_blog_id() ) ),
		);
	}
	$b      = rc_current_batch();
	$labels = array();
	foreach ( array( 'dark', 'light', 'language', 'popular', 'near', 'onsite', 'people', 'pubs', 'seeall', 'none', 'try', 'results', 'nomatch', 'pause', 'play', 'show', 'read', 'closed', 'none_soon', 'none_open', 'register' ) as $k ) {
		$labels[ $k ] = rc_l( $k );
	}
	$c = array(
		'page'    => rc_page_key(),
		'pages'   => $pages,
		'tr'      => $u . '/js/translations.js?ver=' . RC_VER,
		'own'     => (object) get_option( 'rc_translations', array() ),
		'logo'    => rc_img( 'logo.png' ),
		'wa'      => rc_whatsapp(),
		'mail'    => rc_email(),
		'tel'     => rc_set( 'whatsapp' ),
		'batch'   => $b ? rc_batch_data( $b ) : null,
		'reg'     => $b ? rc_register_url( $b ) : '',
		'langs'   => rc_langs(),
		'lang0'   => rc_lang0(),
		'mode0'   => rc_set( 'mode0' ),
		'auto'    => '1' === rc_set( 'autoplay' ),
		'speed'   => max( 2000, min( 20000, (int) round( 1000 * (float) rc_set( 'speed' ) ) ) ),
		'popular' => rc_lines( rc_set( 'popular' ) ),
		'L'       => $labels,
	);
	echo '<script type="application/json" id="rc-config">' . wp_json_encode( $c, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE ) . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON with < > & ' " encoded, read with JSON.parse.
}
add_action( 'wp_head', 'rc_print_config', 1 );

add_action(
	'wp_head',
	function () {
		if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || ! is_singular() || ! has_excerpt() ) {
			return;
		}
		$img = rc_set( 'share_image' ) ? wp_get_attachment_image_url( (int) rc_set( 'share_image' ), 'large' ) : '';
		$t   = wp_strip_all_tags( get_the_excerpt() );
		echo '<meta name="description" content="' . esc_attr( $t ) . '"><meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '"><meta property="og:description" content="' . esc_attr( $t ) . '"><meta property="og:image" content="' . esc_url( $img ? $img : rc_img( 'logo.png' ) ) . "\">\n";
	},
	2
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$u = get_template_directory_uri() . '/assets';
		$f = rc_font_url();
		if ( $f ) {
			wp_enqueue_style( 'rc-font', 0 === strpos( $f, 'http' ) ? $f : get_template_directory_uri() . '/' . $f, array(), 0 === strpos( $f, 'http' ) ? null : RC_VER );
		}
		wp_enqueue_style( 'rc-main', $u . '/css/main.css', array(), RC_VER );
		wp_enqueue_style( 'rc-wp', $u . '/css/wordpress.css', array( 'rc-main' ), RC_VER );
		$css = '';
		if ( 'system' === rc_set( 'fonts' ) ) {
			$css .= ':root{--sf:Georgia,"Noto Serif Bengali",serif}body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,"Noto Sans Bengali",sans-serif}';
		}
		$d    = rc_setting_defaults();
		$vars = '';
		foreach ( array( 'o', 'g', 'b', 'p' ) as $k ) {
			$c = sanitize_hex_color( rc_set( 'c_' . $k ) );
			if ( $c && strtolower( $c ) !== $d[ 'c_' . $k ] ) {
				$vars .= '--' . $k . ':' . $c . ';';
			}
		}
		if ( $vars ) {
			$css .= 'html:not([data-mode=dark]){' . $vars . '}';
		}
		if ( $css ) {
			wp_add_inline_style( 'rc-wp', $css );
		}
		// Sets dark mode and the language before the page is drawn, so it does not flash.
		wp_enqueue_script( 'rc-early', $u . '/js/early.js', array(), RC_VER, false );
		wp_enqueue_script( 'rc-main', $u . '/js/main.js', array(), RC_VER, true );
		if ( 'account' === rc_page_key() && rc_account_on() ) {
			wp_enqueue_script( 'rc-account', $u . '/js/account.js', array( 'rc-main' ), RC_VER, true );
		}
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

/**
 * Links that open in a new tab: rel and target for a URL.
 *
 * @param string $url Address.
 * @return string Attributes, starting with a space, or empty for links within this website.
 */
function rc_new_tab( $url ) {
	$h = wp_parse_url( $url, PHP_URL_HOST );
	if ( ! $h || wp_parse_url( home_url(), PHP_URL_HOST ) === $h ) {
		return '';
	}
	return ' target="_blank" rel="noopener noreferrer"';
}
