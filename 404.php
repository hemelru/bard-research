<?php
/**
 * Page not found.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="sec"><div class="in"><h1><?php echo esc_html( rc_set( 'nf_title' ) ); ?></h1><div class="nf"><?php echo wp_kses_post( wpautop( rc_set( 'nf_text' ) ) ); ?></div><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( rc_set( 'nf_button' ) ); ?></a></div></section>
<?php
get_footer();
