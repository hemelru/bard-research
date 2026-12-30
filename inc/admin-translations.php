<?php
/**
 * Appearance > Translations: the German, Hungarian, Bangla, French, Arabic, Chinese and Spanish version of each English text.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'Translations', 'researchcraft' ), __( 'Translations', 'researchcraft' ), 'edit_theme_options', 'rc-translations', 'rc_translations_page' );
	}
);

add_action(
	'wp_ajax_rc_tr',
	function () {
		check_ajax_referer( 'rc_tr', 'nonce' );
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_send_json_error( null, 403 );
		}
		$get = function ( $k ) {
			$v = isset( $_POST[ $k ] ) && is_string( $_POST[ $k ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $k ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked above.
			return mb_substr( trim( preg_replace( '/\s+/u', ' ', $v ) ), 0, 2000 );
		};
		$en  = $get( 'en' );
		if ( '' === $en ) {
			wp_send_json_error();
		}
		$o = (array) get_option( 'rc_translations', array() );
		$v = array( $get( 'de' ), $get( 'hu' ), $get( 'bn' ), $get( 'fr' ), $get( 'ar' ), $get( 'zh' ), $get( 'es' ) );
		if ( '' === implode( '', $v ) ) {
			unset( $o[ $en ] );
		} else {
			$o[ $en ] = $v;
		}
		update_option( 'rc_translations', $o, false );
		wp_send_json_success();
	}
);

/**
 * The Translations screen.
 */
function rc_translations_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$f = (string) file_get_contents( get_template_directory() . '/assets/js/translations.js' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
	$a = json_decode( substr( $f, (int) strpos( $f, '{' ), (int) strrpos( $f, '}' ) - (int) strpos( $f, '{' ) + 1 ), true );
	$u = array();
	foreach ( array_keys( (array) get_option( 'rc_pages', array() ) ) as $k ) {
		if ( rc_page_url( $k ) ) {
			$u[] = rc_page_url( $k );
		}
	}
	wp_enqueue_style( 'rc-settings', get_template_directory_uri() . '/assets/css/admin.css', array(), RC_VER );
	wp_enqueue_script( 'rc-tr', get_template_directory_uri() . '/assets/js/admin-translations.js', array( 'jquery' ), RC_VER, true );
	wp_localize_script(
		'rc-tr',
		'RCT',
		array(
			'ajax'    => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'rc_tr' ),
			'theme'   => (object) ( is_array( $a ) ? $a : array() ),
			'own'     => (object) get_option( 'rc_translations', array() ),
			'pages'   => $u,
			'save'    => __( 'Save', 'researchcraft' ),
			'saved'   => __( 'Saved', 'researchcraft' ),
			'again'   => __( 'Try again', 'researchcraft' ),
			'reading' => __( 'Reading the pages…', 'researchcraft' ),
			'one'     => __( 'text', 'researchcraft' ),
			'many'    => __( 'texts', 'researchcraft' ),
			'first'   => __( ', showing the first 200', 'researchcraft' ),
		)
	);
	?>
<div class="wrap"><h1><?php esc_html_e( 'Translations', 'researchcraft' ); ?></h1>
<p><?php esc_html_e( 'Visitors see a text in German, Hungarian, Bangla, French, Arabic, Chinese or Spanish when its translation is here. A text without a translation stays in English. Paper titles, journal names and people\'s names are not translated.', 'researchcraft' ); ?></p>
<p><button type="button" class="button button-primary" id="rct-find"><?php esc_html_e( 'Find texts without a translation', 'researchcraft' ); ?></button> <input type="search" id="rct-q" class="regular-text" placeholder="<?php esc_attr_e( 'Search all translations', 'researchcraft' ); ?>" aria-label="<?php esc_attr_e( 'Search all translations', 'researchcraft' ); ?>"> <span id="rct-msg" role="status"></span></p>
<table class="widefat striped rct"><thead><tr><th class="en"><?php esc_html_e( 'English', 'researchcraft' ); ?></th><th>Deutsch</th><th>Magyar</th><th>বাংলা</th><th>Français</th><th>العربية</th><th>中文</th><th>Español</th><th class="s"></th></tr></thead><tbody id="rct"></tbody></table></div>
	<?php
}
