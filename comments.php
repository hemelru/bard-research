<?php
/**
 * Comments under blog posts.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
if ( have_comments() ) {
	echo '<h2>' . esc_html( rc_l( 'comments' ) ) . '</h2><ol>';
	wp_list_comments(
		array(
			'style'       => 'ol',
			'avatar_size' => 0,
		)
	);
	echo '</ol>';
	the_comments_navigation();
}
// Short form: name and email are enough. The email address is not shown.
$rc_in = function ( $n, $l, $type, $auto ) {
	return '<p class="comment-form-' . $n . '"><label>' . esc_html( rc_l( $l ) ) . '<input name="' . $n . '" type="' . $type . '" autocomplete="' . $auto . '" maxlength="100" required></label></p>';
};
$rc_wait = get_option( 'comment_moderation' ) || get_option( 'comment_previously_approved' );
comment_form(
	array(
		'title_reply'          => esc_html( rc_l( 'b_talk' ) ),
		'title_reply_before'   => '<h2 id="reply-title">',
		'title_reply_after'    => '</h2>',
		'comment_notes_before' => $rc_wait ? '<p class="cno">' . esc_html( rc_l( 'b_cnote' ) ) . '</p>' : '',
		'comment_field'        => '<p class="comment-form-comment"><label>' . esc_html( rc_l( 'b_comment' ) ) . '<textarea id="comment" name="comment" rows="5" maxlength="65525" required></textarea></label></p>',
		'fields'               => array(
			'author'  => $rc_in( 'author', 'b_cname', 'text', 'name' ),
			'email'   => $rc_in( 'email', 'b_email', 'email', 'email' ),
			'cookies' => '',
		),
		'submit_button'        => '<button type="submit" name="%1$s" id="%2$s" class="%3$s">%4$s</button>',
		'label_submit'         => rc_l( 'b_post' ),
	)
);
