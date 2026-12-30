<?php
/**
 * For a site that used this theme under its earlier name: a button in the guide that puts the new name into the texts saved in the database.
 * It appears only when the earlier name is found. A second button replaces the earlier email address and phone numbers.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

/**
 * Puts the new name in a value. Keys of lists are changed too, because translations are stored under their English text.
 *
 * @param mixed $v Text or list.
 * @return mixed
 */
function rc_new_name( $v ) {
	if ( is_array( $v ) ) {
		$o = array();
		foreach ( $v as $k => $x ) {
			$o[ is_string( $k ) ? rc_new_name( $k ) : $k ] = rc_new_name( $x );
		}
		return $o;
	}
	return is_string( $v ) ? preg_replace( '/Research' . 'Craft( Training (&|&amp;|and) Development)?/', 'Bangladesh Academy for Research and Development', $v ) : $v;
}

/**
 * Finds saved texts with the earlier name, and changes them when asked.
 *
 * @param bool $save Whether to change them.
 * @return int Number of saved items with the earlier name.
 */
function rc_old_name( $save = false ) {
	global $wpdb;
	$n     = 0;
	$like  = '%' . $wpdb->esc_like( 'Research' . 'Craft' ) . '%';
	$types = array_merge( array( 'page', 'post', 'nav_menu_item' ), array_keys( rc_types() ) );
	$in    = implode( ',', array_fill( 0, count( $types ), '%s' ) );
	// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL, WordPress.DB.PreparedSQLPlaceholders -- run by hand, a few hundred rows; $in holds only placeholders.
	$posts = $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_title, post_content, post_excerpt FROM $wpdb->posts WHERE post_type IN ($in) AND CONCAT(post_title, post_content, post_excerpt) LIKE BINARY %s", array_merge( $types, array( $like ) ) ), ARRAY_A );
	foreach ( $posts as $p ) {
		++$n;
		if ( $save ) {
			$id = (int) $p['ID'];
			unset( $p['ID'] );
			$wpdb->update( $wpdb->posts, rc_new_name( $p ), array( 'ID' => $id ) );
			clean_post_cache( $id );
		}
	}
	$meta = $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, post_id, meta_value FROM $wpdb->postmeta WHERE meta_key LIKE %s AND meta_value LIKE BINARY %s", $wpdb->esc_like( '_rc_' ) . '%', $like ) );
	foreach ( $meta as $m ) {
		++$n;
		if ( $save ) {
			$wpdb->update( $wpdb->postmeta, array( 'meta_value' => rc_new_name( $m->meta_value ) ), array( 'meta_id' => $m->meta_id ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
			clean_post_cache( (int) $m->post_id );
		}
	}
	// phpcs:enable
	foreach ( array( 'rc_settings', 'rc_translations', 'blogname', 'blogdescription' ) as $k ) {
		$v = get_option( $k );
		$w = rc_new_name( $v );
		if ( $w !== $v ) {
			++$n;
			if ( $save ) {
				remove_filter( 'sanitize_option_rc_settings', 'rc_sanitize_settings' ); // That filter expects the settings form.
				update_option( $k, $w );
			}
		}
	}
	foreach ( wp_get_nav_menus() as $m ) {
		$w = rc_new_name( $m->name );
		if ( $w !== $m->name ) {
			++$n;
			if ( $save ) {
				wp_update_term( $m->term_id, 'nav_menu', array( 'name' => wp_slash( $w ) ) );
			}
		}
	}
	return $n;
}

/**
 * Puts the new email address and phone numbers in a value.
 *
 * @param mixed $v Text or list.
 * @return mixed
 */
function rc_new_contact( $v ) {
	if ( is_array( $v ) ) {
		$o = array();
		foreach ( $v as $k => $x ) {
			$o[ is_string( $k ) ? rc_new_contact( $k ) : $k ] = rc_new_contact( $x );
			// Saved social links that still had an earlier address also get YouTube.
			if ( 'social' === $k && is_array( $x ) && $o[ $k ] !== $x && ! in_array( 'youtube', array_column( $x, 'net' ), true ) ) {
				$o[ $k ][] = array( 'net' => 'youtube', 'url' => 'https://www.youtube.com/@bangladeshacademyforresear8333', 'where' => 'both' ); // phpcs:ignore WordPress.Arrays
			}
		}
		return $o;
	}
	return is_string( $v ) ? preg_replace( array( '/info@researchcraft\.org/i', '/\+880[ -]?1936[ -]?568[ -]?408/', '/8801936568408/', '/\+36[ -]?20[ -]?430[ -]?4192/', '~facebook\.com/researchrctd/?~i', '~linkedin\.com/company/researchcraft-training-development/?~i' ), array( 'info@bardresearch.org', '+880 1722 044253', '8801722044253', '+36 70 884 5338', 'facebook.com/BARD.Research.Center', 'linkedin.com/company/bangladesh-academy-for-research-and-development-bard/' ), $v ) : $v;
}

/**
 * Finds saved settings and texts with the earlier email address or phone numbers, and changes them when asked.
 *
 * @param bool $save Whether to change them.
 * @return int Number of saved items with the earlier contact details.
 */
function rc_old_contact( $save = false ) {
	global $wpdb;
	$n = 0;
	foreach ( array( 'rc_settings', 'rc_translations' ) as $k ) {
		$v = get_option( $k );
		$w = rc_new_contact( $v );
		if ( $w !== $v ) {
			++$n;
			if ( $save ) {
				remove_filter( 'sanitize_option_rc_settings', 'rc_sanitize_settings' ); // That filter expects the settings form.
				update_option( $k, $w );
			}
		}
	}
	$types = array_merge( array( 'page', 'post', 'nav_menu_item' ), array_keys( rc_types() ) );
	$in    = implode( ',', array_fill( 0, count( $types ), '%s' ) );
	$find  = '(researchcraft[.]org|1936|4192|researchrctd|researchcraft-training)';
	// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL, WordPress.DB.PreparedSQLPlaceholders -- run by hand, a few hundred rows; $in holds only placeholders.
	foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_content, post_excerpt FROM $wpdb->posts WHERE post_type IN ($in) AND CONCAT(post_content, post_excerpt) REGEXP %s", array_merge( $types, array( $find ) ) ), ARRAY_A ) as $p ) {
		$id = (int) $p['ID'];
		unset( $p['ID'] );
		$w = rc_new_contact( $p );
		if ( $w !== $p ) {
			++$n;
			if ( $save ) {
				$wpdb->update( $wpdb->posts, $w, array( 'ID' => $id ) );
				clean_post_cache( $id );
			}
		}
	}
	foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, post_id, meta_value FROM $wpdb->postmeta WHERE (meta_key LIKE %s OR meta_key = '_menu_item_url') AND meta_value REGEXP %s", $wpdb->esc_like( '_rc_' ) . '%', $find ) ) as $m ) {
		$w = rc_new_contact( $m->meta_value );
		if ( $w !== $m->meta_value ) {
			++$n;
			if ( $save ) {
				$wpdb->update( $wpdb->postmeta, array( 'meta_value' => $w ), array( 'meta_id' => $m->meta_id ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
				clean_post_cache( (int) $m->post_id );
			}
		}
	}
	// phpcs:enable
	return $n;
}

/**
 * Corrects titles of the team and the Ethical Board that came with version 3.3.1 or earlier.
 *
 * @param bool $save Whether to change them.
 * @return int Number of saved items with an earlier title.
 */
function rc_old_titles( $save = false ) {
	$map = array(
		'Institutional Research Ethical Board' => 'Institutional Ethical Review Board',
		'Institutional Ethical Board' => 'Institutional Ethical Review Board',
		'Associate Professor in Management, University of Barishal, Bangladesh' => 'Professor in Management, University of Barishal, Bangladesh',
		'Assistant Professor, Jatiya Kabi Kazi Nazrul Islam University, Bangladesh' => 'Associate Professor, Jatiya Kabi Kazi Nazrul Islam University, Bangladesh',
		'Assistant Professor, BRAC Business School, BRAC University, Bangladesh' => 'Associate Professor, BRAC Business School, BRAC University, Bangladesh',
		'Research Assistant (RA), BI Norwegian Business School, Oslo, Norway & BRAC Business School, Dhaka, Bangladesh' => 'COO and Lead Researcher, Bangladesh Academy for Research and Development',
		'Chief Operating Officer (COO) and Lead Researcher of Bangladesh Academy for Research and Development.' => 'A researcher, university teacher and reviewer for established journals.',
		'COO and Lead Trainer, Bangladesh Academy for Research and Development' => 'COO and Lead Researcher, Bangladesh Academy for Research and Development',
		'Turn good questions into good research' => 'Where good questions become research that matters',
		'Md. Rashed is our COO and lead trainer.' => 'Md. Rashed is our COO and lead researcher.',
	);
	$n   = 0;
	if ( ! rc_core() || get_option( 'rc_titles_332' ) ) {
		return 0;
	}
	$l = rc_items( array( 'rc_person', 'rc_board', 'rc_faq' ), array( 'post_status' => 'any' ) );
	$b = (array) get_option( 'rc_pages', array() );
	if ( ! empty( $b['board'] ) && get_post( $b['board'] ) ) {
		$l[] = get_post( $b['board'] );
	}
	if ( ! empty( $b['home'] ) && get_post( $b['home'] ) ) {
		$l[] = get_post( $b['home'] );
	}
	$ugc = '<li>Research Assistant, University Grants Commission (UGC), Bangladesh</li>';
	$bi  = '<li>Research Assistant, BI Norwegian Business School, Oslo, Norway</li>';
	foreach ( $l as $p ) {
		$new = array(
			'post_title'   => strtr( $p->post_title, $map ),
			'post_content' => strtr( $p->post_content, $map ),
		);
		if ( false === strpos( $p->post_content, $bi ) ) { // The Oslo post moves from the title to the list of positions.
			$new['post_content'] = str_replace( $ugc, $bi . "\n<!-- /wp:list-item -->\n\n<!-- wp:list-item -->\n" . $ugc, $new['post_content'] );
		}
		$hit = $new['post_title'] !== $p->post_title || $new['post_content'] !== $p->post_content;
		if ( $hit && $save ) {
			wp_update_post( wp_slash( array( 'ID' => $p->ID ) + $new ) );
		}
		foreach ( array( 'role', 'roles', 'overview' ) as $k ) {
			$v = rc_get( $p->ID, $k );
			$w = strtr( $v, $map );
			if ( $w !== $v ) {
				$hit = true;
				if ( $save ) {
					update_post_meta( $p->ID, '_rc_' . $k, wp_slash( $w ) );
				}
			}
		}
		$n += $hit ? 1 : 0;
	}
	foreach ( get_posts( array( 'post_type' => 'nav_menu_item', 'post_status' => 'any', 'posts_per_page' => -1 ) ) as $p ) { // phpcs:ignore WordPress.Arrays
		if ( isset( $map[ $p->post_title ] ) ) {
			++$n;
			if ( $save ) {
				wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_title' => $map[ $p->post_title ] ) ) ); // phpcs:ignore WordPress.Arrays
			}
		}
	}
	$n += rc_board_section( $save ) ? 1 : 0;
	if ( $save ) {
		update_option( 'rc_titles_332', 1, false );
	}
	return $n;
}

add_action(
	'admin_post_rc_titles',
	function () {
		check_admin_referer( 'rc_titles' );
		if ( ! current_user_can( 'switch_themes' ) || ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'researchcraft' ), 403 );
		}
		rc_old_titles( true );
		wp_safe_redirect( admin_url( 'themes.php?page=rc-guide' ) );
		exit;
	}
);

add_action(
	'admin_notices',
	function () {
		$s = get_current_screen();
		if ( $s && 'appearance_page_rc-guide' === $s->id && current_user_can( 'switch_themes' ) && ! rc_team_update() && rc_old_titles() ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'This version corrects titles of the team and the Institutional Ethical Review Board, and shows the board on the Research page.', 'researchcraft' ) . '</p><p><a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=rc_titles' ), 'rc_titles' ) ) . '">' . esc_html__( 'Update titles and Research page', 'researchcraft' ) . '</a></p></div>';
		}
	}
);

add_action(
	'admin_post_rc_board',
	function () {
		check_admin_referer( 'rc_board' );
		if ( ! current_user_can( 'switch_themes' ) || ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'researchcraft' ), 403 );
		}
		rc_seed_board();
		wp_safe_redirect( admin_url( 'edit.php?post_type=rc_board' ) );
		exit;
	}
);

add_action(
	'admin_notices',
	function () {
		$s = get_current_screen();
		if ( $s && 'appearance_page_rc-guide' === $s->id && current_user_can( 'switch_themes' ) && get_option( 'rc_setup_v2' ) && rc_seed_board( false ) ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'This version has a page for the Institutional Ethical Review Board. The button adds the page, its seven members and a link under Research & Development in the menu.', 'researchcraft' ) . '</p><p><a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=rc_board' ), 'rc_board' ) ) . '">' . esc_html__( 'Add the Ethical Board', 'researchcraft' ) . '</a></p></div>';
		}
	}
);

add_action(
	'admin_post_rc_contact',
	function () {
		check_admin_referer( 'rc_contact' );
		if ( ! current_user_can( 'switch_themes' ) || ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'researchcraft' ), 403 );
		}
		rc_old_contact( true );
		wp_safe_redirect( admin_url( 'themes.php?page=rc-guide' ) );
		exit;
	}
);

add_action(
	'admin_notices',
	function () {
		$s = get_current_screen();
		if ( $s && 'appearance_page_rc-guide' === $s->id && current_user_can( 'switch_themes' ) && rc_old_contact() ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'Some saved settings or texts still show the earlier email address, phone numbers or social links. The button replaces them with info@bardresearch.org, +880 1722 044253, +36 70 884 5338 and the Academy\'s Facebook, LinkedIn and YouTube pages.', 'researchcraft' ) . '</p><p><a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=rc_contact' ), 'rc_contact' ) ) . '">' . esc_html__( 'Update the contact details', 'researchcraft' ) . '</a></p></div>';
		}
	}
);

/**
 * Puts the team of version 3.2.1 on a site that was set up earlier: adds the new founder, the rows, the new title and the answer about who runs the organization.
 *
 * @param bool $save Whether to change them.
 * @return bool Whether there is something to change.
 */
function rc_team_update( $save = false ) {
	$find = function ( $key ) {
		$p = get_posts( array( 'post_type' => array( 'rc_person', 'rc_faq' ), 'post_status' => 'any', 'posts_per_page' => 1, 'meta_key' => '_rc_seed', 'meta_value' => $key ) ); // phpcs:ignore
		return $p ? $p[0] : null;
	};
	if ( ! rc_core() || ! get_option( 'rc_setup_v2' ) || get_option( 'rc_team_321' ) || ! isset( rc_fields( 'rc_person' )['tier'] ) || ! $find( 'person-f' ) || 'Founder and Chairman, Bangladesh Academy for Research and Development' === rc_get( $find( 'person-f' )->ID, 'role' ) ) {
		return false;
	}
	if ( ! $save ) {
		return true;
	}
	$d = json_decode( (string) file_get_contents( get_template_directory() . '/inc/seed.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file that comes with the theme.
	foreach ( $d['people'] as $p ) {
		$old = $find( 'person-' . $p['id'] );
		if ( ! $p['about'] || ( ! $old && 't' !== $p['id'] ) ) {
			continue;
		}
		$meta = 't' === $p['id'] && ! $old ? array_diff_key( $p, array_flip( array( 'id', 'name', 'body', 'about', 'instructor' ) ) ) + array( 'about' => '1', 'instructor' => '0' ) : array( 'tier' => isset( $p['tier'] ) ? $p['tier'] : '' ); // phpcs:ignore WordPress.Arrays
		if ( in_array( $p['id'], array( 'f', 't', 'r' ), true ) ) {
			$meta += array(
				'role'  => $p['role'],
				'roles' => $p['roles'],
			);
		}
		$id = $old ? $old->ID : wp_insert_post( wp_slash( array( 'post_type' => 'rc_person', 'post_status' => 'publish', 'post_title' => $p['name'], 'post_content' => $p['body'], 'meta_input' => array( '_rc_seed' => 'person-t' ) ) ) ); // phpcs:ignore WordPress.Arrays
		wp_update_post(
			array(
				'ID'         => $id,
				'menu_order' => $p['about'],
			)
		);
		if ( 'f' === $p['id'] ) {
			wp_update_post(
				wp_slash(
					array(
						'ID'           => $id,
						'post_content' => str_replace( '<li>Founder, Bangladesh Academy for Research and Development (BARD)</li>', '<li>Founder and Chairman, Bangladesh Academy for Research and Development (BARD)</li>', $old->post_content ),
					)
				)
			);
		}
		foreach ( $meta as $k => $v ) {
			update_post_meta( $id, '_rc_' . $k, wp_slash( $v ) );
		}
	}
	$q = $find( 'faq-2' );
	if ( $q ) {
		wp_update_post(
			wp_slash(
				array(
					'ID'           => $q->ID,
					'post_content' => str_replace( array( 'Mohammad Fakhrul Islam and Md. Rashed are the founders. Md. Naeemur Rahman leads our secondary research. Their profiles are on the About page.', 'Mohammad Fakhrul Islam and Tania Akter are the founders. Md. Rashed is our COO and lead trainer. Md. Naeemur Rahman leads our secondary research. Their profiles are on the About page.' ), 'The founders are Mohammad Fakhrul Islam, Chairman, and Tania Akter, Secretary General. Md. Rashed is our COO and lead researcher. Md. Naeemur Rahman leads our secondary research. Their profiles are on the About page.', $q->post_content ),
				)
			)
		);
	}
	update_option( 'rc_team_321', 1, false );
	return true;
}

add_action(
	'admin_post_rc_team',
	function () {
		check_admin_referer( 'rc_team' );
		if ( ! current_user_can( 'switch_themes' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'researchcraft' ), 403 );
		}
		rc_team_update( true );
		wp_safe_redirect( admin_url( 'edit.php?post_type=rc_person' ) );
		exit;
	}
);

add_action(
	'admin_notices',
	function () {
		$s = get_current_screen();
		if ( $s && 'appearance_page_rc-guide' === $s->id && current_user_can( 'switch_themes' ) && rc_team_update() ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'This version has a new team: Mohammad Fakhrul Islam as Founder and Chairman, Tania Akter as Founder and Secretary General, Md. Rashed as COO and Lead Researcher, and three rows on the About page. Your other content stays as it is.', 'researchcraft' ) . '</p><p><a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=rc_team' ), 'rc_team' ) ) . '">' . esc_html__( 'Update the team', 'researchcraft' ) . '</a></p></div>';
		}
	}
);

add_action(
	'admin_post_rc_rename',
	function () {
		check_admin_referer( 'rc_rename' );
		if ( ! current_user_can( 'switch_themes' ) || ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'researchcraft' ), 403 );
		}
		$n = rc_old_name( true );
		wp_safe_redirect( admin_url( 'themes.php?page=rc-guide&rc_renamed=' . $n ) );
		exit;
	}
);

add_action(
	'admin_notices',
	function () {
		$s = get_current_screen();
		if ( ! $s || 'appearance_page_rc-guide' !== $s->id || ! current_user_can( 'switch_themes' ) ) {
			return;
		}
		if ( isset( $_GET['rc_renamed'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only chooses a message.
			echo '<div class="notice notice-success"><p>' . esc_html__( 'The saved texts now show the new name.', 'researchcraft' ) . '</p></div>';
			return;
		}
		$n = rc_old_name();
		if ( $n ) {
			/* translators: %s: number of texts. */
			echo '<div class="notice notice-info"><p>' . esc_html( sprintf( __( 'Saved texts that still show the earlier name of the website: %s. The button puts the new name in them. Email and web addresses are not changed. Back up the database first: this cannot be undone with a button.', 'researchcraft' ), number_format_i18n( $n ) ) ) . '</p><p><a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=rc_rename' ), 'rc_rename' ) ) . '">' . esc_html__( 'Put the new name in the saved texts', 'researchcraft' ) . '</a></p></div>';
		}
	}
);
