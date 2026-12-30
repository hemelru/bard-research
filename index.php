<?php
/**
 * Blog, archives and search results.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

get_header();
$rc_blog = is_home() || is_category() || is_tag() || is_date();
$rc_id   = is_home() ? rc_blog_id() : 0;
if ( is_search() ) {
	$rc_h = rc_set( 'results_for' ) . ' ' . get_search_query( false );
} elseif ( is_category() || is_tag() ) {
	$rc_h = rc_text( single_term_title( '', false ) );
} elseif ( is_archive() ) {
	$rc_h = wp_strip_all_tags( get_the_archive_title() );
} else {
	$rc_h = $rc_id ? rc_text( get_the_title( $rc_id ) ) : rc_set( 'blog_title' );
}
$rc_lead = $rc_id ? rc_text( get_post_field( 'post_excerpt', $rc_id ) ) : wp_strip_all_tags( is_category() || is_tag() ? term_description() : '' );
$rc_page = rc_blog_id() ? get_post( rc_blog_id() ) : null;
$rc_form = $rc_page && has_shortcode( $rc_page->post_content, 'rc_write' );
if ( $rc_blog ) {
	echo '<section class="pg bg-p bhd"><div class="in"><div><h1>' . esc_html( $rc_h ) . '</h1>' . ( $rc_lead ? '<p>' . esc_html( $rc_lead ) . '</p>' : '' ) . '</div>' . ( $rc_form ? '<p class="go"><a class="btn" href="' . esc_url( get_permalink( $rc_page ) . ( is_category() ? '#write-' . get_queried_object()->slug : '#write' ) ) . '">' . esc_html( rc_l( is_category() ? 'b_wsec' : 'b_send' ) ) . '</a></p>' : '' ) . '</div></section>';
	echo '<section class="sec"><div class="in">' . rc_topics(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rc_topics escapes every part.
} else {
	echo '<section class="sec"><div class="in"><h1>' . esc_html( $rc_h ) . '</h1>';
}
if ( have_posts() ) {
	echo '<div class="' . ( $rc_blog ? 'bls' : 'posts' ) . '">';
	$rc_n = 0;
	while ( have_posts() ) {
		the_post();
		if ( $rc_blog ) {
			// The newest post is large. An even number of cards stands under it.
			echo rc_blog_card( get_post(), ! $rc_n && is_home() && ! is_paged() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rc_blog_card escapes every part.
		} else {
			echo '<article><h2><a href="' . esc_url( get_permalink() ) . '">' . esc_html( rc_text( get_the_title() ) ) . '</a></h2><p>' . esc_html( rc_text( wp_strip_all_tags( get_the_excerpt() ) ) ) . '</p></article>';
		}
		++$rc_n;
	}
	echo '</div>';
	the_posts_pagination(
		array(
			'prev_text' => esc_html( rc_l( 'b_new' ) ),
			'next_text' => esc_html( rc_l( 'b_old' ) ),
		)
	);
} else {
	echo '<div class="nf">' . wp_kses_post( wpautop( is_category() && $rc_form ? rc_l( 'b_none' ) : rc_set( 'no_posts' ) ) ) . '</div>';
}
echo '</div></section>';
// The text of the blog page itself, with the form for guest writers.
if ( $rc_id && ! is_paged() ) {
	echo rc_body( $rc_page ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the page as written in the editor.
}
get_footer();
