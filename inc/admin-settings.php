<?php
/**
 * Appearance > Bangladesh Academy for Research and Development settings, Appearance > Bangladesh Academy for Research and Development guide, and the notice that installs the Bangladesh Academy for Research and Development Core plugin.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

/**
 * Tabs and their fields: key => label, kind, help, choices.
 *
 * @return array
 */
function rc_settings_tabs() {
	return array(
		'general'      => array(
			__( 'Header and home', 'researchcraft' ),
			array(
				'brand'              => array( __( 'Name beside the logo', 'researchcraft' ), 'text', __( 'Leave both name and tagline empty to show the logo alone. A logo chosen in Appearance > Customize > Site Identity replaces all three.', 'researchcraft' ) ),
				'tagline'            => array( __( 'Tagline under the name', 'researchcraft' ), 'text', '' ),
				'share_image'        => array( __( 'Picture for social media', 'researchcraft' ), 'image', __( 'Shown when a page is shared on Facebook, LinkedIn or WhatsApp. Without it, the logo is used.', 'researchcraft' ) ),
				'search_on'          => array( __( 'Show the search bar', 'researchcraft' ), 'checkbox', '' ),
				'search_label'       => array( __( 'Word beside the search box', 'researchcraft' ), 'text', __( 'The standard name is read out by screen readers only. Any other word is shown beside the box.', 'researchcraft' ) ),
				'search_placeholder' => array( __( 'Hint inside the search box', 'researchcraft' ), 'text', '' ),
				'popular'            => array( __( 'Popular searches', 'researchcraft' ), 'lines', __( 'One on each line. The current batch is added first by itself.', 'researchcraft' ) ),
				'sc_docs'            => array( __( 'Scopus: number of documents', 'researchcraft' ), 'text', __( 'From the page of the organization in Scopus. It appears on the Publications page.', 'researchcraft' ) ),
				'sc_subjects'        => array( __( 'Scopus: subject areas', 'researchcraft' ), 'lines', __( 'One on each line, with the number of documents after a |, for example Energy|6. Empty hides the list.', 'researchcraft' ) ),
				'sc_goals'           => array( __( 'Scopus: development goals', 'researchcraft' ), 'lines', __( 'One on each line: the number of the goal, a | and the number of documents, for example 7|11.', 'researchcraft' ) ),
				'sc_url'             => array( __( 'Scopus: address of the page', 'researchcraft' ), 'url', '' ),
				'sc_key'             => array( __( 'Scopus: API key for live figures', 'researchcraft' ), 'text', __( 'With a key, the number of documents, the subject areas and new papers come live from Scopus each time the Publications page is opened. Get a free key at dev.elsevier.com and register this website there. Elsevier allows it for non-commercial websites without advertising. The key is visible in the page, as Elsevier requires calls from the browser of the visitor, so do not use an institutional token here. Without a key, the figures typed here are shown. Development goals are always typed, because Scopus does not offer them this way.', 'researchcraft' ) ),
				'sc_date'            => array( __( 'Scopus: month of the figures', 'researchcraft' ), 'text', __( 'For example December 2026.', 'researchcraft' ) ),
				'autoplay'           => array( __( 'Move the carousel by itself', 'researchcraft' ), 'checkbox', __( 'Visitors who ask their device for less motion always see it still.', 'researchcraft' ) ),
				'speed'              => array( __( 'Seconds for each paper in the carousel', 'researchcraft' ), 'number', __( 'Between 2 and 20.', 'researchcraft' ) ),
				'reviews_where'      => array(
					__( 'Show the reviews', 'researchcraft' ),
					'select',
					__( 'They move one after another and appear once at least one review is published in Reviews. [rc_reviews] shows them inside any page.', 'researchcraft' ),
					array(
						'two'  => __( 'On the Home and Training pages', 'researchcraft' ),
						'home' => __( 'On the Home page only', 'researchcraft' ),
						'all'  => __( 'On every page', 'researchcraft' ),
						'off'  => __( 'Nowhere', 'researchcraft' ),
					),
				),
				'faq_on'             => array( __( 'Show the questions (FAQ) at the bottom of the home page', 'researchcraft' ), 'checkbox', '' ),
				'visits_on'          => array( __( 'Show the visitor counter at the bottom of every page', 'researchcraft' ), 'checkbox', __( 'It counts by itself from the day this version is installed. Editors who are signed in and search engines are not counted.', 'researchcraft' ) ),
			),
		),
		'contact'      => array(
			__( 'Contact and footer', 'researchcraft' ),
			array(
				'contact_heading' => array( __( 'Heading of the contact section', 'researchcraft' ), 'text', '' ),
				'email'           => array( __( 'Email', 'researchcraft' ), 'email', __( 'Also used by the Apply and Send your CV buttons, and wherever [rc_email] is written.', 'researchcraft' ) ),
				'whatsapp'        => array( __( 'WhatsApp number', 'researchcraft' ), 'text', __( 'With the country code, for example +880 1722 044253. Used wherever [rc_whatsapp] is written.', 'researchcraft' ) ),
				'offices'         => array( __( 'Offices', 'researchcraft' ), 'offices', __( 'Add, move or remove offices. An office with nothing filled in is not shown.', 'researchcraft' ) ),
				'social'          => array( __( 'Social links', 'researchcraft' ), 'social', __( 'Shown as buttons in the contact section and as links in the footer. A WhatsApp link left empty uses the number above.', 'researchcraft' ) ),
				'copyright'       => array( __( 'Line at the very bottom', 'researchcraft' ), 'rich', __( '{year} becomes the current year. Leave it empty to hide the line.', 'researchcraft' ) ),
			),
		),
		'registration' => array(
			__( 'Registration and My account', 'researchcraft' ),
			array(
				'account'      => array(
					__( 'My account', 'researchcraft' ),
					'select',
					__( 'The demo shows a sample student, courses and a payment screen. It saves nothing and takes no money. When it is off, the page and its menu item are hidden from visitors.', 'researchcraft' ),
					array(
						'off'  => __( 'Off', 'researchcraft' ),
						'demo' => __( 'Show the labelled demo', 'researchcraft' ),
					),
				),
				'reg_fallback' => array(
					__( 'Register buttons, when the current batch has no registration link', 'researchcraft' ),
					'select',
					__( 'With a registration link on the batch (Training batches), the buttons always open that link.', 'researchcraft' ),
					array(
						'whatsapp' => __( 'Open WhatsApp with a message typed in advance', 'researchcraft' ),
						'email'    => __( 'Open an email', 'researchcraft' ),
						'contact'  => __( 'Go to the contact details', 'researchcraft' ),
					),
				),
				'reg_message'  => array( __( 'Message typed in advance', 'researchcraft' ), 'text', __( '{batch} becomes the name of the batch.', 'researchcraft' ) ),
			),
		),
		'appearance'   => array(
			__( 'Look and languages', 'researchcraft' ),
			array(
				'mode0'       => array(
					__( 'Light or dark on a first visit', 'researchcraft' ),
					'select',
					__( 'A visitor who presses the button keeps their own choice.', 'researchcraft' ),
					array(
						'light' => __( 'Light', 'researchcraft' ),
						'dark'  => __( 'Dark', 'researchcraft' ),
						'auto'  => __( 'Follow the visitor\'s device', 'researchcraft' ),
					),
				),
				'mode_toggle' => array( __( 'Show the light and dark button', 'researchcraft' ), 'checkbox', '' ),
				'c_o'         => array( __( 'Gold', 'researchcraft' ), 'colour', __( 'Behind dark text, for example the Register button on dark panels.', 'researchcraft' ) ),
				'c_g'         => array( __( 'Pale teal', 'researchcraft' ), 'colour', __( 'Behind dark text, in sections that use this background.', 'researchcraft' ) ),
				'c_b'         => array( __( 'Pale indigo', 'researchcraft' ), 'colour', __( 'Behind dark text, for example page headers.', 'researchcraft' ) ),
				'c_p'         => array( __( 'Indigo', 'researchcraft' ), 'colour', __( 'Headings, buttons and the menu bar. Behind white text. Dark mode keeps its own colours.', 'researchcraft' ) ),
				'fonts'       => array(
					__( 'Fonts', 'researchcraft' ),
					'select',
					__( 'Stored on this website: nothing is loaded from other servers. Google Fonts: the visitor\'s browser contacts Google.', 'researchcraft' ),
					array(
						'local'  => __( 'Source Serif, Source Sans, Noto Serif Bengali, Anek Bangla, Noto Naskh Arabic and Noto Sans Arabic, stored on this website', 'researchcraft' ),
						'google' => __( 'Source Serif, Source Sans, Noto Serif Bengali, Anek Bangla, Noto Naskh Arabic and Noto Sans Arabic, from Google Fonts', 'researchcraft' ),
						'system' => __( 'The fonts of the visitor\'s device', 'researchcraft' ),
					),
				),
				'langs'       => array( __( 'Languages offered', 'researchcraft' ), 'langs', __( 'English is always offered. With no other language, the language button is hidden.', 'researchcraft' ) ),
				'lang0'       => array(
					__( 'Language on a first visit', 'researchcraft' ),
					'select',
					'',
					array(
						'en' => 'English',
						'de' => 'Deutsch',
						'hu' => 'Magyar',
						'bn' => 'বাংলা',
						'fr' => 'Français',
						'ar' => 'العربية',
						'zh' => '中文',
						'es' => 'Español',
					),
				),
			),
		),
		'texts'        => array(
			__( 'Page texts', 'researchcraft' ),
			array(
				'nf_title'    => array( __( 'Page not found: heading', 'researchcraft' ), 'text', '' ),
				'nf_text'     => array( __( 'Page not found: text', 'researchcraft' ), 'rich', '' ),
				'nf_button'   => array( __( 'Page not found: button', 'researchcraft' ), 'text', '' ),
				'blog_title'  => array( __( 'Heading of the blog', 'researchcraft' ), 'text', '' ),
				'results_for' => array( __( 'Heading of search results, before the search words', 'researchcraft' ), 'text', '' ),
				'no_posts'    => array( __( 'Text when there are no posts', 'researchcraft' ), 'rich', '' ),
			),
		),
		'labels'       => array( __( 'Labels', 'researchcraft' ), array() ),
	);
}

/**
 * Cleans the settings form. Only the tab that was sent changes.
 *
 * @param mixed $in Submitted values.
 * @return array
 */
function rc_sanitize_settings( $in ) {
	$old = (array) get_option( 'rc_settings', array() );
	if ( ! is_array( $in ) || empty( $in['_tab'] ) ) {
		return $old;
	}
	$tabs = rc_settings_tabs();
	$tab  = sanitize_key( $in['_tab'] );
	if ( ! isset( $tabs[ $tab ] ) ) {
		return $old;
	}
	$out = $old;
	if ( 'labels' === $tab ) {
		$out['labels'] = array();
		foreach ( rc_labels() as $k => $l ) {
			$v = isset( $in['labels'][ $k ] ) ? sanitize_text_field( $in['labels'][ $k ] ) : '';
			if ( '' !== $v && $v !== $l[0] ) {
				$out['labels'][ $k ] = $v;
			}
		}
		return $out;
	}
	foreach ( $tabs[ $tab ][1] as $k => $f ) {
		$v = isset( $in[ $k ] ) ? $in[ $k ] : '';
		switch ( $f[1] ) {
			case 'checkbox':
				$out[ $k ] = '1' === $v ? '1' : '0';
				break;
			case 'select':
				$out[ $k ] = is_string( $v ) && isset( $f[3][ $v ] ) ? $v : (string) array_key_first( $f[3] );
				break;
			case 'email':
				$out[ $k ] = sanitize_email( $v );
				if ( '' !== trim( (string) $v ) && ! $out[ $k ] ) {
					add_settings_error( 'rc_settings', 'email', __( 'The email address was not valid, so it was removed.', 'researchcraft' ) );
				}
				break;
			case 'number':
				$out[ $k ] = (string) max( 2, min( 20, (float) str_replace( ',', '.', (string) $v ) ) );
				break;
			case 'image':
				$id        = absint( $v );
				$out[ $k ] = $id && wp_attachment_is_image( $id ) ? (string) $id : '';
				break;
			case 'colour':
				$c         = sanitize_hex_color( trim( (string) $v ) );
				$out[ $k ] = $c ? strtolower( $c ) : '';
				break;
			case 'rich':
				$out[ $k ] = wp_kses_post( (string) $v );
				break;
			case 'lines':
				$out[ $k ] = implode( "\n", rc_lines( sanitize_textarea_field( (string) $v ) ) );
				break;
			case 'langs':
				$out[ $k ] = array_values( array_intersect( array( 'de', 'hu', 'bn', 'fr', 'ar', 'zh', 'es' ), array_map( 'sanitize_key', (array) $v ) ) );
				break;
			case 'offices':
				$out[ $k ] = array();
				foreach ( is_array( $v ) ? $v : array() as $o ) {
					$row = array(
						'name'    => sanitize_text_field( isset( $o['name'] ) ? $o['name'] : '' ),
						'address' => sanitize_textarea_field( isset( $o['address'] ) ? $o['address'] : '' ),
						'phone'   => sanitize_text_field( isset( $o['phone'] ) ? $o['phone'] : '' ),
						'wa'      => isset( $o['wa'] ) && '1' === $o['wa'] ? '1' : '0',
					);
					if ( $row['name'] || $row['address'] || $row['phone'] ) {
						$out[ $k ][] = $row;
					}
				}
				break;
			case 'social':
				$out[ $k ] = array();
				$nets      = rc_networks();
				foreach ( is_array( $v ) ? $v : array() as $o ) {
					$net = isset( $o['net'], $nets[ $o['net'] ] ) ? $o['net'] : 'other';
					$url = esc_url_raw( trim( isset( $o['url'] ) ? (string) $o['url'] : '' ), array( 'http', 'https', 'mailto', 'tel' ) );
					if ( '' === $url && 'whatsapp' !== $net ) {
						continue;
					}
					$out[ $k ][] = array(
						'net'   => $net,
						'url'   => $url,
						'label' => sanitize_text_field( isset( $o['label'] ) ? $o['label'] : '' ),
						'where' => isset( $o['where'] ) && in_array( $o['where'], array( 'both', 'contact', 'footer' ), true ) ? $o['where'] : 'both',
					);
				}
				break;
			default:
				$out[ $k ] = sanitize_text_field( (string) $v );
		}
	}
	if ( 'appearance' === $tab ) {
		foreach ( array( 'c_o', 'c_g', 'c_b', 'c_p' ) as $k ) {
			$c = $out[ $k ] ? $out[ $k ] : rc_setting_defaults()[ $k ];
			$r = 'c_p' === $k ? rc_contrast( $c, '#ffffff' ) : rc_contrast( $c, '#1a1c33' );
			if ( $r < 4.5 ) {
				/* translators: 1: colour name, 2: contrast ratio. */
				add_settings_error( 'rc_settings', $k, sprintf( __( '%1$s: text on this colour has a contrast of %2$s to 1, below the 4.5 to 1 that many readers need. Choose a lighter or darker shade.', 'researchcraft' ), $tabs['appearance'][1][ $k ][0], number_format_i18n( $r, 1 ) ), 'warning' );
			}
		}
	}
	return $out;
}

/**
 * Contrast ratio of two colours (WCAG).
 *
 * @param string $a Colour.
 * @param string $b Colour.
 * @return float
 */
function rc_contrast( $a, $b ) {
	$lum = function ( $h ) {
		$h = ltrim( $h, '#' );
		if ( 3 === strlen( $h ) ) {
			$h = $h[0] . $h[0] . $h[1] . $h[1] . $h[2] . $h[2];
		}
		$c = array();
		foreach ( array( 0, 2, 4 ) as $i ) {
			$v   = hexdec( substr( $h, $i, 2 ) ) / 255;
			$c[] = $v <= 0.03928 ? $v / 12.92 : pow( ( $v + 0.055 ) / 1.055, 2.4 );
		}
		return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
	};
	$x   = $lum( $a );
	$y   = $lum( $b );
	return ( max( $x, $y ) + 0.05 ) / ( min( $x, $y ) + 0.05 );
}

add_action(
	'admin_init',
	function () {
		register_setting(
			'rc_settings',
			'rc_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => 'rc_sanitize_settings',
				'show_in_rest'      => false,
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'Bangladesh Academy for Research and Development guide', 'researchcraft' ), __( 'Bangladesh Academy for Research and Development guide', 'researchcraft' ), 'edit_theme_options', 'rc-guide', 'rc_guide_page' );
		add_theme_page( __( 'Bangladesh Academy for Research and Development settings', 'researchcraft' ), __( 'Bangladesh Academy for Research and Development settings', 'researchcraft' ), 'edit_theme_options', 'rc-settings', 'rc_settings_page' );
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( 'appearance_page_rc-settings' !== $hook ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'rc-settings', get_template_directory_uri() . '/assets/css/admin.css', array(), RC_VER );
		wp_enqueue_script( 'rc-settings', get_template_directory_uri() . '/assets/js/admin-settings.js', array( 'jquery', 'wp-color-picker', 'jquery-ui-sortable' ), RC_VER, true );
		wp_localize_script(
			'rc-settings',
			'RCS',
			array(
				'choose' => __( 'Choose a picture', 'researchcraft' ),
				'remove' => __( 'Remove this row?', 'researchcraft' ),
			)
		);
	}
);

/**
 * One settings field.
 *
 * @param string $k Key.
 * @param array  $f Field.
 * @return string Escaped HTML.
 */
function rc_settings_field( $k, $f ) {
	$v    = rc_set( $k );
	$raw  = rc_saved_settings();
	$n    = 'rc_settings[' . $k . ']';
	$id   = 'rcs-' . $k;
	$deft = rc_setting_defaults();
	switch ( $f[1] ) {
		case 'checkbox':
			return '<input type="hidden" name="' . esc_attr( $n ) . '" value="0"><label><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $n ) . '" value="1"' . checked( $v, '1', false ) . '> ' . esc_html( $f[0] ) . '</label>';
		case 'select':
			$o = '';
			foreach ( $f[3] as $a => $b ) {
				$o .= '<option value="' . esc_attr( $a ) . '"' . selected( (string) $v, (string) $a, false ) . '>' . esc_html( $b ) . '</option>';
			}
			return '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $n ) . '">' . $o . '</select>';
		case 'rich':
			return '<textarea class="large-text" rows="3" id="' . esc_attr( $id ) . '" name="' . esc_attr( $n ) . '">' . esc_textarea( isset( $raw[ $k ] ) ? $raw[ $k ] : $v ) . '</textarea>';
		case 'lines':
			return '<textarea class="large-text" rows="5" id="' . esc_attr( $id ) . '" name="' . esc_attr( $n ) . '">' . esc_textarea( $v ) . '</textarea>';
		case 'image':
			$u = $v ? wp_get_attachment_image_url( (int) $v, 'medium' ) : '';
			return '<span class="rc-pick"><input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $n ) . '" value="' . esc_attr( $v ) . '"><img src="' . esc_url( $u ) . '" alt=""' . ( $u ? '' : ' hidden' ) . '><button type="button" class="button rc-choose">' . esc_html__( 'Choose picture', 'researchcraft' ) . '</button> <button type="button" class="button rc-drop">' . esc_html__( 'Remove', 'researchcraft' ) . '</button></span>';
		case 'colour':
			return '<input type="text" class="rc-colour" id="' . esc_attr( $id ) . '" name="' . esc_attr( $n ) . '" value="' . esc_attr( $v ) . '" data-default-color="' . esc_attr( $deft[ $k ] ) . '">';
		case 'langs':
			$o = '';
			foreach ( array(
				'de' => 'Deutsch',
				'hu' => 'Magyar',
				'bn' => 'বাংলা',
				'fr' => 'Français',
				'ar' => 'العربية',
				'zh' => '中文',
				'es' => 'Español',
			) as $a => $b ) {
				$o .= '<label class="rc-inline"><input type="checkbox" name="' . esc_attr( $n ) . '[]" value="' . esc_attr( $a ) . '"' . checked( in_array( $a, (array) $v, true ), true, false ) . '> ' . esc_html( $b ) . '</label>';
			}
			return '<input type="hidden" name="' . esc_attr( $n ) . '[]" value="">' . $o;
		case 'offices':
			return rc_repeater( $k, (array) $v, rc_office_row( $k ) );
		case 'social':
			return rc_repeater( $k, (array) $v, rc_social_row( $k ) );
		case 'number':
			return '<input type="number" step="0.1" min="2" max="20" class="small-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $n ) . '" value="' . esc_attr( $v ) . '">';
		default:
			$placeholder = in_array( $k, rc_required_settings(), true ) ? $deft[ $k ] : '';
			return '<input type="' . ( 'email' === $f[1] ? 'email' : 'text' ) . '" class="regular-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $n ) . '" value="' . esc_attr( isset( $raw[ $k ] ) ? $raw[ $k ] : $v ) . '" placeholder="' . esc_attr( $placeholder ) . '">';
	}
}

/**
 * A list of rows that can be added, moved and removed.
 *
 * @param string   $k    Key.
 * @param array    $rows Saved rows.
 * @param callable $row  Builds one row: function( $index, $values ).
 * @return string Escaped HTML.
 */
function rc_repeater( $k, $rows, $row ) {
	$o = '';
	foreach ( array_values( $rows ) as $i => $r ) {
		$o .= $row( $i, (array) $r );
	}
	$tools = '<span class="rc-tools"><button type="button" class="button rc-up" aria-label="' . esc_attr__( 'Move up', 'researchcraft' ) . '">↑</button><button type="button" class="button rc-down" aria-label="' . esc_attr__( 'Move down', 'researchcraft' ) . '">↓</button><button type="button" class="button-link button-link-delete rc-del">' . esc_html__( 'Remove', 'researchcraft' ) . '</button></span>';
	return '<div class="rc-rep" data-key="' . esc_attr( $k ) . '" data-tools="' . esc_attr( $tools ) . '"><div class="rc-rows">' . $o . '</div><template>' . $row( '__i__', array() ) . '</template><button type="button" class="button rc-add">' . esc_html__( 'Add', 'researchcraft' ) . '</button><input type="hidden" name="rc_settings[' . esc_attr( $k ) . '][]" value=""></div>';
}

/**
 * Builder of an office row.
 *
 * @param string $k Key.
 * @return callable
 */
function rc_office_row( $k ) {
	return function ( $i, $r ) use ( $k ) {
		$n = 'rc_settings[' . $k . '][' . $i . ']';
		$g = function ( $x ) use ( $r ) {
			return isset( $r[ $x ] ) ? $r[ $x ] : '';
		};
		return '<fieldset class="rc-row-box"><label>' . esc_html__( 'Name', 'researchcraft' ) . '<input type="text" name="' . esc_attr( $n . '[name]' ) . '" value="' . esc_attr( $g( 'name' ) ) . '"></label><label>' . esc_html__( 'Address', 'researchcraft' ) . '<textarea rows="3" name="' . esc_attr( $n . '[address]' ) . '">' . esc_textarea( $g( 'address' ) ) . '</textarea></label><label>' . esc_html__( 'Phone', 'researchcraft' ) . '<input type="text" name="' . esc_attr( $n . '[phone]' ) . '" value="' . esc_attr( $g( 'phone' ) ) . '"></label><label class="rc-inline"><input type="checkbox" name="' . esc_attr( $n . '[wa]' ) . '" value="1"' . checked( $g( 'wa' ), '1', false ) . '> ' . esc_html__( 'Show the WhatsApp number here', 'researchcraft' ) . '</label></fieldset>';
	};
}

/**
 * Builder of a social link row.
 *
 * @param string $k Key.
 * @return callable
 */
function rc_social_row( $k ) {
	return function ( $i, $r ) use ( $k ) {
		$n   = 'rc_settings[' . $k . '][' . $i . ']';
		$g   = function ( $x ) use ( $r ) {
			return isset( $r[ $x ] ) ? $r[ $x ] : '';
		};
		$net = '';
		foreach ( rc_networks() as $a => $b ) {
			$net .= '<option value="' . esc_attr( $a ) . '"' . selected( $g( 'net' ), $a, false ) . '>' . esc_html( $b[0] ) . '</option>';
		}
		$w = '';
		foreach ( array(
			'both'    => __( 'Contact and footer', 'researchcraft' ),
			'contact' => __( 'Contact section only', 'researchcraft' ),
			'footer'  => __( 'Footer only', 'researchcraft' ),
		) as $a => $b ) {
			$w .= '<option value="' . esc_attr( $a ) . '"' . selected( $g( 'where' ) ? $g( 'where' ) : 'both', $a, false ) . '>' . esc_html( $b ) . '</option>';
		}
		return '<fieldset class="rc-row-box"><label>' . esc_html__( 'Network', 'researchcraft' ) . '<select name="' . esc_attr( $n . '[net]' ) . '">' . $net . '</select></label><label>' . esc_html__( 'Link', 'researchcraft' ) . '<input type="url" name="' . esc_attr( $n . '[url]' ) . '" value="' . esc_attr( $g( 'url' ) ) . '" placeholder="https://"></label><label>' . esc_html__( 'Name shown (optional)', 'researchcraft' ) . '<input type="text" name="' . esc_attr( $n . '[label]' ) . '" value="' . esc_attr( $g( 'label' ) ) . '"></label><label>' . esc_html__( 'Where', 'researchcraft' ) . '<select name="' . esc_attr( $n . '[where]' ) . '">' . $w . '</select></label></fieldset>';
	};
}

/**
 * Appearance > Bangladesh Academy for Research and Development settings.
 */
function rc_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$tabs = rc_settings_tabs();
	$tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only chooses the tab to show.
	$tab  = isset( $tabs[ $tab ] ) ? $tab : 'general';
	echo '<div class="wrap rc-settings"><h1>' . esc_html__( 'Bangladesh Academy for Research and Development settings', 'researchcraft' ) . '</h1>';
	settings_errors();
	echo '<nav class="nav-tab-wrapper">';
	foreach ( $tabs as $k => $t ) {
		echo '<a class="nav-tab' . ( $k === $tab ? ' nav-tab-active' : '' ) . '" href="' . esc_url( admin_url( 'themes.php?page=rc-settings&tab=' . $k ) ) . '">' . esc_html( $t[0] ) . '</a>';
	}
	echo '</nav><form method="post" action="options.php">';
	settings_fields( 'rc_settings' );
	echo '<input type="hidden" name="rc_settings[_tab]" value="' . esc_attr( $tab ) . '"><table class="form-table" role="presentation"><tbody>';
	if ( 'labels' === $tab ) {
		$saved = (array) rc_set( 'labels' );
		$group = '';
		echo '<tr><td colspan="2"><p class="description">' . esc_html__( 'Words on buttons, small headings and messages. An empty field uses the word shown in grey. After you change a word, add its German, Hungarian, Bangla, French, Arabic, Chinese and Spanish versions in Appearance > Translations; until then it shows in English.', 'researchcraft' ) . '</p></td></tr>';
		foreach ( rc_labels() as $k => $l ) {
			if ( $l[1] !== $group ) {
				$group = $l[1];
				echo '<tr><th colspan="2"><h2>' . esc_html( $group ) . '</h2></th></tr>';
			}
			echo '<tr><th scope="row"><label for="rcl-' . esc_attr( $k ) . '">' . esc_html( $l[0] ) . '</label></th><td><input type="text" class="regular-text" id="rcl-' . esc_attr( $k ) . '" name="rc_settings[labels][' . esc_attr( $k ) . ']" value="' . esc_attr( isset( $saved[ $k ] ) ? $saved[ $k ] : '' ) . '" placeholder="' . esc_attr( $l[0] ) . '"></td></tr>';
		}
	} else {
		foreach ( $tabs[ $tab ][1] as $k => $f ) {
			echo '<tr><th scope="row">' . ( 'checkbox' === $f[1] ? '' : '<label for="rcs-' . esc_attr( $k ) . '">' . esc_html( $f[0] ) . '</label>' ) . '</th><td>' . rc_settings_field( $k, $f ) . ( $f[2] ? '<p class="description">' . esc_html( $f[2] ) . '</p>' : '' ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rc_settings_field escapes every part.
		}
		if ( in_array( $tab, array( 'texts', 'general', 'registration' ), true ) ) {
			echo '<tr><td colspan="2"><p class="description">' . esc_html__( 'A text field left empty uses the text shown in grey.', 'researchcraft' ) . '</p></td></tr>';
		}
	}
	echo '</tbody></table>';
	submit_button();
	echo '</form></div>';
}

/**
 * Appearance > Bangladesh Academy for Research and Development guide.
 */
function rc_guide_page() {
	$l    = function ( $u, $t ) {
		return '<a href="' . esc_url( admin_url( $u ) ) . '">' . esc_html( $t ) . '</a>';
	};
	$s    = function ( $tab ) use ( $l ) {
		$t = rc_settings_tabs();
		return $l( 'themes.php?page=rc-settings&tab=' . $tab, __( 'Bangladesh Academy for Research and Development settings', 'researchcraft' ) . ' > ' . $t[ $tab ][0] );
	};
	$rows = array(
		array( __( 'Change a text on a page', 'researchcraft' ), $l( 'edit.php?post_type=page', __( 'Pages', 'researchcraft' ) ) . ': ' . esc_html__( 'open the page, click the text and type. Lines such as [rc_partners] are filled in from the lists below, so leave them where they are. [rc_email] and [rc_whatsapp] show the email and WhatsApp number from the settings.', 'researchcraft' ) ),
		array( __( 'Add a paper', 'researchcraft' ), $l( 'post-new.php?post_type=rc_paper', __( 'Publications > Add new', 'researchcraft' ) ) . ': ' . esc_html__( 'paste the DOI, press "Fill in from DOI", choose the main subject, then Publish.', 'researchcraft' ) ),
		array( __( 'Change the carousel', 'researchcraft' ), esc_html__( 'It shows every paper. To move one to the front, open it and tick "Show among the first in the moving carousel". Speed and moving: ', 'researchcraft' ) . $s( 'general' ) ),
		array( __( 'Journal logos and rankings', 'researchcraft' ), $l( 'edit-tags.php?taxonomy=rc_journal&post_type=rc_paper', __( 'Publications > Journals', 'researchcraft' ) ) . ': ' . esc_html__( 'a change shows on every paper in that journal. Publishers are in', 'researchcraft' ) . ' ' . $l( 'edit-tags.php?taxonomy=rc_publisher&post_type=rc_paper', __( 'Publications > Publishers', 'researchcraft' ) ) . '.' ),
		array( __( 'Start a new batch', 'researchcraft' ), $l( 'edit.php?post_type=rc_batch', __( 'Training batches', 'researchcraft' ) ) . ': ' . esc_html__( 'add the batch, fill in its dates and fee in the Details panel below the text, tick "This is the current batch" and publish. The home page, Training page and Register buttons follow. A draft changes nothing until it is published. Then check the batch texts on the Home page and in the questions.', 'researchcraft' ) ),
		array( __( 'Registration', 'researchcraft' ), esc_html__( 'Put the link of your form in "Registration link" of the current batch. Without it, the Register buttons follow', 'researchcraft' ) . ' ' . $s( 'registration' ) . ' ' . esc_html__( '(WhatsApp by default). The My account demo is switched on or off there too.', 'researchcraft' ) ),
		array( __( 'Publish a job circular', 'researchcraft' ), $l( 'edit.php?post_type=rc_job', __( 'Jobs and internships', 'researchcraft' ) ) . ': ' . esc_html__( 'open the position, untick "Coming soon", and fill in the details and the deadline. It closes by itself after the deadline.', 'researchcraft' ) ),
		array( __( 'People, partners, events, questions', 'researchcraft' ), $l( 'edit.php?post_type=rc_person', __( 'People', 'researchcraft' ) ) . ', ' . $l( 'edit.php?post_type=rc_partner', __( 'Partners', 'researchcraft' ) ) . ', ' . $l( 'edit.php?post_type=rc_event', __( 'Events', 'researchcraft' ) ) . ', ' . $l( 'edit.php?post_type=rc_faq', __( 'Questions (FAQ)', 'researchcraft' ) ) . '. ' . esc_html__( 'Order sets the position. Move an item to the trash to remove it; empty the trash to delete it for good.', 'researchcraft' ) ),
		array( __( 'Write a blog post', 'researchcraft' ), $l( 'post-new.php', __( 'Posts > Add new', 'researchcraft' ) ) . ': ' . esc_html__( 'write the title and text, choose a topic under Categories and a picture on the right, and fill in the box "Writer" below the text. Without a picture, a drawn cover is shown. Texts that guest writers send arrive in your email or WhatsApp; nothing appears on the website until you publish it. Comments wait in', 'researchcraft' ) . ' ' . $l( 'edit-comments.php', __( 'Comments', 'researchcraft' ) ) . '.' ),
		array( __( 'Add a review or recommendation', 'researchcraft' ), $l( 'post-new.php?post_type=rc_review', __( 'Reviews > Add new', 'researchcraft' ) ) . ': ' . esc_html__( 'write the person\'s name in the title, then their designation and their own words, and choose the photo on the right. The reviews move one after another on the Home and Training pages. Where they are shown:', 'researchcraft' ) . ' ' . $s( 'general' ) ),
		array( __( 'Pictures', 'researchcraft' ), esc_html__( 'Logos and photos are chosen on each item. "Remove" also hides the picture that came with the theme. A removed file can still be opened by its address until you delete it in', 'researchcraft' ) . ' ' . $l( 'upload.php', __( 'Media', 'researchcraft' ) ) . '.' ),
		array( __( 'Name, logo, search bar, questions', 'researchcraft' ), $s( 'general' ) . '. ' . esc_html__( 'A logo picture:', 'researchcraft' ) . ' ' . $l( 'customize.php?autofocus[section]=title_tagline', __( 'Customize > Site Identity', 'researchcraft' ) ) ),
		array( __( 'Email, WhatsApp, offices, social links, bottom line', 'researchcraft' ), $s( 'contact' ) ),
		array( __( 'Dark mode, colours, fonts, languages', 'researchcraft' ), $s( 'appearance' ) ),
		array( __( 'Page not found, blog and search texts', 'researchcraft' ), $s( 'texts' ) ),
		array( __( 'Words on buttons and small headings', 'researchcraft' ), $s( 'labels' ) ),
		array( __( 'German, Hungarian, Bangla, French, Arabic, Chinese and Spanish', 'researchcraft' ), $l( 'themes.php?page=rc-translations', __( 'Appearance > Translations', 'researchcraft' ) ) . ': ' . esc_html__( 'after you change an English text, add its translations here. Until then that text shows in English.', 'researchcraft' ) ),
		array( __( 'Menus', 'researchcraft' ), $l( 'nav-menus.php', __( 'Appearance > Menus', 'researchcraft' ) ) ),
		array( __( 'Who can change what', 'researchcraft' ), esc_html__( 'Editors and Administrators change pages, papers, journals, partners, batches, people, events, jobs and questions. Only Administrators change the settings, translations and menus.', 'researchcraft' ) ),
	);
	echo '<div class="wrap"><h1>' . esc_html__( 'Bangladesh Academy for Research and Development guide', 'researchcraft' ) . '</h1>';
	if ( ! rc_core() ) {
		echo '<div class="notice notice-error inline"><p>' . esc_html__( 'The Bangladesh Academy for Research and Development Core plugin is not active, so the lists below are not available.', 'researchcraft' ) . '</p></div>';
	}
	echo '<table class="widefat striped rc-guide"><tbody>';
	foreach ( $rows as $r ) {
		echo '<tr><td class="rc-g1"><strong>' . esc_html( $r[0] ) . '</strong></td><td>' . $r[1] . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every part is escaped above.
	}
	echo '</tbody></table></div>';
}
add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( 'appearance_page_rc-guide' === $hook ) {
			wp_enqueue_style( 'rc-settings', get_template_directory_uri() . '/assets/css/admin.css', array(), RC_VER );
		}
	}
);

/* ---- The Bangladesh Academy for Research and Development Core plugin ---- */

/**
 * Path of the plugin's main file, relative to the plugins folder.
 */
const RC_CORE_FILE = 'researchcraft-core/researchcraft-core.php';

/**
 * Version of the plugin that comes with the theme.
 */
const RC_CORE_VER = '1.1.6';

// A site that already has an older version of the plugin can replace it from the guide.
add_action(
	'admin_notices',
	function () {
		$s = get_current_screen();
		if ( $s && 'appearance_page_rc-guide' === $s->id && rc_core() && version_compare( RCC_VER, RC_CORE_VER, '<' ) && current_user_can( 'install_plugins' ) && ! ( defined( 'DISALLOW_FILE_MODS' ) && DISALLOW_FILE_MODS ) ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'A newer version of the Bangladesh Academy for Research and Development Core plugin comes with this theme. The content stays as it is.', 'researchcraft' ) . '</p><p><a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=rc_core' ), 'rc_core' ) ) . '">' . esc_html__( 'Update the plugin', 'researchcraft' ) . '</a></p></div>';
		}
	}
);

add_action(
	'admin_notices',
	function () {
		if ( rc_core() || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		$have = file_exists( WP_PLUGIN_DIR . '/' . RC_CORE_FILE );
		$can  = $have || ( current_user_can( 'install_plugins' ) && ! ( defined( 'DISALLOW_FILE_MODS' ) && DISALLOW_FILE_MODS ) );
		echo '<div class="notice notice-error"><p><strong>' . esc_html__( 'The Bangladesh Academy for Research and Development theme needs the Bangladesh Academy for Research and Development Core plugin.', 'researchcraft' ) . '</strong> ' . esc_html__( 'It holds the papers, partners, batches, people, events, jobs and questions, so they stay safe when the theme changes. Until it is active, those lists are empty on the website.', 'researchcraft' ) . '</p>';
		if ( $can ) {
			echo '<p><a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=rc_core' ), 'rc_core' ) ) . '">' . esc_html( $have ? __( 'Activate Bangladesh Academy for Research and Development Core', 'researchcraft' ) : __( 'Install and activate Bangladesh Academy for Research and Development Core', 'researchcraft' ) ) . '</a></p>';
		} else {
			echo '<p>' . esc_html__( 'Upload bard-research-core.zip in Plugins > Add New > Upload Plugin, then activate it.', 'researchcraft' ) . '</p>';
		}
		echo '</div>';
	}
);

add_action(
	'admin_post_rc_core',
	function () {
		check_admin_referer( 'rc_core' );
		if ( ! current_user_can( 'activate_plugins' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'researchcraft' ), 403 );
		}
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
		$msg = '';
		$old = rc_core() && version_compare( RCC_VER, RC_CORE_VER, '<' );
		if ( $old || ! file_exists( WP_PLUGIN_DIR . '/' . RC_CORE_FILE ) ) {
			if ( ! current_user_can( 'install_plugins' ) || ( defined( 'DISALLOW_FILE_MODS' ) && DISALLOW_FILE_MODS ) ) {
				wp_die( esc_html__( 'Sorry, you are not allowed to install plugins.', 'researchcraft' ), 403 );
			}
			require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
			// The plugin comes inside the theme folder, so nothing is downloaded.
			$up = new Plugin_Upgrader( new Automatic_Upgrader_Skin() );
			$ok = $up->install( get_template_directory() . '/plugin/bard-research-core.zip', array( 'overwrite_package' => true ) );
			if ( true !== $ok ) {
				$msg = 'install';
			}
		}
		if ( ! $msg ) {
			$r   = activate_plugin( RC_CORE_FILE );
			$msg = is_wp_error( $r ) ? 'activate' : 'ok';
		}
		wp_safe_redirect( admin_url( 'themes.php?page=rc-guide&rc_core=' . $msg ) );
		exit;
	}
);

add_action(
	'admin_notices',
	function () {
		$r = isset( $_GET['rc_core'] ) ? sanitize_key( wp_unslash( $_GET['rc_core'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only chooses a message.
		if ( 'ok' === $r ) {
			echo '<div class="notice notice-success"><p>' . esc_html__( 'Bangladesh Academy for Research and Development Core is active.', 'researchcraft' ) . '</p></div>';
		} elseif ( $r ) {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'Bangladesh Academy for Research and Development Core could not be installed from here. Upload bard-research-core.zip in Plugins > Add New > Upload Plugin, then activate it.', 'researchcraft' ) . '</p></div>';
		}
	}
);
