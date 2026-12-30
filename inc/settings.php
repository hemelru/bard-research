<?php
/**
 * Settings of the website, stored in one option (rc_settings), and the functions that read them.
 * Everything here can be changed in Appearance > Bangladesh Academy for Research and Development settings.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default settings. Empty contact fields hide their part of the page; empty texts and labels use these defaults.
 *
 * @return array
 */
function rc_setting_defaults() {
	return array(
		'brand'              => 'Bangladesh Academy for Research and Development',
		'tagline'            => '',
		'share_image'        => '',
		'search_on'          => '1',
		'search_label'       => 'Bangladesh Academy for Research and Development',
		'search_placeholder' => __( 'What are you looking for?', 'researchcraft' ),
		'popular'            => "PLS-SEM\nCircular economy\nRenewable energy\nOur partners",
		'contact_heading'    => __( 'Ask about a course or a joint project', 'researchcraft' ),
		'email'              => 'info@bardresearch.org',
		'whatsapp'           => '+880 1722 044253',
		'offices'            => array(
			array(
				'name'    => 'Dhaka',
				'address' => 'Basila City Developers Housing, Block-A, Road-1, House-07 (BS Heaven), Mohammadpur, Dhaka-1209, Bangladesh',
				'phone'   => '',
				'wa'      => '1',
			),
			array(
				'name'    => 'Budapest',
				'address' => 'Pottoys utca 11, 1098 Budapest, Hungary',
				'phone'   => '+36 70 884 5338',
				'wa'      => '0',
			),
		),
		'social'             => array(
			array(
				'net'   => 'whatsapp',
				'url'   => '',
				'where' => 'both',
			),
			array(
				'net'   => 'facebook',
				'url'   => 'https://www.facebook.com/BARD.Research.Center',
				'where' => 'both',
			),
			array(
				'net'   => 'linkedin',
				'url'   => 'https://www.linkedin.com/company/bangladesh-academy-for-research-and-development-bard/',
				'where' => 'both',
			),
			array(
				'net'   => 'youtube',
				'url'   => 'https://www.youtube.com/@bangladeshacademyforresear8333',
				'where' => 'both',
			),
			array(
				'net'   => 'scopus',
				'url'   => 'https://www.scopus.com/pages/organization/60343076',
				'where' => 'both',
			),
		),
		'copyright'          => '© {year} Bangladesh Academy for Research and Development',
		'account'            => 'off',
		'reg_fallback'       => 'whatsapp',
		'reg_message'        => __( 'Hello Bangladesh Academy for Research and Development, I would like to register for {batch}.', 'researchcraft' ),
		'mode0'              => 'light',
		'mode_toggle'        => '1',
		'c_o'                => '#f0b544',
		'c_g'                => '#dcefeb',
		'c_b'                => '#eef0f9',
		'c_p'                => '#262b6b',
		'fonts'              => 'local',
		'langs'              => array( 'de', 'hu', 'bn', 'fr', 'ar', 'zh', 'es' ),
		'lang0'              => 'en',
		'sc_docs'            => '23',
		'sc_subjects'        => "Business, Management and Accounting|7\nEnvironmental Science|7\nSocial Sciences|7\nEnergy|6\nEconomics, Econometrics and Finance|4\nDecision Sciences|3\nEngineering|3\nAgricultural and Biological Sciences|2\nMedicine|2\nMultidisciplinary|2\nOther areas|5",
		'sc_goals'           => "1|1\n7|11\n8|7\n9|16\n10|1\n11|1\n12|5\n13|9\n17|14",
		'sc_key'             => '',
		'sc_url'             => 'https://www.scopus.com/pages/organization/60343076',
		'sc_date'            => 'December 2026',
		'autoplay'           => '1',
		'speed'              => '5',
		'reviews_where'      => 'home',
		'faq_on'             => '1',
		'visits_on'          => '1',
		'nf_title'           => __( 'This page is not here', 'researchcraft' ),
		'nf_text'            => __( 'The address may have changed. The home page links to everything on the site.', 'researchcraft' ),
		'nf_button'          => __( 'Go to the home page', 'researchcraft' ),
		'blog_title'         => __( 'Blog', 'researchcraft' ),
		'results_for'        => __( 'Results for', 'researchcraft' ),
		'no_posts'           => __( 'Nothing has been published here yet.', 'researchcraft' ),
		'labels'             => array(),
	);
}

/**
 * Settings that fall back to their default when left empty.
 *
 * @return string[]
 */
function rc_required_settings() {
	return array( 'search_label', 'search_placeholder', 'nf_title', 'nf_text', 'nf_button', 'blog_title', 'results_for', 'no_posts', 'reg_message', 'speed', 'c_o', 'c_g', 'c_b', 'c_p' );
}

/**
 * Saved settings. Values that are still the standard ones of the theme's earlier name and design count as not saved,
 * so a site that used it before gets the new name and colours. Anything the site's owner chose stays.
 *
 * @return array
 */
function rc_saved_settings() {
	$s   = (array) get_option( 'rc_settings', array() );
	$old = 'Research' . 'Craft';
	foreach ( array(
		'brand'        => $old,
		'tagline'      => 'Training & Development',
		'search_label' => $old,
		'copyright'    => '© {year} ' . $old . ' Training & Development',
		'reg_message'  => 'Hello ' . $old . ', I would like to register for {batch}.',
		'c_o'          => '#f1592a',
		'c_g'          => '#95cb4b',
		'c_b'          => '#55b4e2',
		'c_p'          => '#7d3c8f',
	) as $k => $v ) {
		if ( isset( $s[ $k ] ) && $v === $s[ $k ] ) {
			unset( $s[ $k ] );
		}
	}
	return $s;
}

/**
 * One setting.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function rc_set( $key ) {
	static $all = null;
	if ( null === $all || doing_action( 'update_option_rc_settings' ) ) {
		$all = wp_parse_args( rc_saved_settings(), rc_setting_defaults() );
	}
	$v = isset( $all[ $key ] ) ? $all[ $key ] : '';
	if ( '' === $v && in_array( $key, rc_required_settings(), true ) ) {
		$v = rc_setting_defaults()[ $key ];
	}
	return $v;
}
add_action(
	'update_option_rc_settings',
	function () {
		rc_set( 'brand' ); // Reloads the cached settings.
	}
);

/**
 * Words on buttons, headings and messages that come from the theme: key => default, group.
 * The Bangladesh Academy for Research and Development settings page lists them; an empty field uses the default.
 *
 * @return array
 */
function rc_labels() {
	$h = __( 'Header and search', 'researchcraft' );
	$p = __( 'Publications', 'researchcraft' );
	$a = __( 'Partners and people', 'researchcraft' );
	$t = __( 'Training', 'researchcraft' );
	$j = __( 'Jobs and internships', 'researchcraft' );
	$q = __( 'Questions', 'researchcraft' );
	$o = __( 'Other', 'researchcraft' );
	$g = __( 'Support the Academy', 'researchcraft' );
	$b = __( 'Blog', 'researchcraft' );
	return array(
		'skip'           => array( __( 'Skip to content', 'researchcraft' ), $h ),
		'menu'           => array( __( 'Menu', 'researchcraft' ), $h ),
		'nav'            => array( __( 'Main', 'researchcraft' ), $h ),
		'board'          => array( __( 'See the board', 'researchcraft' ), $a ),
		'g_f1'           => array( __( 'papers on this website', 'researchcraft' ), $g ),
		'g_f2'           => array( __( 'training batches', 'researchcraft' ), $g ),
		'g_f3'           => array( __( 'institutions in our network', 'researchcraft' ), $g ),
		'g_f4'           => array( __( 'countries', 'researchcraft' ), $g ),
		'g_what'         => array( __( 'What would you like to support?', 'researchcraft' ), $g ),
		'g_how'          => array( __( 'How would you like to help?', 'researchcraft' ), $g ),
		'g_urgent'       => array( __( 'Urgent research', 'researchcraft' ), $g ),
		'g_talent'       => array( __( 'Training for young talent', 'researchcraft' ), $g ),
		'g_intern'       => array( __( 'Internship programs', 'researchcraft' ), $g ),
		'g_mentor'       => array( __( 'Mentors from leading institutions', 'researchcraft' ), $g ),
		'g_workshop'     => array( __( 'Research workshops', 'researchcraft' ), $g ),
		'g_seminar'      => array( __( 'Seminars', 'researchcraft' ), $g ),
		'g_conf'         => array( __( 'Conferences', 'researchcraft' ), $g ),
		'g_travel'       => array( __( 'Travel grants', 'researchcraft' ), $g ),
		'g_need'         => array( __( 'Where it is needed most', 'researchcraft' ), $g ),
		'g_once'         => array( __( 'Give once', 'researchcraft' ), $g ),
		'g_month'        => array( __( 'Give every month', 'researchcraft' ), $g ),
		'g_person'       => array( __( 'Sponsor one person', 'researchcraft' ), $g ),
		'g_study'        => array( __( 'Fund a study', 'researchcraft' ), $g ),
		'g_time'         => array( __( 'Give your time', 'researchcraft' ), $g ),
		'g_things'       => array( __( 'Give equipment or data', 'researchcraft' ), $g ),
		'g_host'         => array( __( 'Arrange an event with us', 'researchcraft' ), $g ),
		'g_name'         => array( __( 'Your name (optional)', 'researchcraft' ), $g ),
		'g_amount'       => array( __( 'Amount and currency (optional)', 'researchcraft' ), $g ),
		'g_msg'          => array( __( 'Message, for example a study you suggest (optional)', 'researchcraft' ), $g ),
		'g_mail'         => array( __( 'Write the email', 'researchcraft' ), $g ),
		'g_wa'           => array( __( 'Send on WhatsApp', 'researchcraft' ), $g ),
		'g_open'         => array( __( 'The button opens your own email or WhatsApp with the message ready. Nothing is sent until you send it.', 'researchcraft' ), $g ),
		'g_safe'         => array( __( 'We never ask for card or bank details on this website.', 'researchcraft' ), $g ),
		'g_sub'          => array( __( 'I would like to support the Academy', 'researchcraft' ), $g ),
		'b_all'          => array( __( 'All posts', 'researchcraft' ), $b ),
		'b_topics'       => array( __( 'Sections of the blog', 'researchcraft' ), $b ),
		'b_min'          => array( __( 'min read', 'researchcraft' ), $b ),
		'b_secs'         => array( __( 'All sections', 'researchcraft' ), $b ),
		'b_wsec'         => array( __( 'Write for this section', 'researchcraft' ), $b ),
		'b_none'         => array( __( 'Nobody has written here yet. Yours could be the first post.', 'researchcraft' ), $b ),
		'b_kind'         => array( __( 'Which section is it for?', 'researchcraft' ), $b ),
		'b_name'         => array( __( 'Your name', 'researchcraft' ), $b ),
		'b_inst'         => array( __( 'Your position and institution', 'researchcraft' ), $b ),
		'b_title'        => array( __( 'Title of your piece', 'researchcraft' ), $b ),
		'b_text'         => array( __( 'A summary, or the full text', 'researchcraft' ), $b ),
		'b_note'         => array( __( 'The button opens your own email or WhatsApp with the message ready. You can attach your text and a photo to the email.', 'researchcraft' ), $b ),
		'b_sub'          => array( __( 'I would like to write for your blog', 'researchcraft' ), $b ),
		'b_send'         => array( __( 'Write for our blog', 'researchcraft' ), $b ),
		'b_views'        => array( __( 'The views in this post are those of the writer, not of the Academy.', 'researchcraft' ), $b ),
		'b_share'        => array( __( 'Share', 'researchcraft' ), $b ),
		'b_email'        => array( __( 'Email', 'researchcraft' ), $b ),
		'b_more'         => array( __( 'More from the blog', 'researchcraft' ), $b ),
		'b_new'          => array( __( 'Newer posts', 'researchcraft' ), $b ),
		'b_old'          => array( __( 'Older posts', 'researchcraft' ), $b ),
		'b_talk'         => array( __( 'Share your thoughts', 'researchcraft' ), $b ),
		'b_cnote'        => array( __( 'Your email address is not shown. Your first comment appears after we have read it.', 'researchcraft' ), $b ),
		'b_comment'      => array( __( 'Comment', 'researchcraft' ), $b ),
		'b_cname'        => array( __( 'Name', 'researchcraft' ), $b ),
		'b_post'         => array( __( 'Post the comment', 'researchcraft' ), $b ),
		'p_by'           => array( __( 'Arrange by', 'researchcraft' ), $p ),
		'p_year'         => array( __( 'Year', 'researchcraft' ), $p ),
		'p_goal'         => array( __( 'Sustainable Development Goal', 'researchcraft' ), $p ),
		'p_ally'         => array( __( 'All years', 'researchcraft' ), $p ),
		'p_allg'         => array( __( 'All goals', 'researchcraft' ), $p ),
		'p_per'          => array( __( 'Papers per year', 'researchcraft' ), $p ),
		'p_sdgs'         => array( __( 'UN Sustainable Development Goals', 'researchcraft' ), $p ),
		'p_sdgt'         => array( __( 'Our papers relate to these goals. Choose a goal to see its papers.', 'researchcraft' ), $p ),
		'p_sdgn'         => array( __( 'We chose the goals of each paper from its topic. They are not a rating by the United Nations.', 'researchcraft' ), $p ),
		'p_uni'          => array( __( 'University', 'researchcraft' ), $p ),
		'p_auth'         => array( __( 'Author', 'researchcraft' ), $p ),
		'p_ctry'         => array( __( 'Country', 'researchcraft' ), $p ),
		'sc_title'       => array( __( 'The Academy in Scopus', 'researchcraft' ), $p ),
		'sc_text'        => array( __( 'What Scopus lists under the name of the Academy.', 'researchcraft' ), $p ),
		'sc_docs'        => array( __( 'documents', 'researchcraft' ), $p ),
		'sc_doc'         => array( __( 'document', 'researchcraft' ), $p ),
		'sc_sub'         => array( __( 'Subject areas', 'researchcraft' ), $p ),
		'sc_note'        => array( __( 'A document can belong to several subject areas and goals. Scopus assigns them. The list of papers on this page has the same documents, but we chose their goals ourselves, so the numbers can differ.', 'researchcraft' ), $p ),
		'sc_link'        => array( __( 'See the page in Scopus', 'researchcraft' ), $p ),
		'sc_new'         => array( __( 'New in Scopus, not yet in the list below', 'researchcraft' ), $p ),
		'sc_id'          => array( __( 'Scopus organization ID', 'researchcraft' ), $p ),
		'p_un'           => array( __( 'The icons are from the United Nations. The United Nations has not approved this website, and it does not reflect their views.', 'researchcraft' ), $p ),
		'p_pub'          => array( __( 'Publisher', 'researchcraft' ), $p ),
		'p_allb'         => array( __( 'All publishers', 'researchcraft' ), $p ),
		'p_nob'          => array( __( 'Other publishers', 'researchcraft' ), $p ),
		'p_allu'         => array( __( 'All universities', 'researchcraft' ), $p ),
		'p_alla'         => array( __( 'All authors', 'researchcraft' ), $p ),
		'p_allc'         => array( __( 'All countries', 'researchcraft' ), $p ),
		'p_all'          => array( __( 'Show all', 'researchcraft' ), $p ),
		'p_one'          => array( __( 'paper', 'researchcraft' ), $p ),
		'p_few'          => array( __( 'papers', 'researchcraft' ), $p ),
		'p_dirt'         => array( __( 'Choose one to see its papers. A joint paper is counted for everyone who took part.', 'researchcraft' ), $p ),
		'p_dirn'         => array( __( 'Universities and countries are those given for the authors in the records of the paper. An author may work elsewhere now.', 'researchcraft' ), $p ),
		'p_nod'          => array( __( 'No date', 'researchcraft' ), $p ),
		'net_inst'       => array( __( 'institutions', 'researchcraft' ), $a ),
		'net_inst1'      => array( __( 'institution', 'researchcraft' ), $a ),
		'net_ctry'       => array( __( 'countries', 'researchcraft' ), $a ),
		'net_docs'       => array( __( 'joint papers', 'researchcraft' ), $a ),
		'net_docs1'      => array( __( 'joint paper', 'researchcraft' ), $a ),
		'net_hint'       => array( __( 'Choose a country on the map or in the list below. A larger dot means more institutions.', 'researchcraft' ), $a ),
		'net_all'        => array( __( 'All countries', 'researchcraft' ), $a ),
		'net_pick'       => array( __( 'Country', 'researchcraft' ), $a ),
		'net_sort'       => array( __( 'Sort by', 'researchcraft' ), $a ),
		'net_most'       => array( __( 'Most joint papers', 'researchcraft' ), $a ),
		'net_az'         => array( __( 'Name A to Z', 'researchcraft' ), $a ),
		'net_more'       => array( __( 'Show all institutions', 'researchcraft' ), $a ),
		'net_full'       => array( __( 'See the full network', 'researchcraft' ), $a ),
		'net_map'        => array( __( 'World map of the collaborating institutions', 'researchcraft' ), $a ),
		'v_title'        => array( __( 'Visitors', 'researchcraft' ), $o ),
		'v_online'       => array( __( 'Online now', 'researchcraft' ), $o ),
		'v_today'        => array( __( 'Today', 'researchcraft' ), $o ),
		'v_week'         => array( __( 'This week', 'researchcraft' ), $o ),
		'v_month'        => array( __( 'This month', 'researchcraft' ), $o ),
		'v_year'         => array( __( 'This year', 'researchcraft' ), $o ),
		'v_last'         => array( __( 'Last year', 'researchcraft' ), $o ),
		'v_total'        => array( __( 'In total', 'researchcraft' ), $o ),
		'v_since'        => array( __( 'Counting since', 'researchcraft' ), $o ),
		'v_land'         => array( __( 'Visitors by country', 'researchcraft' ), $o ),
		'v_none'         => array( __( 'A country is added here with each new visitor.', 'researchcraft' ), $o ),
		'p_tba'          => array( __( 'Name to be announced', 'researchcraft' ), $a ),
		'p_pos'          => array( __( 'Position and institution', 'researchcraft' ), $a ),
		'net_here'       => array( __( 'Our office', 'researchcraft' ), $a ),
		'net_two'        => array( __( 'Each line starts at the nearer of our offices.', 'researchcraft' ), $a ),
		'net_src'        => array( __( 'Joint papers as counted in Scopus, December 2026. One paper can belong to several institutions.', 'researchcraft' ), $a ),
		'submenu'        => array( __( 'Show the pages under this one', 'researchcraft' ), $h ),
		'dark'           => array( __( 'Switch to dark mode', 'researchcraft' ), $h ),
		'light'          => array( __( 'Switch to light mode', 'researchcraft' ), $h ),
		'language'       => array( __( 'Language', 'researchcraft' ), $h ),
		'search_form'    => array( __( 'Search this website', 'researchcraft' ), $h ),
		'search_clear'   => array( __( 'Clear search', 'researchcraft' ), $h ),
		'search_go'      => array( __( 'Search', 'researchcraft' ), $h ),
		'popular'        => array( __( 'Popular searches', 'researchcraft' ), $h ),
		'near'           => array( __( 'No exact match. These are the closest results.', 'researchcraft' ), $h ),
		'onsite'         => array( __( 'On this website', 'researchcraft' ), $h ),
		'people'         => array( __( 'People', 'researchcraft' ), $h ),
		'pubs'           => array( __( 'Publications', 'researchcraft' ), $h ),
		'seeall'         => array( __( 'See all matching papers', 'researchcraft' ), $h ),
		'none'           => array( __( 'Nothing found for this search.', 'researchcraft' ), $h ),
		'try'            => array( __( 'Try a shorter word, or ask us directly:', 'researchcraft' ), $h ),
		'results'        => array( __( 'results', 'researchcraft' ), $h ),
		'latest'         => array( __( 'Latest publications', 'researchcraft' ), $p ),
		'psearch'        => array( __( 'Search title, author, university, country, journal or publisher', 'researchcraft' ), $p ),
		'subject'        => array( __( 'Subject', 'researchcraft' ), $p ),
		'allsub'         => array( __( 'All subjects', 'researchcraft' ), $p ),
		'other'          => array( __( 'Other papers', 'researchcraft' ), $p ),
		'nomatch'        => array( __( 'No papers match. Try a shorter search or choose all subjects.', 'researchcraft' ), $p ),
		'pubby'          => array( __( 'Published by', 'researchcraft' ), $p ),
		'ranks'          => array( __( 'Journal rankings', 'researchcraft' ), $p ),
		'scopus'         => array( 'Scopus', $p ),
		'ajg'            => array( 'ABS/AJG', $p ),
		'abdc'           => array( 'ABDC', $p ),
		'wos'            => array( 'WoS', $p ),
		'if'             => array( 'IF', $p ),
		'iftitle'        => array( __( '2025 Journal Impact Factor', 'researchcraft' ), $p ),
		'featured'       => array( __( 'Featured papers', 'researchcraft' ), $p ),
		'prev'           => array( __( 'Previous paper', 'researchcraft' ), $p ),
		'next'           => array( __( 'Next paper', 'researchcraft' ), $p ),
		'pause'          => array( __( 'Pause rotation', 'researchcraft' ), $p ),
		'play'           => array( __( 'Start rotation', 'researchcraft' ), $p ),
		'show'           => array( __( 'Show', 'researchcraft' ), $p ),
		'read'           => array( __( 'Read', 'researchcraft' ), $p ),
		'reviews'        => array( __( 'Reviews and recommendations', 'researchcraft' ), $a ),
		'rev_prev'       => array( __( 'Previous review', 'researchcraft' ), $a ),
		'rev_next'       => array( __( 'Next review', 'researchcraft' ), $a ),
		'local'          => array( __( 'Local partners', 'researchcraft' ), $a ),
		'intl'           => array( __( 'International partners', 'researchcraft' ), $a ),
		'aims'           => array( __( 'Where our aims meet', 'researchcraft' ), $a ),
		'together'       => array( __( 'What we do together', 'researchcraft' ), $a ),
		'letter'         => array( __( 'Agreement letter', 'researchcraft' ), $a ),
		'open_letter'    => array( __( 'Open the agreement letter', 'researchcraft' ), $a ),
		'view_letter'    => array( __( 'View the letter', 'researchcraft' ), $a ),
		'joint'          => array( __( 'Joint publications', 'researchcraft' ), $a ),
		'nojoint'        => array( __( 'None yet. Papers will be added here when they are published.', 'researchcraft' ), $a ),
		'more'           => array( __( 'Show more papers', 'researchcraft' ), $a ),
		'close'          => array( __( 'Close', 'researchcraft' ), $a ),
		'register'       => array( __( 'Register for', 'researchcraft' ), $t ),
		'starts'         => array( __( 'starts', 'researchcraft' ), $t ),
		'begins'         => array( __( 'begins', 'researchcraft' ), $t ),
		'completion'     => array( __( 'Completion', 'researchcraft' ), $t ),
		'cc'             => array( __( 'Completion and certificate', 'researchcraft' ), $t ),
		'classes'        => array( __( 'classes', 'researchcraft' ), $t ),
		'classes_p'      => array( __( 'classes (projected)', 'researchcraft' ), $t ),
		'online'         => array( __( 'Live online', 'researchcraft' ), $t ),
		'next_online'    => array( __( ', live online', 'researchcraft' ), $t ),
		'place'          => array( __( 'Place', 'researchcraft' ), $t ),
		'certificate'    => array( __( 'Certificate', 'researchcraft' ), $t ),
		'on_completion'  => array( __( 'on completion', 'researchcraft' ), $t ),
		'next_cc'        => array( __( 'completion and certificate', 'researchcraft' ), $t ),
		'next_c'         => array( __( 'completion', 'researchcraft' ), $t ),
		'fee'            => array( __( 'Course fee', 'researchcraft' ), $t ),
		'next_fee'       => array( __( 'course fee', 'researchcraft' ), $t ),
		'programme'      => array( __( 'See the programme', 'researchcraft' ), $t ),
		'batch'          => array( __( 'Batch', 'researchcraft' ), $t ),
		'timeline'       => array( __( 'timeline', 'researchcraft' ), $t ),
		'pbegins'        => array( __( 'Programme begins', 'researchcraft' ), $t ),
		'period'         => array( __( 'Training period', 'researchcraft' ), $t ),
		'job'            => array( __( 'Job', 'researchcraft' ), $j ),
		'intern'         => array( __( 'Internship', 'researchcraft' ), $j ),
		'soon'           => array( __( 'Coming soon', 'researchcraft' ), $j ),
		'open'           => array( __( 'Open', 'researchcraft' ), $j ),
		'closed'         => array( __( 'Closed', 'researchcraft' ), $j ),
		'does'           => array( __( 'What you will do', 'researchcraft' ), $j ),
		'need'           => array( __( 'What we ask for', 'researchcraft' ), $j ),
		'type'           => array( __( 'Type', 'researchcraft' ), $j ),
		'location'       => array( __( 'Location', 'researchcraft' ), $j ),
		'hours'          => array( __( 'Hours', 'researchcraft' ), $j ),
		'deadline'       => array( __( 'Deadline', 'researchcraft' ), $j ),
		'tba'            => array( __( 'To be announced', 'researchcraft' ), $j ),
		'shut'           => array( __( 'Applications for this position are closed.', 'researchcraft' ), $j ),
		'apply'          => array( __( 'Apply by email', 'researchcraft' ), $j ),
		'application'    => array( __( 'Application:', 'researchcraft' ), $j ),
		'jtype'          => array( __( 'Type of position', 'researchcraft' ), $j ),
		'all'            => array( __( 'All', 'researchcraft' ), $j ),
		'jobs'           => array( __( 'Jobs', 'researchcraft' ), $j ),
		'interns'        => array( __( 'Internships', 'researchcraft' ), $j ),
		'none_soon'      => array( __( 'No position is open right now. Circulars for the positions below will be published here soon.', 'researchcraft' ), $j ),
		'none_open'      => array( __( 'No position is open right now. New circulars will appear here.', 'researchcraft' ), $j ),
		'faq'            => array( __( 'Frequently asked questions', 'researchcraft' ), $q ),
		'faq_hint'       => array( __( 'Choose a subject, then a question.', 'researchcraft' ), $q ),
		'faq_subject'    => array( __( 'Question subject', 'researchcraft' ), $q ),
		'g_organization' => array( __( 'Our organization', 'researchcraft' ), $q ),
		'g_services'     => array( __( 'Services', 'researchcraft' ), $q ),
		'g_training'     => array( __( 'Training', 'researchcraft' ), $q ),
		'g_research'     => array( __( 'Research', 'researchcraft' ), $q ),
		'comments'       => array( __( 'Comments', 'researchcraft' ), $o ),
	);
}

/**
 * A label: the text saved in the settings, or its default.
 *
 * @param string $key Label key.
 * @return string Plain text, not escaped.
 */
function rc_l( $key ) {
	$saved = rc_set( 'labels' );
	if ( is_array( $saved ) && isset( $saved[ $key ] ) && '' !== $saved[ $key ] ) {
		return $saved[ $key ];
	}
	$all = rc_labels();
	return isset( $all[ $key ] ) ? $all[ $key ][0] : $key;
}

// The subjects of the questions use the labels.
add_filter(
	'rc_faq_groups',
	function ( $g ) {
		foreach ( $g as $k => $v ) {
			if ( isset( rc_labels()[ 'g_' . $k ] ) ) {
				$g[ $k ] = rc_l( 'g_' . $k );
			}
		}
		return $g;
	}
);

/**
 * Social networks the theme has icons for: key => name, icon path (Simple Icons, CC0).
 *
 * @return array
 */
function rc_networks() {
	$icons = array(
		'whatsapp'      => 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z',
		'facebook'      => 'M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z',
		'linkedin'      => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z',
		'youtube'       => 'M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z',
		'x'             => 'M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z',
		'instagram'     => 'M7.0301.084c-1.2768.0602-2.1487.264-2.911.5634-.7888.3075-1.4575.72-2.1228 1.3877-.6652.6677-1.075 1.3368-1.3802 2.127-.2954.7638-.4956 1.6365-.552 2.914-.0564 1.2775-.0689 1.6882-.0626 4.947.0062 3.2586.0206 3.6671.0825 4.9473.061 1.2765.264 2.1482.5635 2.9107.308.7889.72 1.4573 1.388 2.1228.6679.6655 1.3365 1.0743 2.1285 1.38.7632.295 1.6361.4961 2.9134.552 1.2773.056 1.6884.069 4.9462.0627 3.2578-.0062 3.668-.0207 4.9478-.0814 1.28-.0607 2.147-.2652 2.9098-.5633.7889-.3086 1.4578-.72 2.1228-1.3881.665-.6682 1.0745-1.3378 1.3795-2.1284.2957-.7632.4966-1.636.552-2.9124.056-1.2809.0692-1.6898.063-4.948-.0063-3.2583-.021-3.6668-.0817-4.9465-.0607-1.2797-.264-2.1487-.5633-2.9117-.3084-.7889-.72-1.4568-1.3876-2.1228C21.2982 1.33 20.628.9208 19.8378.6165 19.074.321 18.2017.1197 16.9244.0645 15.6471.0093 15.236-.005 11.977.0014 8.718.0076 8.31.0215 7.0301.0839m.1402 21.6932c-1.17-.0509-1.8053-.2453-2.2287-.408-.5606-.216-.96-.4771-1.3819-.895-.422-.4178-.6811-.8186-.9-1.378-.1644-.4234-.3624-1.058-.4171-2.228-.0595-1.2645-.072-1.6442-.079-4.848-.007-3.2037.0053-3.583.0607-4.848.05-1.169.2456-1.805.408-2.2282.216-.5613.4762-.96.895-1.3816.4188-.4217.8184-.6814 1.3783-.9003.423-.1651 1.0575-.3614 2.227-.4171 1.2655-.06 1.6447-.072 4.848-.079 3.2033-.007 3.5835.005 4.8495.0608 1.169.0508 1.8053.2445 2.228.408.5608.216.96.4754 1.3816.895.4217.4194.6816.8176.9005 1.3787.1653.4217.3617 1.056.4169 2.2263.0602 1.2655.0739 1.645.0796 4.848.0058 3.203-.0055 3.5834-.061 4.848-.051 1.17-.245 1.8055-.408 2.2294-.216.5604-.4763.96-.8954 1.3814-.419.4215-.8181.6811-1.3783.9-.4224.1649-1.0577.3617-2.2262.4174-1.2656.0595-1.6448.072-4.8493.079-3.2045.007-3.5825-.006-4.848-.0608M16.953 5.5864A1.44 1.44 0 1 0 18.39 4.144a1.44 1.44 0 0 0-1.437 1.4424M5.8385 12.012c.0067 3.4032 2.7706 6.1557 6.173 6.1493 3.4026-.0065 6.157-2.7701 6.1506-6.1733-.0065-3.4032-2.771-6.1565-6.174-6.1498-3.403.0067-6.156 2.771-6.1496 6.1738M8 12.0077a4 4 0 1 1 4.008 3.9921A3.9996 3.9996 0 0 1 8 12.0077',
		'researchgate'  => 'M19.586 0c-.818 0-1.508.19-2.073.565-.563.377-.97.936-1.213 1.68a3.193 3.193 0 0 0-.112.437 8.365 8.365 0 0 0-.078.53 9 9 0 0 0-.05.727c-.01.282-.013.621-.013 1.016a31.121 31.123 0 0 0 .014 1.017 9 9 0 0 0 .05.727 7.946 7.946 0 0 0 .077.53h-.005a3.334 3.334 0 0 0 .113.438c.245.743.65 1.303 1.214 1.68.565.376 1.256.564 2.075.564.8 0 1.536-.213 2.105-.603.57-.39.94-.916 1.175-1.65.076-.235.135-.558.177-.93a10.9 10.9 0 0 0 .043-1.207v-.82c0-.095-.047-.142-.14-.142h-3.064c-.094 0-.14.047-.14.141v.956c0 .094.046.14.14.14h1.666c.056 0 .084.03.084.086 0 .36 0 .62-.036.865-.038.244-.1.447-.147.606-.108.385-.348.664-.638.876-.29.212-.738.35-1.227.35-.545 0-.901-.15-1.21-.353-.306-.203-.517-.454-.67-.915a3.136 3.136 0 0 1-.147-.762 17.366 17.367 0 0 1-.034-.656c-.01-.26-.014-.572-.014-.939a26.401 26.403 0 0 1 .014-.938 15.821 15.822 0 0 1 .035-.656 3.19 3.19 0 0 1 .148-.76 1.89 1.89 0 0 1 .742-1.01c.344-.244.593-.352 1.137-.352.508 0 .815.096 1.144.303.33.207.528.492.764.925.047.094.111.118.198.07l1.044-.43c.075-.048.09-.115.042-.199a3.549 3.549 0 0 0-.466-.742 3 3 0 0 0-.679-.607 3.313 3.313 0 0 0-.903-.41A4.068 4.068 0 0 0 19.586 0zM8.217 5.836c-1.69 0-3.036.086-4.297.086-1.146 0-2.291 0-3.007-.029v.831l1.088.2c.744.144 1.174.488 1.174 2.264v11.288c0 1.777-.43 2.12-1.174 2.263l-1.088.2v.832c.773-.029 2.12-.086 3.465-.086 1.29 0 2.951.057 3.667.086v-.831l-1.49-.2c-.773-.115-1.174-.487-1.174-2.264v-4.784c.688.057 1.29.057 2.206.057 1.748 3.123 3.41 5.472 4.355 6.56.86 1.032 2.177 1.691 3.839 1.691.487 0 1.003-.086 1.318-.23v-.744c-1.031 0-2.063-.716-2.808-1.518-1.26-1.376-2.95-3.582-4.355-6.074 2.32-.545 4.04-2.722 4.04-4.9 0-3.208-2.492-4.698-5.758-4.698zm-.515 1.29c2.406 0 3.839 1.26 3.839 3.552 0 2.263-1.547 3.782-4.097 3.782-.974 0-1.404-.03-2.063-.086v-7.19c.66-.059 1.547-.059 2.32-.059z',
		'telegram'      => 'M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z',
		'googlescholar' => 'M5.242 13.769L0 9.5 12 0l12 9.5-5.242 4.269C17.548 11.249 14.978 9.5 12 9.5c-2.977 0-5.548 1.748-6.758 4.269zM12 10a7 7 0 1 0 0 14 7 7 0 0 0 0-14z',
		'scopus'        => 'M24 19.059l-.14-1.777c-1.426.772-2.945 1.076-4.465 1.076-3.319 0-5.96-2.782-5.96-6.475 0-3.903 2.595-6.31 5.633-6.31 1.917 0 3.39.303 4.792 1.075L24 4.895c-1.286-.608-2.337-.889-4.698-.889-4.534 0-7.97 3.53-7.97 8.017 0 5.12 4.09 7.924 7.9 7.924 1.916 0 3.506-.257 4.768-.888zm-14.954-3.46c0-2.22-1.964-3.225-3.857-4.347C3.716 10.364 2.15 9.756 2.15 8.12c0-1.215.889-2.548 2.642-2.548 1.519 0 2.57.234 3.903 1.029l.117-1.847c-1.239-.514-2.127-.748-4.137-.748C1.8 4.006.047 5.876.047 8.26c0 2.384 2.103 3.413 4.02 4.581 1.426.865 2.922 1.45 2.922 2.992 0 1.496-1.333 2.571-2.922 2.571-1.566 0-2.594-.35-3.786-1.075L0 19.176c1.215.56 2.454.818 4.16.818 2.385 0 4.885-1.473 4.885-4.395z',
		'orcid'         => 'M12 0C5.372 0 0 5.372 0 12s5.372 12 12 12 12-5.372 12-12S18.628 0 12 0zM7.369 4.378c.525 0 .947.431.947.947s-.422.947-.947.947a.95.95 0 0 1-.947-.947c0-.525.422-.947.947-.947zm-.722 3.038h1.444v10.041H6.647V7.416zm3.562 0h3.9c3.712 0 5.344 2.653 5.344 5.025 0 2.578-2.016 5.025-5.325 5.025h-3.919V7.416zm1.444 1.303v7.444h2.297c3.272 0 4.022-2.484 4.022-3.722 0-2.016-1.284-3.722-4.097-3.722h-2.222z',
	);
	$names = array(
		'whatsapp'      => 'WhatsApp',
		'facebook'      => 'Facebook',
		'linkedin'      => 'LinkedIn',
		'youtube'       => 'YouTube',
		'x'             => 'X',
		'instagram'     => 'Instagram',
		'researchgate'  => 'ResearchGate',
		'telegram'      => 'Telegram',
		'googlescholar' => 'Google Scholar',
		'scopus'        => 'Scopus',
		'orcid'         => 'ORCID',
	);
	$o     = array();
	foreach ( $names as $k => $n ) {
		$o[ $k ] = array( $n, $icons[ $k ] );
	}
	return $o + array( 'other' => array( __( 'Other link', 'researchcraft' ), '' ) );
}

/**
 * Brand colours of the contact buttons.
 *
 * @return array
 */
function rc_network_colours() {
	return array(
		'whatsapp' => '#0b7a3e',
		'facebook' => '#0866ff',
		'linkedin' => '#0a66c2',
		'youtube'  => '#c4302b',
		'scopus'   => '#c8560c',
		'x'        => '#000000',
		'telegram' => '#1b7fb5',
	);
}

/**
 * WhatsApp link of the saved number, with an optional message.
 *
 * @param string $text Message typed in advance.
 * @return string Empty when no number is saved.
 */
function rc_whatsapp( $text = '' ) {
	$n = preg_replace( '/\D/', '', (string) rc_set( 'whatsapp' ) );
	if ( ! $n ) {
		return '';
	}
	return 'https://wa.me/' . $n . ( '' !== $text ? '?text=' . rawurlencode( $text ) : '' );
}

/**
 * The saved email address, if it is valid.
 *
 * @return string
 */
function rc_email() {
	return (string) is_email( rc_set( 'email' ) );
}

/**
 * Social links for a place on the page: contact or footer.
 *
 * @param string $where contact or footer.
 * @return array Each with name, url, icon, colour.
 */
function rc_social( $where ) {
	$nets = rc_networks();
	$col  = rc_network_colours();
	$o    = array();
	foreach ( (array) rc_set( 'social' ) as $s ) {
		$net = isset( $s['net'], $nets[ $s['net'] ] ) ? $s['net'] : 'other';
		$url = isset( $s['url'] ) ? $s['url'] : '';
		if ( 'whatsapp' === $net && '' === $url ) {
			$url = rc_whatsapp();
		}
		$w = isset( $s['where'] ) ? $s['where'] : 'both';
		if ( '' === $url || ( 'both' !== $w && $where !== $w ) ) {
			continue;
		}
		$o[] = array(
			'name'   => ! empty( $s['label'] ) ? $s['label'] : $nets[ $net ][0],
			'url'    => $url,
			'icon'   => $nets[ $net ][1],
			'colour' => isset( $col[ $net ] ) ? $col[ $net ] : '#171a45',
		);
	}
	return $o;
}

/**
 * Offices with something to show.
 *
 * @return array
 */
function rc_offices() {
	return array_values(
		array_filter(
			(array) rc_set( 'offices' ),
			function ( $o ) {
				return is_array( $o ) && ( ! empty( $o['name'] ) || ! empty( $o['address'] ) || ! empty( $o['phone'] ) );
			}
		)
	);
}

/**
 * Whether the My account demo is shown.
 *
 * @return bool
 */
function rc_account_on() {
	return 'demo' === rc_set( 'account' );
}

/**
 * Languages offered to visitors, English first.
 *
 * @return string[]
 */
function rc_langs() {
	return array_merge( array( 'en' ), array_values( array_intersect( array( 'de', 'hu', 'bn', 'fr', 'ar', 'zh', 'es' ), (array) rc_set( 'langs' ) ) ) );
}

/**
 * Language shown on a first visit.
 *
 * @return string
 */
function rc_lang0() {
	$l = (string) rc_set( 'lang0' );
	return in_array( $l, rc_langs(), true ) ? $l : 'en';
}

/**
 * Copies the contact details of version 2.0.0 (Customizer) into the settings, once.
 */
function rc_migrate_settings() {
	if ( false !== get_option( 'rc_settings', false ) ) {
		return;
	}
	$m   = get_theme_mods();
	$s   = array();
	$map = array(
		'rc_contact'  => 'contact_heading',
		'rc_email'    => 'email',
		'rc_whatsapp' => 'whatsapp',
	);
	foreach ( $map as $old => $new ) {
		if ( isset( $m[ $old ] ) ) {
			$s[ $new ] = $m[ $old ];
		}
	}
	if ( isset( $m['rc_dhaka'] ) || isset( $m['rc_budapest'] ) ) {
		$d               = rc_setting_defaults()['offices'];
		$d[0]['address'] = isset( $m['rc_dhaka'] ) ? $m['rc_dhaka'] : $d[0]['address'];
		if ( isset( $m['rc_budapest'] ) ) {
			$d[1]['address'] = $m['rc_budapest'];
			$d[1]['phone']   = '';
		}
		$s['offices'] = $d;
	}
	if ( isset( $m['rc_facebook'] ) || isset( $m['rc_linkedin'] ) || isset( $m['rc_youtube'] ) ) {
		$soc = rc_setting_defaults()['social'];
		foreach ( $soc as $i => $x ) {
			if ( isset( $m[ 'rc_' . $x['net'] ] ) ) {
				$soc[ $i ]['url'] = $m[ 'rc_' . $x['net'] ];
			}
		}
		$s['social'] = $soc;
	}
	// Sites that already used the demo keep it until it is switched off.
	if ( get_option( 'rc_setup_v2' ) ) {
		$s['account'] = 'demo';
	}
	add_option( 'rc_settings', $s );
}
add_action( 'after_setup_theme', 'rc_migrate_settings', 5 );
