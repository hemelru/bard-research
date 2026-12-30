<?php
/**
 * Blog post.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

get_header();
the_post();
$rc_post = get_post();
if ( 'builder' === get_post_meta( get_the_ID(), '_elementor_edit_mode', true ) ) {
	echo '<div class="el">';
	the_content();
	echo '</div>';
} else {
	$rc_t = 'post' === $rc_post->post_type ? rc_topic( $rc_post ) : null;
	$rc_w = rc_writer( $rc_post );
	echo '<article class="bpo"><header class="pg bg-p"><div class="in"><div>' . ( $rc_t ? '<p class="bct"><a href="' . esc_url( get_category_link( $rc_t ) ) . '">' . esc_html( rc_text( $rc_t->name ) ) . '</a></p>' : '' ) . '<h1>' . esc_html( rc_text( get_the_title() ) ) . '</h1>' . rc_byline( $rc_post ) . '</div>' . rc_blog_cover( $rc_post, 'large' ) . '</div></header><div class="in body narrow bco">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- both functions escape every part.
	the_content();
	wp_link_pages();
	echo ( $rc_w['own'] ? '' : '<p class="note">' . esc_html( rc_l( 'b_views' ) ) . '</p>' ) . rc_share( $rc_post ) . '</div></article>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rc_share escapes every part.
	if ( comments_open() || get_comments_number() ) {
		echo '<section class="sec bg-t cmt" id="comments"><div class="in body narrow">';
		comments_template();
		echo '</div></section>';
	}
	$rc_more = 'post' === $rc_post->post_type ? get_posts(
		array(
			'numberposts' => 2,
			'exclude'     => array( get_the_ID() ), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- one post.
		)
	) : array();
	if ( $rc_more ) {
		echo '<section class="sec"><div class="in"><h2>' . esc_html( rc_l( 'b_more' ) ) . '</h2><div class="bls">';
		foreach ( $rc_more as $rc_p ) {
			echo rc_blog_card( $rc_p, false, 'h3' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rc_blog_card escapes every part.
		}
		echo '</div></div></section>';
	}
}
get_footer();
