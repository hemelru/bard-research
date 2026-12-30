<?php
/**
 * Any other page, including pages built with Elementor.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

get_header();
the_post();
if ( 'builder' === get_post_meta( get_the_ID(), '_elementor_edit_mode', true ) ) {
	echo '<div class="el">';
	the_content();
	echo '</div>';
} else {
	?>
<article class="sec"><div class="in body narrow"><h1><?php the_title(); ?></h1>
	<?php
	the_post_thumbnail( 'large' );
	the_content();
	wp_link_pages();
	?>
</div></article>
	<?php
	if ( comments_open() || get_comments_number() ) {
		echo '<section class="sec flat"><div class="in body narrow">';
		comments_template();
		echo '</div></section>';
	}
}
get_footer();
