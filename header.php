<?php
/**
 * Top of every page: the logo with dark mode and language, the menu bar, and the search box.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

$rc_flags = array(
	'en' => array( 'English', '<svg class="fg" viewBox="0 0 60 40" aria-hidden="true"><path fill="#012169" d="M0 0h60v40H0z"/><path stroke="#fff" stroke-width="8" d="m0 0 60 40M60 0 0 40"/><path stroke="#c8102e" stroke-width="3" d="m0 0 60 40M60 0 0 40"/><path stroke="#fff" stroke-width="13" d="M30 0v40M0 20h60"/><path stroke="#c8102e" stroke-width="8" d="M30 0v40M0 20h60"/></svg>' ),
	'de' => array( 'Deutsch', '<svg class="fg" viewBox="0 0 60 40" aria-hidden="true"><path d="M0 0h60v13.4H0z"/><path fill="#d00" d="M0 13.3h60v13.4H0z"/><path fill="#ffce00" d="M0 26.6h60V40H0z"/></svg>' ),
	'hu' => array( 'Magyar', '<svg class="fg" viewBox="0 0 60 40" aria-hidden="true"><path fill="#ce2939" d="M0 0h60v13.4H0z"/><path fill="#fff" d="M0 13.3h60v13.4H0z"/><path fill="#477050" d="M0 26.6h60V40H0z"/></svg>' ),
	'bn' => array( 'বাংলা', '<svg class="fg" viewBox="0 0 60 40" aria-hidden="true"><path fill="#006a4e" d="M0 0h60v40H0z"/><circle cx="27" cy="20" r="12" fill="#f42a41"/></svg>' ),
	'fr' => array( 'Français', '<svg class="fg" viewBox="0 0 60 40" aria-hidden="true"><path fill="#000091" d="M0 0h20v40H0z"/><path fill="#fff" d="M20 0h20v40H20z"/><path fill="#e1000f" d="M40 0h20v40H40z"/></svg>' ),
	'ar' => array( 'العربية', '<svg class="fg" viewBox="0 0 60 40" aria-hidden="true"><path fill="#0f6b63" d="M0 0h60v40H0z"/><text x="30" y="27" text-anchor="middle" font-size="27" font-weight="700" fill="#fff">ع</text></svg>' ), // No flag: Arabic is spoken in many countries.
	'zh' => array( '中文', '<svg class="fg" viewBox="0 0 60 40" aria-hidden="true"><path fill="#ee1c25" d="M0 0h60v40H0z"/><path fill="#ff0" d="m10 4 1.35 4.15h4.36l-3.53 2.56 1.35 4.15L10 12.3l-3.53 2.56 1.35-4.15-3.53-2.56h4.36z"/><g fill="#ff0"><circle cx="20" cy="4" r="1.6"/><circle cx="24" cy="8" r="1.6"/><circle cx="24" cy="14" r="1.6"/><circle cx="20" cy="18" r="1.6"/></g></svg>' ),
	'es' => array( 'Español', '<svg class="fg" viewBox="0 0 60 40" aria-hidden="true"><path fill="#aa151b" d="M0 0h60v40H0z"/><path fill="#f1bf00" d="M0 10h60v20H0z"/></svg>' ),
);
$rc_langs = rc_langs();
$rc_brand = rc_set( 'brand' );
$rc_tag   = rc_set( 'tagline' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> data-page="<?php echo esc_attr( rc_page_key() ); ?>">
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php echo esc_html( rc_l( 'skip' ) ); ?></a>
<header class="top"><div class="in">
<?php if ( has_custom_logo() ) : ?>
<div class="logo"><?php the_custom_logo(); ?></div>
<?php else : ?>
<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
<span class="lf" aria-hidden="true"></span>
	<?php // The name and tagline of the settings stand beside the logo. With both empty, the site title is there for screen readers only. ?>
<span<?php echo ! $rc_tag && ! $rc_brand ? ' class="vh"' : ''; ?>>
<b><?php echo esc_html( $rc_brand || $rc_tag ? $rc_brand : get_bloginfo( 'name' ) ); ?></b>
	<?php if ( $rc_tag ) : ?>
<span class="tg"><?php echo esc_html( $rc_tag ); ?></span>
	<?php endif; ?>
</span>
</a>
<?php endif; ?>
<?php if ( '1' === rc_set( 'mode_toggle' ) ) : ?>
<button type="button" id="md" aria-label="<?php echo esc_attr( rc_l( 'dark' ) ); ?>" title="<?php echo esc_attr( rc_l( 'dark' ) ); ?>"><svg class="mo2" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 14.3A8.5 8.5 0 0 1 9.7 3.5a8.5 8.5 0 1 0 10.8 10.8z"/></svg><svg class="su" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4.2"/><path d="M12 2.5v2M12 19.5v2M2.5 12h2M19.5 12h2M5.3 5.3l1.4 1.4M17.3 17.3l1.4 1.4M5.3 18.7l1.4-1.4M17.3 6.7l1.4-1.4"/></svg></button>
<?php endif; ?>
<?php if ( count( $rc_langs ) > 1 ) : ?>
<div class="lg2" data-nt><button type="button" id="lb" aria-haspopup="true" aria-expanded="false" aria-controls="lm" aria-label="<?php echo esc_attr( rc_l( 'language' ) . ': English' ); ?>"><span><?php echo $rc_flags['en'][1]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed drawing from this file. ?></span><b>EN</b><svg class="cv" viewBox="0 0 12 8" aria-hidden="true"><path d="m1 1.5 5 5 5-5" fill="none" stroke="currentColor" stroke-width="2"/></svg></button><div id="lm" hidden>
	<?php
	foreach ( $rc_langs as $rc_l ) {
		echo '<button type="button" data-l="' . esc_attr( $rc_l ) . '" lang="' . esc_attr( $rc_l ) . '">' . $rc_flags[ $rc_l ][1] . esc_html( $rc_flags[ $rc_l ][0] ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed drawings from this file.
	}
	?>
</div></div>
<?php endif; ?>
<button type="button" class="mb" id="menu" aria-expanded="false" aria-controls="nav"><?php echo esc_html( rc_l( 'menu' ) ); ?></button>
</div></header>
<div class="nb"><div class="in"><nav class="nav" id="nav" aria-label="<?php echo esc_attr( rc_l( 'nav' ) ); ?>"><?php echo rc_menu( 'primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rc_menu escapes every part. ?></nav></div></div>
<?php if ( '1' === rc_set( 'search_on' ) ) : ?>
<div class="sb"><div class="in"><form id="sf" role="search" aria-label="<?php echo esc_attr( rc_l( 'search_form' ) ); ?>"><label for="sq"<?php echo rc_set( 'search_label' ) === rc_setting_defaults()['search_label'] ? ' class="vh"' : ''; ?>><?php echo esc_html( rc_set( 'search_label' ) ); ?></label><input id="sq" type="search" autocomplete="off" spellcheck="false" enterkeyhint="search" aria-label="<?php echo esc_attr( rc_l( 'search_go' ) . ' ' . rc_set( 'search_label' ) ); ?>" aria-controls="sr" placeholder="<?php echo esc_attr( rc_set( 'search_placeholder' ) ); ?>"><button type="button" id="sx" aria-label="<?php echo esc_attr( rc_l( 'search_clear' ) ); ?>" hidden><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19"/></svg></button><button type="submit" aria-label="<?php echo esc_attr( rc_l( 'search_go' ) ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21"/></svg></button><div id="sr" hidden></div></form><p class="vh" id="sn" role="status"></p></div></div>
<?php endif; ?>
<main id="main">
