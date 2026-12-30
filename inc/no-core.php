<?php
/**
 * Stand-ins used when the Bangladesh Academy for Research and Development Core plugin is not active.
 * The pages still open; the lists of papers, partners, people and so on are empty until the plugin is activated.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

/**
 * No content types without the plugin.
 *
 * @return array
 */
function rc_types() {
	return array();
}

/**
 * Subjects of the questions.
 *
 * @return array
 */
function rc_faq_groups() {
	return apply_filters(
		'rc_faq_groups',
		array(
			'organization' => 'Our organization',
			'services'     => 'Services',
			'training'     => 'Training',
			'research'     => 'Research',
		)
	);
}

/**
 * No fields without the plugin.
 *
 * @param string $type Post type.
 * @return array
 */
function rc_fields( $type ) {
	unset( $type );
	return array();
}

/**
 * No meta values without the plugin.
 *
 * @param int    $id  Post ID.
 * @param string $key Field key.
 * @return string
 */
function rc_get( $id, $key ) {
	unset( $id, $key );
	return '';
}

/**
 * A title or term name as plain text.
 *
 * @param string $s Text.
 * @return string
 */
function rc_text( $s ) {
	return html_entity_decode( (string) $s, ENT_QUOTES, 'UTF-8' );
}

/**
 * A textarea with one entry on each line.
 *
 * @param string $s Text.
 * @return array
 */
function rc_lines( $s ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/u', (string) $s ) ), 'strlen' ) );
}

/**
 * No subjects without the plugin.
 *
 * @return array
 */
function rc_subjects() {
	return array();
}

/**
 * No items without the plugin.
 *
 * @param string $type Post type.
 * @param array  $args Query arguments.
 * @return array
 */
function rc_items( $type, $args = array() ) {
	unset( $type, $args );
	return array();
}

/**
 * No papers without the plugin.
 *
 * @param array $args Query arguments.
 * @return array
 */
function rc_papers( $args = array() ) {
	unset( $args );
	return array();
}

/**
 * No batch without the plugin.
 *
 * @return null
 */
function rc_current_batch() {
	return null;
}
