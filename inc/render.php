<?php
/**
 * Pieces of markup used by the templates and shortcodes. Every function returns escaped HTML.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

/**
 * Address of a picture that came with the theme.
 *
 * @param string $f File name inside assets/img.
 * @return string
 */
function rc_img( $f ) {
	return get_template_directory_uri() . '/assets/img/' . ltrim( (string) $f, '/' );
}
// The plugin shows these pictures in its forms.
add_filter(
	'rcc_file_url',
	function ( $url, $file ) {
		return $file ? rc_img( $file ) : $url;
	},
	10,
	2
);

/**
 * Address of a picture: one chosen in the dashboard, none when it was removed, or the file that came with the theme.
 *
 * @param string $media Attachment ID, or 'none'.
 * @param string $file  File that came with the theme.
 * @param string $size  Image size.
 * @return string
 */
function rc_pic( $media, $file, $size = 'medium' ) {
	if ( 'none' === $media ) {
		return '';
	}
	$u = $media ? wp_get_attachment_image_url( (int) $media, $size ) : '';
	if ( $u ) {
		return $u;
	}
	return $file ? rc_img( $file ) : '';
}

/**
 * Picture of a partner or person: the featured image, or the file that came with the theme unless it was hidden.
 *
 * @param WP_Post $p    Post.
 * @param string  $size Image size.
 * @return string
 */
function rc_post_pic( $p, $size ) {
	$file = '1' === rc_get( $p->ID, 'file_off' ) ? '' : rc_get( $p->ID, 'file' );
	return rc_pic( (string) get_post_thumbnail_id( $p ), $file, $size );
}

/**
 * Body text written in the editor, with its shortcodes. A text that contains itself is shown once.
 *
 * @param WP_Post $post Post.
 * @return string
 */
function rc_body( $post ) {
	static $open = array();
	if ( isset( $open[ $post->ID ] ) || count( $open ) > 3 ) {
		return '';
	}
	$open[ $post->ID ] = true;
	$html              = do_shortcode( shortcode_unautop( do_blocks( $post->post_content ) ) );
	unset( $open[ $post->ID ] );
	return $html;
}

/* ---- Papers ---- */

/**
 * Journal of a paper.
 *
 * @param int|WP_Post $paper Paper.
 * @return WP_Term|null
 */
function rc_journal( $paper ) {
	$t = get_the_terms( $paper, 'rc_journal' );
	return $t && ! is_wp_error( $t ) ? $t[0] : null;
}

/**
 * Publisher of a journal.
 *
 * @param WP_Term|null $journal Journal.
 * @return WP_Term|null
 */
function rc_publisher( $journal ) {
	$id = $journal ? (int) get_term_meta( $journal->term_id, 'rc_publisher', true ) : 0;
	$t  = $id ? get_term( $id, 'rc_publisher' ) : null;
	return $t && ! is_wp_error( $t ) ? $t : null;
}

/**
 * Logo of a journal or publisher.
 *
 * @param WP_Term|null $term Term.
 * @return string
 */
function rc_logo( $term ) {
	return $term ? rc_pic( (string) get_term_meta( $term->term_id, 'rc_logo', true ), (string) get_term_meta( $term->term_id, 'rc_file', true ) ) : '';
}

/**
 * A colour saved on a term.
 *
 * @param WP_Term $term    Term.
 * @param string  $key     Meta key.
 * @param string  $fallback Colour when none is saved.
 * @return string
 */
function rc_colour( $term, $key, $fallback ) {
	$c = sanitize_hex_color( get_term_meta( $term->term_id, $key, true ) );
	return $c ? $c : $fallback;
}

/**
 * Link of a paper.
 *
 * @param int $id Paper ID.
 * @return string
 */
function rc_paper_url( $id ) {
	$d = rc_get( $id, 'doi' );
	if ( ! $d ) {
		return '';
	}
	return 0 === strpos( $d, 'http' ) ? $d : 'https://doi.org/' . $d;
}

/**
 * Names of the rankings.
 *
 * @return array
 */
function rc_rank_names() {
	return array(
		'scopus' => rc_l( 'scopus' ),
		'ajg'    => rc_l( 'ajg' ),
		'abdc'   => rc_l( 'abdc' ),
		'wos'    => rc_l( 'wos' ),
	);
}

/**
 * Ranking tags of a journal.
 *
 * @param WP_Term|null $journal Journal.
 * @param string[]     $best    Rankings to highlight.
 * @return string
 */
function rc_rank( $journal, $best = array() ) {
	if ( ! $journal ) {
		return '';
	}
	$o = '';
	$i = 0;
	foreach ( rc_rank_names() as $k => $n ) {
		$v = (string) get_term_meta( $journal->term_id, 'rc_' . $k, true );
		if ( '' !== $v ) {
			$o .= '<li class="k' . $i . ( in_array( $k, $best, true ) ? ' bst' : '' ) . '">' . esc_html( $n ) . ( 'indexed' === $v ? '' : ' <b data-nt>' . esc_html( $v ) . '</b>' ) . '</li>';
		}
		++$i;
	}
	$v = (string) get_term_meta( $journal->term_id, 'rc_impact', true );
	if ( '' !== $v ) {
		$o .= '<li class="k4"><abbr title="' . esc_attr( rc_l( 'iftitle' ) ) . '">' . esc_html( rc_l( 'if' ) ) . '</abbr> <b data-nt>' . esc_html( $v ) . '</b></li>';
	}
	return $o ? '<ul class="rk" aria-label="' . esc_attr( rc_l( 'ranks' ) ) . '">' . $o . '</ul>' : '';
}

/**
 * Publisher name on its colour.
 *
 * @param WP_Term|null $p Publisher.
 * @return string
 */
function rc_publisher_tag( $p ) {
	if ( ! $p ) {
		return '';
	}
	return '<span class="pb" style="background:' . esc_attr( rc_colour( $p, 'rc_colour', '#171a45' ) ) . ';color:' . esc_attr( rc_colour( $p, 'rc_text', '#ffffff' ) ) . '"><span class="vh">' . esc_html( rc_l( 'pubby' ) ) . ' </span>' . esc_html( rc_text( $p->name ) ) . '</span>';
}

/**
 * Publisher logo, or its name.
 *
 * @param WP_Term|null $p Publisher.
 * @return string
 */
function rc_publisher_mark( $p ) {
	$u = rc_logo( $p );
	return $u ? '<span class="pm"><img src="' . esc_url( $u ) . '" alt="' . esc_attr( rc_l( 'pubby' ) . ' ' . rc_text( $p->name ) ) . '" loading="lazy"></span>' : rc_publisher_tag( $p );
}

/**
 * The icon of a development goal, as the United Nations publishes it, on the colour of the goal.
 *
 * @param int $n Number of the goal.
 * @return string
 */
function rc_sdg_icon( $n ) {
	$g = function_exists( 'rcc_sdgs' ) ? rcc_sdgs() : array();
	return isset( $g[ $n ] ) ? '<b class="sgi" data-nt style="background:' . esc_attr( $g[ $n ][1] ) . '"><img src="' . esc_url( rc_img( 'sdg/' . (int) $n . '.svg' ) ) . '" alt="" width="84" height="84" loading="lazy"><span class="vh">SDG ' . (int) $n . '</span></b>' : '';
}

/**
 * The link to the page of the organization in Scopus, with its number. Both come from the address in the settings.
 *
 * @return string
 */
function rc_scopus_id() {
	$url = rc_set( 'sc_url' );
	if ( ! $url || ! preg_match( '~/organization/(\d+)~', $url, $m ) ) {
		return '';
	}
	return '<a class="sid" href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . esc_attr( rc_networks()['scopus'][1] ) . '"/></svg><span>' . esc_html( rc_l( 'sc_id' ) ) . '</span> <b data-nt>' . esc_html( $m[1] ) . '</b></a>';
}
add_shortcode( 'rc_scopus_id', 'rc_scopus_id' );

/**
 * What Scopus lists under the name of the organization: subject areas and development goals. The figures are typed in the settings.
 *
 * @return string
 */
function rc_scopus() {
	$list = function ( $key ) {
		$o = array();
		foreach ( rc_lines( rc_set( $key ) ) as $x ) {
			$x = array_map( 'trim', explode( '|', $x ) );
			if ( isset( $x[1] ) && (int) $x[1] > 0 ) {
				$o[ $x[0] ] = (int) $x[1];
			}
		}
		return $o;
	};
	$s    = $list( 'sc_subjects' );
	$g    = function_exists( 'rcc_sdgs' ) ? array_intersect_key( $list( 'sc_goals' ), rcc_sdgs() ) : array();
	if ( ! $s && ! $g ) {
		return '';
	}
	$url = esc_url( rc_set( 'sc_url' ) );
	$key  = trim( (string) rc_set( 'sc_key' ) );
	$live = $key && preg_match( '~/organization/(\d+)~', $url, $m ) ? ' data-key="' . esc_attr( $key ) . '" data-org="' . esc_attr( $m[1] ) . '"' : ''; // Scopus wants the call to come from the browser of the visitor, so its key for websites is public.
	$o   = '<section class="scp" id="scopus"' . $live . '><header><div><h3>' . esc_html( rc_l( 'sc_title' ) ) . '</h3><p>' . esc_html( rc_l( 'sc_text' ) ) . '</p>' . rc_scopus_id() . '</div>' . ( (int) rc_set( 'sc_docs' ) ? '<p class="scn"><b data-nt>' . (int) rc_set( 'sc_docs' ) . '</b> <span>' . esc_html( rc_l( 'sc_docs' ) ) . '</span></p>' : '' ) . '</header>';
	if ( $s ) {
		$sum = array_sum( $s );
		$max = max( $s );
		$o  .= '<div class="scs"><h4>' . esc_html( rc_l( 'sc_sub' ) ) . '</h4><ul>';
		foreach ( $s as $n => $x ) {
			$o .= '<li><span>' . esc_html( $n ) . '</span><b data-nt>' . (int) $x . ' <small>' . esc_html( number_format( 100 * $x / $sum, 1 ) ) . '%</small></b><i style="width:' . esc_attr( round( 100 * $x / $max, 1 ) ) . '%"></i></li>';
		}
		$o .= '</ul></div>';
	}
	if ( $g ) {
		$o .= '<div class="scg"><h4>' . esc_html( rc_l( 'p_sdgs' ) ) . '</h4><ul>';
		foreach ( $g as $n => $x ) {
			$o .= '<li><a href="' . $url . '#tab=sdgs" target="_blank" rel="noopener noreferrer">' . rc_sdg_icon( $n ) . '<span><span>' . esc_html( rcc_sdgs()[ $n ][0] ) . '</span><em><b data-nt>' . (int) $x . '</b> <span>' . esc_html( rc_l( 1 === $x ? 'sc_doc' : 'sc_docs' ) ) . '</span></em></span></a></li>';
		}
		$o .= '</ul></div>';
	}
	$o .= $live ? '<div class="scw" hidden><h4>' . esc_html( rc_l( 'sc_new' ) ) . '</h4><ul></ul></div>' : '';
	return $o . '<p class="note">' . esc_html( rc_l( 'sc_note' ) ) . ' ' . ( $url ? '<a href="' . $url . '" target="_blank" rel="noopener noreferrer">' . esc_html( rc_l( 'sc_link' ) ) . '</a>' : '' ) . ( rc_set( 'sc_date' ) ? ' (<span class="scd">' . esc_html( rc_set( 'sc_date' ) ) . '</span>)' : '' ) . '</p></section>';
}
add_shortcode( 'rc_scopus', 'rc_scopus' );

/**
 * Development goals of a paper, as coloured tags.
 *
 * @param int $id Paper.
 * @return string
 */
function rc_sdg_tags( $id ) {
	if ( ! function_exists( 'rcc_sdgs' ) ) {
		return '';
	}
	$g = rcc_sdgs();
	$o = '';
	foreach ( rcc_paper_sdgs( $id ) as $n ) {
		$o .= '<li>' . rc_sdg_icon( $n ) . '<span>' . esc_html( $g[ $n ][0] ) . '</span></li>';
	}
	return $o ? '<ul class="sdg" aria-label="' . esc_attr( rc_l( 'p_sdgs' ) ) . '">' . $o . '</ul>' : '';
}

/**
 * The authors of a paper, in the order of the paper. Stored one per line.
 *
 * @param int $id Paper.
 * @return array
 */
function rc_paper_authors( $id ) {
	return array_values( array_unique( array_filter( array_map( 'trim', explode( "\n", str_replace( '|', ' ', rc_get( $id, 'authors' ) ) ) ), 'strlen' ) ) );
}

/**
 * The universities and other institutions of a paper: name => country code. Stored one per line as "Name | hu".
 *
 * @param int $id Paper.
 * @return array
 */
function rc_paper_unis( $id ) {
	$o = array();
	foreach ( explode( "\n", rc_get( $id, 'unis' ) ) as $l ) {
		$x = array_map( 'trim', explode( '|', $l ) );
		if ( '' !== $x[0] ) {
			$c          = strtolower( isset( $x[1] ) ? $x[1] : '' );
			$o[ $x[0] ] = function_exists( 'rcc_country' ) && '' !== rcc_country( $c ) ? $c : '';
		}
	}
	return $o;
}

/**
 * Logos that come with the theme for universities in the papers that are not in the collaboration network. Files in assets/img.
 *
 * @return array
 */
function rc_uni_logos() {
	return array(
		'Bangladesh Academy for Research and Development'         => 'logo-full.png',
		'Alex Ekwueme Federal University, Ndufu-Alike'             => 'network/funai.jpg',
		'Amity University Dubai'                                   => 'network/amity.jpg',
		'Annamalai University'                                     => 'network/annamalai.jpg',
		'BI Norwegian Business School'                             => 'network/bi.jpg',
		'BRAC University'                                          => 'network/brac.jpg',
		'Birmingham City University'                               => 'network/bcu.jpg',
		'Comilla University'                                       => 'network/comilla.jpg',
		'Dalian University of Technology'                          => 'network/dut.jpg',
		'Deggendorf Institute of Technology'                       => 'network/deggendorf.jpg',
		'Eastern University'                                       => 'network/eastern.jpg',
		'Evangel University'                                       => 'network/evangel.jpg',
		'Hajee Mohammad Danesh Science and Technology University'  => 'partners/hstu.png',
		'Institute of Technology and Business in České Budějovice' => 'network/vste.jpg',
		'Jatiya Kabi Kazi Nazrul Islam University'                 => 'network/jkkniu.jpg',
		'Jiujiang University'                                      => 'network/jiujiang.jpg',
		'Kampala International University'                         => 'network/kampala.jpg',
		'Manado State University'                                  => 'network/manado.jpg',
		'Michael Okpara University of Agriculture'                 => 'network/mouau.jpg',
		'Multimedia University'                                    => 'network/mmu.jpg',
		'New Delhi Institute of Management'                        => 'network/ndim.jpg',
		'Prime University'                                         => 'network/prime.jpg',
		'Prince Mohammad bin Fahd University'                      => 'network/pmu.jpg',
		'Sher-e-Bangla Medical College'                            => 'network/sbmc.jpg',
		'Shinawatra University'                                    => 'network/shinawatra.jpg',
		'The Islamia University of Bahawalpur'                     => 'network/iub.jpg',
		'The University of Auckland'                               => 'network/auckland.jpg',
		'Thompson Rivers University'                               => 'network/tru.jpg',
		'Ton Duc Thang University'                                 => 'partners/tdtu.png',
		'United International University'                          => 'network/uiu.jpg',
		'University of Agder'                                      => 'network/agder.jpg',
		'University of Global Village (UGV)'                       => 'network/ugv.jpg',
		'University of New Haven'                                  => 'network/new-haven.jpg',
		'University of Rajshahi'                                   => 'network/rajshahi.jpg',
		'University of Science and Technology of China'            => 'network/ustc.jpg',
		'University of South Asia'                                 => 'network/south-asia.jpg',
		'University of Technology Sydney'                          => 'network/uts.jpg',
		'University of the Punjab'                                 => 'network/punjab.jpg',
		'Wekerle Business School'                                  => 'network/wekerle.jpg',
		'Westminster International University in Tashkent'         => 'network/wiut.jpg',
		'World University of Bangladesh'                           => 'network/wub.jpg',
		'Xi\'an Jiaotong University'                               => 'network/xjtu.jpg',
	);
}

/**
 * The tiles for arranging the papers by university, author or country. A tile shows a logo, face or flag, the name and the number of papers.
 *
 * @param string $v Kind: u, a or c.
 * @param array  $n Number of papers for each key.
 * @param array  $c For universities: country code for each name.
 * @return string
 */
function rc_paper_tiles( $v, $n, $c = array() ) {
	$pic = array();
	if ( 'c' !== $v ) {
		foreach ( rc_items( 'u' === $v ? 'rc_network' : 'rc_person' ) as $p ) {
			$pic[ rc_text( $p->post_title ) ] = rc_post_pic( $p, 'medium' );
		}
	}
	foreach ( 'u' === $v ? rc_uni_logos() : array() as $k => $file ) {
		$pic += array( $k => rc_pic( '', $file, 'medium' ) );
	}
	$name = array();
	foreach ( $n as $k => $x ) {
		$name[ $k ] = 'c' === $v ? rcc_country( $k ) : (string) $k;
	}
	uksort(
		$n,
		function ( $a, $b ) use ( $n, $name ) {
			return $n[ $b ] - $n[ $a ] ? $n[ $b ] - $n[ $a ] : strcasecmp( remove_accents( $name[ $a ] ), remove_accents( $name[ $b ] ) );
		}
	);
	$o = '';
	foreach ( $n as $k => $x ) {
		$u  = isset( $pic[ $k ] ) ? $pic[ $k ] : '';
		$i  = 'c' === $v ? rc_flag( $k ) : ( $u ? '<img src="' . esc_url( $u ) . '" alt="" loading="lazy">' : '<span data-nt>' . esc_html( 'a' === $v ? preg_replace( '/^(\X).*(\X)$/us', '$1$2', implode( '', array_map( function ( $w ) { return mb_substr( $w, 0, 1 ); }, preg_split( '/\s+/u', trim( preg_replace( '/^Md\.? /', '', $k ) ) ) ) ) ) : rc_initials( $k ) ) . '</span>' ); // phpcs:ignore Generic.Functions.OpeningFunctionBraceKernighanRitchie
		$cc = isset( $c[ $k ] ) ? $c[ $k ] : '';
		$o .= '<button type="button" data-k="' . esc_attr( $k ) . '" data-n="' . esc_attr( $name[ $k ] ) . '" aria-pressed="false"><span class="pdi" aria-hidden="true">' . $i . '</span><span class="pdt"><b' . ( 'c' === $v ? '' : ' data-nt' ) . '>' . esc_html( $name[ $k ] ) . '</b>' . ( $cc ? '<span class="pdc">' . rc_flag( $cc ) . '<span>' . esc_html( rcc_country( $cc ) ) . '</span></span>' : '' ) . '<span class="pdn"><i data-nt>' . (int) $x . '</i> <span class="one">' . esc_html( rc_l( 'p_one' ) ) . '</span><span class="few">' . esc_html( rc_l( 'p_few' ) ) . '</span></span></span></button>';
	}
	$l = array(
		'u' => array( 'p_uni', 'p_allu' ),
		'a' => array( 'p_auth', 'p_alla' ),
		'c' => array( 'p_ctry', 'p_allc' ),
	)[ $v ];
	return '<div class="chips pdir pd-' . $v . '" id="chip' . $v . '" role="group" aria-label="' . esc_attr( rc_l( $l[0] ) ) . '" hidden><p class="pdh">' . esc_html( rc_l( 'p_dirt' ) ) . '</p><button type="button" class="pdb" data-k="" hidden>' . esc_html( rc_l( $l[1] ) ) . '</button><div class="pdg">' . $o . '</div><p class="go"><button type="button" class="btn pdm">' . esc_html( rc_l( 'p_all' ) ) . ' <span data-nt>(' . count( $n ) . ')</span></button></p>' . ( 'a' === $v ? '' : '<p class="note">' . esc_html( rc_l( 'p_dirn' ) ) . '</p>' ) . '</div>';
}

/**
 * One paper in a list.
 *
 * @param WP_Post $post Paper.
 * @return string
 */
function rc_paper( $post ) {
	$id    = $post->ID;
	$j     = rc_journal( $id );
	$p     = rc_publisher( $j );
	$logo  = rc_logo( $j );
	$jn    = $j ? rc_text( $j->name ) : '';
	$full  = $logo && get_term_meta( $j->term_id, 'rc_full', true );
	$terms = get_the_terms( $id, 'rc_subject' );
	$sub   = $terms && ! is_wp_error( $terms ) ? wp_list_pluck( $terms, 'term_id' ) : array();
	$un    = rc_paper_unis( $id );
	$o     = '<article class="it" data-a="' . esc_attr( implode( '|', rc_paper_authors( $id ) ) ) . '" data-u="' . esc_attr( implode( '|', array_keys( $un ) ) ) . '" data-c="' . esc_attr( implode( '|', array_unique( array_filter( $un ) ) ) ) . '" data-g="' . esc_attr( function_exists( 'rcc_sdgs' ) ? implode( ' ', rcc_paper_sdgs( $id ) ) : '' ) . '" data-main="' . esc_attr( (int) rc_get( $id, 'main' ) ) . '" data-s="' . esc_attr( implode( ' ', $sub ) ) . '" data-d="' . esc_attr( rc_get( $id, 'date' ) ) . '" data-p="' . esc_attr( $p ? rc_text( $p->name ) : '' ) . '" data-b="' . ( $p ? (int) $p->term_id : 0 ) . '"><div class="ls">';
	if ( $j ) {
		$cls = $full ? ' full' : ( $logo ? '' : ' nm' );
		$o  .= '<span class="jl' . $cls . '" aria-hidden="true"' . ( $full ? ' style="background:' . esc_attr( rc_colour( $j, 'rc_colour', '#ffffff' ) ) . '"' : '' ) . '>' . ( $logo ? '<img src="' . esc_url( $logo ) . '" alt="" loading="lazy">' : esc_html( preg_replace( '/: T.*/', '', $jn ) ) ) . '</span>';
	}
	$u  = rc_paper_url( $id );
	$t  = esc_html( rc_text( $post->post_title ) );
	$o .= rc_publisher_mark( $p ) . '</div><div>' . ( $u ? '<a href="' . esc_url( $u ) . '" target="_blank" rel="noopener noreferrer">' . $t . '</a>' : '<b>' . $t . '</b>' ) . '<span class="jn">' . esc_html( $jn ) . '</span>' . rc_rank( $j ) . rc_sdg_tags( $id ) . '</div></article>';
	return $o;
}

/* ---- Carousel ---- */

/**
 * Cover designs: background, text, name in the dashboard. The drawings are in assets/art.
 *
 * @return array
 */
function rc_cover_designs() {
	return array(
		1 => array( '#262b6b', '#fff', __( 'Indigo, circles', 'researchcraft' ) ),
		2 => array( '#cfe8e3', '#171a45', __( 'Pale teal, circular arrows', 'researchcraft' ) ),
		3 => array( '#d5daf5', '#171a45', __( 'Pale indigo, truck and network', 'researchcraft' ) ),
		4 => array( '#171a45', '#fff', __( 'Dark, rising bars', 'researchcraft' ) ),
		5 => array( '#fbe9c6', '#171a45', __( 'Pale gold, stacked stones', 'researchcraft' ) ),
		6 => array( '#0f6b63', '#fff', __( 'Teal, wind turbines', 'researchcraft' ) ),
		7 => array( '#d3e3f6', '#171a45', __( 'Pale blue, sun and waves', 'researchcraft' ) ),
		8 => array( '#3b2a5c', '#fff', __( 'Violet, hexagons', 'researchcraft' ) ),
		9 => array( '#f6dcd3', '#171a45', __( 'Pale rose, people', 'researchcraft' ) ),
		10 => array( '#e3ecd2', '#171a45', __( 'Pale green, open book', 'researchcraft' ) ),
	);
}
add_filter(
	'rcc_cover_designs',
	function () {
		return wp_list_pluck( rc_cover_designs(), 2 );
	}
);

/**
 * The drawing for a cover, chosen from the development goals of the paper. The design used least so far comes first, and never the same twice in a row.
 *
 * @param int   $id   Paper ID.
 * @param int[] $used How often each design was used.
 * @param int   $last The design of the cover before.
 * @return int
 */
function rc_cover_art( $id, $used, $last ) {
	$map = array( 2 => array( 9 ), 3 => array( 9 ), 4 => array( 10 ), 5 => array( 9 ), 7 => array( 6 ), 8 => array( 4, 5 ), 9 => array( 8, 3 ), 10 => array( 9 ), 12 => array( 2, 3 ), 13 => array( 7 ), 16 => array( 9 ) ); // phpcs:ignore WordPress.Arrays
	$c   = array();
	foreach ( function_exists( 'rcc_paper_sdgs' ) ? rcc_paper_sdgs( $id ) : array() as $g ) {
		$c = array_merge( $c, isset( $map[ $g ] ) ? $map[ $g ] : array() );
	}
	$c   = array_diff( array_unique( $c ), array( $last ) );
	$c   = $c ? array_values( $c ) : array_values( array_diff( array( 1, 8, 5, 4 ), array( $last ) ) );
	$min = $c[0];
	foreach ( $c as $x ) {
		$min = ( isset( $used[ $x ] ) ? $used[ $x ] : 0 ) < ( isset( $used[ $min ] ) ? $used[ $min ] : 0 ) ? $x : $min;
	}
	return $min;
}

/**
 * The strongest rankings of a journal, for the large badges beside the moving covers.
 * ABDC A or A* and ABS/AJG 3 or higher come first, and both are shown when a journal has both.
 * Then SSCI or SCIE, then Scopus Q1. A journal with none of these shows the best it has.
 *
 * @param WP_Term|null $journal Journal.
 * @return string[] One or two of scopus, ajg, abdc, wos.
 */
function rc_best_ranks( $journal ) {
	$v = array();
	foreach ( $journal ? array_keys( rc_rank_names() ) : array() as $k ) {
		$v[ $k ] = strtoupper( trim( (string) get_term_meta( $journal->term_id, 'rc_' . $k, true ) ) );
	}
	$o = array();
	if ( $v && in_array( $v['abdc'], array( 'A*', 'A' ), true ) ) {
		$o[] = 'abdc';
	}
	if ( $v && in_array( $v['ajg'], array( '4*', '4', '3' ), true ) ) {
		$o[] = 'ajg';
	}
	if ( $o || ! $v ) {
		return $o;
	}
	foreach ( array( 'wos|SSCI', 'wos|SCIE', 'wos|AHCI', 'scopus|Q1', 'abdc|B', 'ajg|2', 'scopus|Q2', 'wos|ESCI', 'abdc|C', 'ajg|1', 'scopus|Q3', 'scopus|Q4' ) as $x ) {
		list( $k, $w ) = explode( '|', $x );
		if ( $v[ $k ] === $w ) {
			return array( $k );
		}
	}
	return array();
}

/**
 * The large badges. The same rankings stand in the row under the title, so screen readers skip these.
 *
 * @param WP_Term|null $journal Journal.
 * @param string[]     $best    From rc_best_ranks().
 * @return string
 */
function rc_zoom( $journal, $best ) {
	$o = '';
	foreach ( $best as $k ) {
		$v  = strtoupper( trim( (string) get_term_meta( $journal->term_id, 'rc_' . $k, true ) ) );
		$o .= '<span class="zb' . ( strlen( $v ) > 2 ? ' lg' : '' ) . '" data-nt><i>' . esc_html( rc_rank_names()[ $k ] ) . '</i><b>' . esc_html( $v ) . '</b></span>';
	}
	return $o ? '<div class="zm" aria-hidden="true">' . $o . '</div>' : '';
}

/**
 * The original cover for a paper: its own picture, or the cover of its journal.
 *
 * @param WP_Post $p Paper.
 * @return string Empty when there is none.
 */
function rc_real_cover( $p ) {
	$u = (string) get_the_post_thumbnail_url( $p, 'large' );
	$j = $u ? null : rc_journal( $p->ID );
	return $j ? rc_pic( (string) get_term_meta( $j->term_id, 'rc_cover', true ), (string) get_term_meta( $j->term_id, 'rc_cover_file', true ), 'large' ) : $u;
}

/**
 * The moving carousel with every paper. Original covers and different journals come first, repeated journals at the end.
 *
 * @return string
 */
function rc_carousel() {
	$l = rc_papers();
	if ( ! $l ) {
		return '';
	}
	$f = array();
	foreach ( $l as $k => $p ) {
		if ( '1' === rc_get( $p->ID, 'featured' ) ) {
			$f[] = $p;
			unset( $l[ $k ] );
		}
	}
	usort(
		$f,
		function ( $a, $b ) {
			return (int) rc_get( $a->ID, 'pos' ) - (int) rc_get( $b->ID, 'pos' );
		}
	);
	$d    = rc_cover_designs();
	$st   = '';
	$cp   = '';
	$used = array();
	$a    = 0;
	$svg  = array();
	// One paper of each journal comes first: journals with an original cover, then the others.
	// The second and later papers of a journal stand at the end. There the journals take turns, so none follows itself while there are others.
	$real = array();
	$by   = array();
	foreach ( array_merge( $f, $l ) as $x ) {
		$real[ $x->ID ] = rc_real_cover( $x );
		$j              = rc_journal( $x->ID );
		$by[ $j ? $j->term_id : 'p' . $x->ID ][] = $x;
	}
	$one = array();
	$two = array();
	foreach ( $by as $k => $x ) {
		usort(
			$x,
			function ( $a, $b ) use ( $real ) {
				return (int) (bool) $real[ $b->ID ] - (int) (bool) $real[ $a->ID ];
			}
		);
		$p = array_shift( $x );
		if ( $real[ $p->ID ] ) {
			$one[ $k ] = $p;
		} else {
			$two[ $k ] = $p;
		}
		$by[ $k ] = $x;
	}
	$all  = $one + $two;
	$last = array_key_last( $all );
	$all  = array_values( $all );
	$by   = array_filter( $by );
	while ( $by ) {
		foreach ( array_keys( $by ) as $k ) {
			if ( $k === $last && count( $by ) > 1 ) {
				continue;
			}
			$all[] = array_shift( $by[ $k ] );
			$last  = $k;
			if ( ! $by[ $k ] ) {
				unset( $by[ $k ] );
			}
		}
	}
	foreach ( $all as $i => $post ) {
		$id    = $post->ID;
		$j     = rc_journal( $id );
		$p     = rc_publisher( $j );
		$jn    = $j ? rc_text( $j->name ) : '';
		$title = rc_text( $post->post_title );
		$own   = (int) rc_get( $id, 'art' );
		$a     = isset( $d[ $own ] ) ? $own : rc_cover_art( $id, $used, $a );
		$logo  = rc_logo( $j );
		$pl    = rc_logo( $p );
		$u     = rc_paper_url( $id );

		$used[ $a ] = isset( $used[ $a ] ) ? $used[ $a ] + 1 : 1;
		if ( ! isset( $svg[ $a ] ) ) {
			$svg[ $a ] = wp_kses( (string) file_get_contents( get_template_directory() . '/assets/art/' . $a . '.svg' ), rc_svg_tags() ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a drawing that comes with the theme.
		}
		// Covers far from the one in front are switched off, so their pictures load only when their turn comes.
		$st .= '<button type="button" class="cov' . ( $real[ $id ] ? ' rl' : '' ) . ( $i > 4 ? ' off' : '' ) . '" style="background:' . esc_attr( $d[ $a ][0] ) . ';color:' . esc_attr( $d[ $a ][1] ) . '" aria-label="' . esc_attr( rc_l( 'show' ) . ' ' . $title ) . '" data-t="' . esc_attr( $title ) . '">'
			. ( $real[ $id ] ? '<img class="cvi" src="' . esc_url( $real[ $id ] ) . '" alt="" loading="lazy">' : ( $logo ? '<span class="cl" style="background:' . esc_attr( rc_colour( $j, 'rc_colour', '#ffffff' ) ) . '"><img src="' . esc_url( $logo ) . '" alt="" loading="lazy"></span>' : '<span class="j" data-nt>' . esc_html( $jn ) . '</span>' )
			. '<svg viewBox="0 0 200 160" preserveAspectRatio="xMidYMax slice" aria-hidden="true">' . $svg[ $a ] . '</svg>'
			. ( $pl ? '<span class="cm"><img src="' . esc_url( $pl ) . '" alt="" loading="lazy"></span>' : '' ) ) . '</button>';
		$best = rc_best_ranks( $j );
		$cp  .= '<template><h3>' . ( $u ? '<a href="' . esc_url( $u ) . '" target="_blank" rel="noopener noreferrer" data-nt>' . esc_html( $title ) . '</a>' : '<span data-nt>' . esc_html( $title ) . '</span>' ) . '</h3><p>' . esc_html( $jn ) . ' ' . rc_publisher_tag( $p ) . '</p>' . rc_rank( $j, $best ) . rc_zoom( $j, $best ) . '</template>';
	}
	$ic = function ( $x ) {
		return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . esc_attr( $x ) . '"/></svg>';
	};
	return '<div class="car" role="region" aria-roledescription="carousel" aria-label="' . esc_attr( rc_l( 'featured' ) ) . '"><div class="stage"><span class="frm" aria-hidden="true"></span>' . $st . '</div>' . $cp . '<div class="cap"></div><div class="ctl"><button type="button" aria-label="' . esc_attr( rc_l( 'prev' ) ) . '">' . $ic( 'M15 5l-7 7 7 7' ) . '</button><button type="button" aria-label="' . esc_attr( rc_l( 'pause' ) ) . '">' . $ic( 'M9 6v12M15 6v12' ) . '</button><button type="button" aria-label="' . esc_attr( rc_l( 'next' ) ) . '">' . $ic( 'M9 5l7 7-7 7' ) . '</button></div></div>';
}

/**
 * Tags allowed in the cover drawings.
 *
 * @return array
 */
function rc_svg_tags() {
	$a = array_fill_keys( array( 'd', 'fill', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin', 'opacity', 'fill-opacity', 'stroke-opacity', 'transform', 'cx', 'cy', 'r', 'rx', 'ry', 'x', 'y', 'width', 'height', 'x1', 'y1', 'x2', 'y2', 'points', 'stroke-dasharray', 'class' ), true );
	return array_fill_keys( array( 'g', 'path', 'circle', 'ellipse', 'rect', 'line', 'polyline', 'polygon' ), $a );
}

/* ---- Partners ---- */

/**
 * Anchor of a partner on the Research page.
 *
 * @param WP_Post $p Partner.
 * @return string
 */
function rc_partner_id( $p ) {
	$s = rc_get( $p->ID, 'short' );
	return sanitize_title( '' !== $s ? $s : $p->post_title );
}

/**
 * Logo of a partner, or its short name.
 *
 * @param WP_Post $p Partner.
 * @return string
 */
function rc_partner_logo( $p ) {
	$u = rc_post_pic( $p, 'medium' );
	return '<span class="lg">' . ( $u ? '<img src="' . esc_url( $u ) . '" alt="" loading="lazy">' : esc_html( rc_get( $p->ID, 'short' ) ) ) . '</span>';
}

/**
 * Local partners first, then international ones.
 *
 * @return array Label => partners.
 */
function rc_partner_groups() {
	$g = array(
		'local' => array(),
		'intl'  => array(),
	);
	foreach ( rc_items( 'rc_partner' ) as $p ) {
		$w = rc_get( $p->ID, 'group' );
		if ( '' === $w ) {
			$w = preg_match( '/Bangladesh\s*$/i', rc_get( $p->ID, 'place' ) ) ? 'local' : 'international';
		}
		$g[ 'local' === $w ? 'local' : 'intl' ][] = $p;
	}
	$o = array();
	foreach ( array_filter( $g ) as $k => $list ) {
		$o[ rc_l( $k ) ] = $list;
	}
	return $o;
}

/* ---- People ---- */

/**
 * Photo of a person, or the initials.
 *
 * @param WP_Post $p   Person.
 * @param string  $alt Alternative text.
 * @return string
 */
function rc_photo( $p, $alt = '' ) {
	$u = rc_post_pic( $p, 'rc-face' );
	if ( $u ) {
		return '<img src="' . esc_url( $u ) . '" alt="' . esc_attr( $alt ) . '" width="132" height="132">';
	}
	$w = preg_split( '/\s+/u', preg_replace( '/^(Md\.?|Dr\.?|Prof\.?)\s+/iu', '', rc_text( $p->post_title ) ) );
	return '<span class="ini" aria-hidden="true">' . esc_html( mb_strtoupper( mb_substr( $w[0], 0, 1 ) . ( count( $w ) > 1 ? mb_substr( end( $w ), 0, 1 ) : '' ) ) ) . '</span>';
}

/**
 * The person cut out of the photo, so the gold frame passes behind the head. Only for photos that came with the theme.
 *
 * @param WP_Post $p Person.
 * @return string
 */
function rc_cut( $p ) {
	$f = (string) rc_get( $p->ID, 'file' );
	if ( '' === $f || has_post_thumbnail( $p ) || '1' === rc_get( $p->ID, 'file_off' ) ) {
		return '';
	}
	$c = 'cut/' . str_replace( '/', '-', preg_replace( '/\.\w+$/', '', $f ) ) . '.webp';
	return is_readable( get_template_directory() . '/assets/img/' . $c ) ? '<img class="cu" src="' . esc_url( rc_img( $c ) ) . '" alt="" width="640" height="800">' : '';
}

/**
 * Profile links of a person.
 *
 * @param WP_Post $p Person.
 * @return string
 */
function rc_person_links( $p ) {
	$o = '';
	foreach ( array(
		'scholar'  => 'Google Scholar',
		'linkedin' => 'LinkedIn',
		'orcid'    => 'ORCID',
		'wos'      => 'Web of Science',
	) as $k => $n ) {
		$u = rc_get( $p->ID, $k );
		if ( $u ) {
			$o .= '<a href="' . esc_url( $u ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $n ) . '</a>';
		}
	}
	return $o;
}

/* ---- Batches and registration ---- */

/**
 * Details of a batch.
 *
 * @param WP_Post $b Batch.
 * @return array
 */
function rc_batch_data( $b ) {
	$o = array( 'title' => rc_text( $b->post_title ) );
	foreach ( array( 'programme', 'start', 'period', 'finish', 'classes', 'platform', 'fee', 'projected', 'certificate', 'register' ) as $k ) {
		$o[ $k ] = rc_get( $b->ID, $k );
	}
	return $o;
}

/**
 * Where the Register buttons go: the batch's registration link, else the My account demo when it is on,
 * else WhatsApp with a message typed in advance, email, or the contact details (Bangladesh Academy for Research and Development settings > Registration).
 *
 * @param WP_Post|null $b Batch.
 * @return string
 */
function rc_register_url( $b ) {
	$u = $b ? rc_get( $b->ID, 'register' ) : '';
	if ( $u ) {
		return $u;
	}
	$acc = rc_page_url( 'account' );
	if ( $acc ) {
		return $acc . '#pay';
	}
	$title = $b ? rc_text( $b->post_title ) : '';
	$f     = rc_set( 'reg_fallback' );
	if ( 'whatsapp' === $f && rc_whatsapp() ) {
		return rc_whatsapp( str_replace( '{batch}', $title, rc_set( 'reg_message' ) ) );
	}
	if ( in_array( $f, array( 'whatsapp', 'email' ), true ) && rc_email() ) {
		return 'mailto:' . rc_email() . '?subject=' . rawurlencode( trim( rc_l( 'register' ) . ' ' . $title ) );
	}
	return '#contact';
}

/**
 * A Register button.
 *
 * @param WP_Post $b     Batch.
 * @param string  $label Words before the batch name.
 * @return string
 */
function rc_register_button( $b, $label = '' ) {
	$u = rc_register_url( $b );
	return '<a class="btn" href="' . esc_url( $u ) . '"' . rc_new_tab( $u ) . '>' . esc_html( ( '' !== $label ? $label : rc_l( 'register' ) ) . ' ' . rc_text( $b->post_title ) ) . '</a>';
}

/* ---- Menus: plain links, as the design expects ---- */

/**
 * Links of a menu.
 *
 * @param string $location Menu location.
 * @return string
 */
function rc_menu( $location ) {
	$loc   = get_nav_menu_locations();
	$o     = '';
	$here  = (int) get_queried_object_id();
	$found = false;
	$pages = (array) get_option( 'rc_pages', array() );
	$acc   = isset( $pages['account'] ) ? (int) $pages['account'] : 0;
	$items = ! empty( $loc[ $location ] ) ? wp_get_nav_menu_items( $loc[ $location ] ) : array();
	$sub   = array();
	foreach ( $items ? $items : array() as $i ) {
		if ( (int) $i->menu_item_parent && 'primary' === $location ) {
			$sub[ (int) $i->menu_item_parent ][] = $i;
		}
	}
	$cat = is_category() ? $here : 0; // The section of the blog that is open, if it stands in the menu.
	$cat = $cat && 'primary' === $location && array_filter( $items ? $items : array(), function ( $i ) use ( $cat ) { return 'category' === $i->object && (int) $i->object_id === $cat && (int) $i->menu_item_parent; } ) ? $cat : 0; // phpcs:ignore WordPress.Arrays, Squiz, Generic, PEAR
	foreach ( $items ? $items : array() as $i ) {
		if ( (int) $i->menu_item_parent || ( $acc && (int) $i->object_id === $acc && 'page' === $i->object && ! rc_account_on() ) ) {
			continue;
		}
		$cur   = 'primary' === $location && ! $found && 'post_type' === $i->type && ( ( (int) $i->object_id === $here && is_singular() ) || ( 'page' === $i->object && rc_blog_id() && (int) $i->object_id === rc_blog_id() && ( is_home() || is_singular( 'post' ) || ( is_category() && ! $cat ) ) ) );
		$found = $found || $cur;
		$cls   = array_filter( (array) $i->classes );
		$kids  = '';
		$in    = false;
		foreach ( isset( $sub[ (int) $i->ID ] ) ? $sub[ (int) $i->ID ] : array() as $s ) {
			$on    = ! $found && ( ( 'post_type' === $s->type && (int) $s->object_id === $here && is_singular() ) || ( $cat && 'category' === $s->object && (int) $s->object_id === $cat ) );
			$found = $found || $on;
			$in    = $in || $on;
			$kids .= '<a href="' . esc_url( $s->url ) . '"' . ( $s->target ? ' target="_blank" rel="noopener noreferrer"' : '' ) . ( $on ? ' aria-current="page"' : '' ) . '>' . esc_html( rc_text( $s->title ) ) . '</a>';
		}
		if ( $in ) {
			$cls[] = 'on';
		}
		$o    .= ( $kids ? '<div class="sn' . ( count( $sub[ (int) $i->ID ] ) > 6 ? ' many' : '' ) . '">' : '' ) . '<a' . ( $cls ? ' class="' . esc_attr( implode( ' ', $cls ) ) . '"' : '' ) . ' href="' . esc_url( '#faq' === $i->url && 'home' !== rc_page_key() ? home_url( '/#faq' ) : $i->url ) . '"' . ( $i->target ? ' target="_blank" rel="noopener noreferrer"' : '' ) . ( $cur ? ' aria-current="page"' : '' ) . '>' . esc_html( rc_text( $i->title ) ) . '</a>' . ( $kids ? '<button type="button" class="sbt" aria-expanded="false" aria-controls="sm' . (int) $i->ID . '" aria-label="' . esc_attr( rc_l( 'submenu' ) ) . '"><svg viewBox="0 0 12 8" aria-hidden="true"><path d="m1 1.5 5 5 5-5" fill="none" stroke="currentColor" stroke-width="2"/></svg></button><div class="smn" id="sm' . (int) $i->ID . '">' . $kids . '</div></div>' : '' );
	}
	return $o;
}

/**
 * Inline icon of a social network.
 *
 * @param string $path SVG path.
 * @return string
 */
function rc_icon( $path ) {
	return $path ? '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . esc_attr( $path ) . '"/></svg>' : '';
}
