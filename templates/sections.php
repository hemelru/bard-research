<?php
/**
 * Template Name: Bangladesh Academy for Research and Development sections (full width)
 * Template Post Type: page
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) {
	the_post();
	the_content();
}
get_footer();
