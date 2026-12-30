<?php
/**
 * The parts of a page that WordPress fills in by itself. Write them in a Shortcode block, for example [rc_partners].
 * Every shortcode returns escaped HTML, and nothing when there is nothing to show.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

add_shortcode( 'rc_carousel', 'rc_carousel' );

/**
 * A list item for each line.
 *
 * @param string $s Lines.
 * @return string
 */
function rc_li( $s ) {
	$o = '';
	foreach ( rc_lines( $s ) as $x ) {
		$o .= '<li>' . esc_html( $x ) . '</li>';
	}
	return $o;
}

add_shortcode(
	'rc_latest_papers',
	function ( $a ) {
		$a = shortcode_atts( array( 'number' => 5 ), $a );
		$l = array_slice(
			rc_papers(
				array(
					'meta_key'   => '_rc_home', // phpcs:ignore WordPress.DB.SlowDBQuery -- a short list.
					'meta_value' => '1', // phpcs:ignore WordPress.DB.SlowDBQuery -- a short list.
				)
			),
			0,
			max( 1, (int) $a['number'] )
		); // phpcs:ignore WordPress.DB.SlowDBQuery -- a few dozen papers.
		if ( ! $l ) {
			return '';
		}
		return '<div class="blk"><h2>' . esc_html( rc_l( 'latest' ) ) . '</h2>' . rc_scopus_id() . '</div><div class="gr m12">' . implode( '', array_map( 'rc_paper', $l ) ) . '</div>';
	}
);

add_shortcode(
	'rc_paper_search',
	function () {
		if ( ! rc_papers( array( 'posts_per_page' => 1 ) ) ) {
			return '';
		}
		$ys = array();
		$gs = array();
		$ds = array( 'u' => array(), 'a' => array(), 'c' => array() ); // phpcs:ignore WordPress.Arrays
		$cc = array();
		$bs = array();
		$ss = array(); // Subjects that have a paper.
		$bn = 0;
		foreach ( rc_papers() as $p ) {
			$b = rc_publisher( rc_journal( $p->ID ) );
			if ( $b ) {
				$bs[ $b->term_id ] = array( $b, ( isset( $bs[ $b->term_id ] ) ? $bs[ $b->term_id ][1] : 0 ) + 1 );
			} else {
				++$bn;
			}
			foreach ( (array) get_the_terms( $p->ID, 'rc_subject' ) as $t ) {
				if ( $t instanceof WP_Term ) {
					$ss[ $t->term_id ] = 1;
				}
			}
			$un = rc_paper_unis( $p->ID );
			$cc = array_filter( $un ) + $cc;
			foreach ( array( 'u' => array_keys( $un ), 'a' => rc_paper_authors( $p->ID ), 'c' => array_unique( array_filter( $un ) ) ) as $v => $l ) { // phpcs:ignore WordPress.Arrays
				foreach ( $l as $k ) {
					$ds[ $v ][ $k ] = ( isset( $ds[ $v ][ $k ] ) ? $ds[ $v ][ $k ] : 0 ) + 1;
				}
			}
			$y        = substr( rc_get( $p->ID, 'date' ), 0, 4 );
			$ys[ $y ] = ( isset( $ys[ $y ] ) ? $ys[ $y ] : 0 ) + 1;
			foreach ( function_exists( 'rcc_sdgs' ) ? rcc_paper_sdgs( $p->ID ) : array() as $g ) {
				$gs[ $g ] = ( isset( $gs[ $g ] ) ? $gs[ $g ] : 0 ) + 1;
			}
		}
		unset( $ys[''] );
		krsort( $ys );
		ksort( $gs );
		// Papers per year, and the development goals. Each bar and tile is a button that arranges the list below.
		$max = $ys ? max( $ys ) : 1;
		$bar = '';
		foreach ( array_reverse( $ys, true ) as $y => $n ) {
			$bar .= '<button type="button" data-v="y" data-k="' . (int) $y . '"><b data-nt>' . (int) $n . '</b><i style="height:' . max( 4, round( 120 * $n / $max ) ) . 'px"></i><span data-nt>' . (int) $y . '</span></button>';
		}
		$til = '';
		$cy  = '<button type="button" data-k="" aria-pressed="true">' . esc_html( rc_l( 'p_ally' ) ) . '</button>';
		$cg  = '<button type="button" data-k="" aria-pressed="true">' . esc_html( rc_l( 'p_allg' ) ) . '</button>';
		foreach ( $ys as $y => $n ) {
			$cy .= '<button type="button" data-k="' . (int) $y . '" aria-pressed="false" data-nt>' . (int) $y . '</button>';
		}
		foreach ( $gs as $g => $n ) {
			$i    = rcc_sdgs()[ $g ];
			$til .= '<button type="button" data-v="g" data-k="' . (int) $g . '">' . rc_sdg_icon( $g ) . '<span><span>' . esc_html( $i[0] ) . '</span><em data-nt>' . (int) $n . '</em></span></button>';
			$cg  .= '<button type="button" data-k="' . (int) $g . '" aria-pressed="false">' . rc_sdg_icon( $g ) . ' <span>' . esc_html( $i[0] ) . '</span></button>';
		}
		$o  = '<div class="pov" id="pov"><div class="pyr"><h3>' . esc_html( rc_l( 'p_per' ) ) . '</h3><div class="pbr">' . $bar . '</div></div>' . ( $til ? '<div class="psd"><h3>' . esc_html( rc_l( 'p_sdgs' ) ) . '</h3><p>' . esc_html( rc_l( 'p_sdgt' ) ) . '</p><div class="ptl">' . $til . '</div><p class="note">' . esc_html( rc_l( 'p_sdgn' ) ) . '<br>' . esc_html( rc_l( 'p_un' ) ) . '</p></div>' : '' ) . '</div>';
		$o  = rc_scopus() . $o;
		$vb = '';
		$dr = '';
		foreach ( array_filter( $ds ) as $v => $l ) {
			$vb .= '<button type="button" data-v="' . $v . '" aria-pressed="false">' . esc_html( rc_l( array( 'u' => 'p_uni', 'a' => 'p_auth', 'c' => 'p_ctry' )[ $v ] ) ) . '</button>'; // phpcs:ignore WordPress.Arrays
			$dr .= rc_paper_tiles( $v, $l, $cc );
		}
		// Publishers, those with the most papers first. Each one is a button with its logo, and a group in the list below.
		uasort(
			$bs,
			function ( $x, $y ) {
				return $y[1] - $x[1] ? $y[1] - $x[1] : strcasecmp( $x[0]->name, $y[0]->name );
			}
		);
		$cb = '<button type="button" data-k="" aria-pressed="true">' . esc_html( rc_l( 'p_allb' ) ) . '</button>';
		foreach ( $bs as $k => $x ) {
			$u   = rc_logo( $x[0] );
			$cb .= '<button type="button" data-k="' . (int) $k . '" aria-pressed="false">' . ( $u ? '<span class="cbl"><img src="' . esc_url( $u ) . '" alt="" loading="lazy"></span>' : '' ) . '<span data-nt>' . esc_html( rc_text( $x[0]->name ) ) . '</span> <i data-nt>' . (int) $x[1] . '</i></button>';
		}
		if ( $bn && $bs ) {
			$cb .= '<button type="button" data-k="0" aria-pressed="false"><span>' . esc_html( rc_l( 'p_nob' ) ) . '</span> <i data-nt>' . (int) $bn . '</i></button>';
		}
		$vb .= $bs ? '<button type="button" data-v="b" aria-pressed="false">' . esc_html( rc_l( 'p_pub' ) ) . '</button>' : '';
		$o .= '<div class="tools"><label>' . esc_html( rc_l( 'psearch' ) ) . '<input id="q" type="search" autocomplete="off"></label></div><div class="pvw" id="pvw" role="group" aria-label="' . esc_attr( rc_l( 'p_by' ) ) . '"><span>' . esc_html( rc_l( 'p_by' ) ) . '</span><button type="button" data-v="s" aria-pressed="true">' . esc_html( rc_l( 'subject' ) ) . '</button><button type="button" data-v="y" aria-pressed="false">' . esc_html( rc_l( 'p_year' ) ) . '</button>' . ( $til ? '<button type="button" data-v="g" aria-pressed="false">' . esc_html( rc_l( 'p_goal' ) ) . '</button>' : '' ) . $vb . '</div><div class="chips" id="chips" role="group" aria-label="' . esc_attr( rc_l( 'subject' ) ) . '"><button type="button" data-s="0" aria-pressed="true">' . esc_html( rc_l( 'allsub' ) ) . '</button>';
		foreach ( rc_subjects() as $s ) {
			$o .= '<button type="button" data-s="' . esc_attr( $s->term_id ) . '" aria-pressed="false"' . ( isset( $ss[ $s->term_id ] ) ? '' : ' hidden' ) . '>' . esc_html( rc_text( $s->name ) ) . '</button>';
		}
		return $o . '</div><div class="chips" id="chipy" role="group" aria-label="' . esc_attr( rc_l( 'p_year' ) ) . '" hidden>' . $cy . '</div><div class="chips" id="chipg" role="group" aria-label="' . esc_attr( rc_l( 'p_goal' ) ) . '" hidden>' . $cg . '</div>' . ( $bs ? '<div class="chips" id="chipb" role="group" aria-label="' . esc_attr( rc_l( 'p_pub' ) ) . '" hidden>' . $cb . '</div>' : '' ) . $dr;
	}
);

add_shortcode(
	'rc_papers',
	function () {
		$by = array();
		foreach ( rc_papers() as $p ) {
			$by[ (int) rc_get( $p->ID, 'main' ) ][] = $p;
		}
		if ( ! $by ) {
			return '';
		}
		$o = '<p id="cnt" class="note" role="status"></p><div id="list">';
		foreach ( rc_subjects() as $s ) {
			$o .= '<section class="grp" data-s="' . esc_attr( $s->term_id ) . '"' . ( empty( $by[ $s->term_id ] ) ? ' hidden' : '' ) . '><h3>' . esc_html( rc_text( $s->name ) ) . '</h3><div class="gr">' . ( empty( $by[ $s->term_id ] ) ? '' : implode( '', array_map( 'rc_paper', $by[ $s->term_id ] ) ) ) . '</div></section>';
			unset( $by[ $s->term_id ] );
		}
		if ( $by ) {
			$o .= '<section class="grp" data-s="0"><h3>' . esc_html( rc_l( 'other' ) ) . '</h3><div class="gr">' . implode( '', array_map( 'rc_paper', array_merge( ...array_values( $by ) ) ) ) . '</div></section>';
		}
		return $o . '</div>';
	}
);

add_shortcode(
	'rc_journal_list',
	function ( $a ) {
		$o = '';
		foreach ( array_filter( array_map( 'trim', explode( ';', rc_text( isset( $a['names'] ) ? $a['names'] : '' ) ) ) ) as $n ) {
			$t = rc_core() ? get_term_by( 'name', $n, 'rc_journal' ) : false;
			if ( ! $t && rc_core() ) {
				$t = get_term_by( 'name', esc_html( $n ), 'rc_journal' );
			}
			$o .= '<li><span>' . esc_html( $n ) . '</span>' . rc_rank( $t ? $t : null ) . '</li>';
		}
		return $o ? '<ul class="jr">' . $o . '</ul>' : '';
	}
);

/* ---- Contact details in any text: [rc_email], [rc_whatsapp], [rc_email_link]Write an email[/rc_email_link], [rc_whatsapp_link]Ask on WhatsApp[/rc_whatsapp_link] ---- */
add_shortcode(
	'rc_email',
	function () {
		return esc_html( rc_email() );
	}
);
add_shortcode(
	'rc_whatsapp',
	function () {
		return esc_html( rc_set( 'whatsapp' ) );
	}
);
add_shortcode(
	'rc_email_link',
	function ( $a, $text = '' ) {
		$a = shortcode_atts(
			array(
				'class'   => '',
				'subject' => '',
			),
			$a
		);
		$e = rc_email();
		if ( ! $e || '' === $text ) {
			return '';
		}
		$u = 'mailto:' . $e . ( '' !== $a['subject'] ? '?subject=' . rawurlencode( $a['subject'] ) : '' );
		return '<a' . ( $a['class'] ? ' class="' . esc_attr( $a['class'] ) . '"' : '' ) . ' href="' . esc_url( $u ) . '">' . esc_html( $text ) . '</a>';
	}
);
add_shortcode(
	'rc_whatsapp_link',
	function ( $a, $text = '' ) {
		$a = shortcode_atts( array( 'class' => '' ), $a );
		$u = rc_whatsapp();
		return $u && '' !== $text ? '<a' . ( $a['class'] ? ' class="' . esc_attr( $a['class'] ) . '"' : '' ) . ' href="' . esc_url( $u ) . '" rel="noopener noreferrer" target="_blank">' . esc_html( $text ) . '</a>' : '';
	}
);

/* ---- Partners ---- */
add_shortcode(
	'rc_partner_logos',
	function () {
		$o = '';
		foreach ( rc_partner_groups() as $t => $g ) {
			$o .= '<h3 class="pg3">' . esc_html( $t ) . '</h3><div class="pl">';
			foreach ( $g as $p ) {
				$o .= '<a href="' . esc_url( rc_link( 'research' ) . '#' . rc_partner_id( $p ) ) . '">' . rc_partner_logo( $p ) . '<span><b>' . esc_html( rc_text( $p->post_title ) ) . '</b><br><span class="w">' . esc_html( rc_get( $p->ID, 'place' ) ) . '</span></span></a>';
			}
			$o .= '</div>';
		}
		return $o;
	}
);
add_shortcode(
	'rc_partners',
	function () {
		$o = '';
		foreach ( rc_partner_groups() as $t => $g ) {
			$o .= '<h2 class="pgh" id="' . esc_attr( sanitize_title( $t ) ) . '">' . esc_html( $t ) . '</h2>';
			foreach ( $g as $p ) {
				$id   = $p->ID;
				$m    = function ( $k ) use ( $id ) {
					return nl2br( esc_html( rc_get( $id, $k ) ) );
				};
				$both = '';
				foreach ( array(
					'aims' => 'aims',
					'work' => 'together',
				) as $k => $lab ) {
					if ( '' !== rc_get( $id, $k ) ) {
						$both .= '<div><h3>' . esc_html( rc_l( $lab ) ) . '</h3><p>' . $m( $k ) . '</p></div>';
					}
				}
				$o  .= '<section class="pt" id="' . esc_attr( rc_partner_id( $p ) ) . '"><div>' . rc_partner_logo( $p ) . '</div><div><h2>' . esc_html( rc_text( $p->post_title ) ) . '</h2>' . ( '' !== rc_get( $id, 'place' ) ? '<p class="pc">' . $m( 'place' ) . '</p>' : '' ) . ( $both ? '<div class="bl">' . $both . '</div>' : '' );
				$doc = rc_pic( rc_get( $id, 'doc' ), rc_get( $id, 'doc_file' ), 'full' );
				if ( $doc ) {
					$n  = rc_get( $id, 'doc_title' );
					$o .= '<div class="doc"><button type="button" data-doc="' . esc_url( $doc ) . '" aria-label="' . esc_attr( rc_l( 'open_letter' ) ) . '"><img src="' . esc_url( $doc ) . '" alt="" loading="lazy"></button><div><h3>' . esc_html( '' !== $n ? $n : rc_l( 'letter' ) ) . '</h3>' . ( '' !== rc_get( $id, 'doc_text' ) ? '<p>' . $m( 'doc_text' ) . '</p>' : '' ) . '<button type="button" class="btn alt" data-doc="' . esc_url( $doc ) . '">' . esc_html( rc_l( 'view_letter' ) ) . '</button></div></div>';
				}
				$l  = rc_papers(
					array(
						'meta_key'   => '_rc_partner', // phpcs:ignore WordPress.DB.SlowDBQuery -- a short list.
						'meta_value' => $id, // phpcs:ignore WordPress.DB.SlowDBQuery -- a short list.
					)
				); // phpcs:ignore WordPress.DB.SlowDBQuery -- a few dozen papers.
				$up = array_filter(
					$l,
					function ( $x ) {
						return '1' === rc_get( $x->ID, 'home' );
					}
				); // Chosen papers first.
				$l  = array_map(
					'rc_paper',
					array_merge(
						$up,
						array_udiff(
							$l,
							$up,
							function ( $a, $b ) {
								return $a->ID <=> $b->ID;
							}
						)
					)
				);
				$o .= '<div class="pp"><h3>' . esc_html( rc_l( 'joint' ) ) . '</h3>' . ( $l ? '<div class="li">' . implode( '', array_slice( $l, 0, 4 ) ) . '</div>' : '<p>' . esc_html( rc_l( 'nojoint' ) ) . '</p>' ) . ( count( $l ) > 4 ? '<details class="mo"><summary>' . esc_html( rc_l( 'more' ) ) . '</summary><div class="li">' . implode( '', array_slice( $l, 4 ) ) . '</div></details>' : '' ) . '</div></div></section>';
			}
		}
		return $o ? $o . '<dialog id="dlg" aria-label="' . esc_attr( rc_l( 'letter' ) ) . '"><button type="button" class="btn">' . esc_html( rc_l( 'close' ) ) . '</button><img src="data:," alt="' . esc_attr( rc_l( 'letter' ) ) . '"></dialog>' : '';
	}
);

/* ---- Training ---- */
add_shortcode(
	'rc_register',
	function ( $a ) {
		$a = shortcode_atts( array( 'label' => '' ), $a );
		$b = rc_current_batch();
		return $b ? '<p>' . rc_register_button( $b, $a['label'] ) . '</p>' : '';
	}
);
add_shortcode(
	'rc_batch_facts',
	function () {
		$b = rc_current_batch();
		if ( ! $b ) {
			return '';
		}
		$d = rc_batch_data( $b );
		$s = strtotime( $d['start'] );
		$o = '';
		foreach ( array(
			array( $s && preg_match( '/^\d{1,2} \p{L}+ \d{4}$/u', $d['start'] ) ? gmdate( 'j M Y', $s ) : $d['start'], $d['title'] . ' ' . rc_l( 'starts' ) ),
			array( $d['finish'], rc_l( 'completion' ) ),
			array( $d['classes'], $d['projected'] ? rc_l( 'classes_p' ) : rc_l( 'classes' ) ),
			array( $d['platform'], 'Zoom' === $d['platform'] ? rc_l( 'online' ) : rc_l( 'place' ) ),
			array( $d['certificate'] ? rc_l( 'certificate' ) : '', rc_l( 'on_completion' ) ),
			array( $d['fee'], rc_l( 'fee' ) ),
		) as $f ) {
			if ( $f[0] ) {
				$o .= '<div><b>' . esc_html( $f[0] ) . '</b>' . esc_html( $f[1] ) . '</div>';
			}
		}
		return $o ? '<div class="fx">' . $o . '</div>' : '';
	}
);
add_shortcode(
	'rc_next_batch',
	function () {
		$b = rc_current_batch();
		if ( ! $b ) {
			return '';
		}
		$d                   = rc_batch_data( $b );
		$l                   = '';
		list( $day, $month ) = preg_match( '/^(\d{1,2})\s+(.+)$/u', $d['start'], $m ) ? array( $m[1], $m[2] ) : array( '', $d['start'] );
		foreach ( array(
			array( $d['classes'], ' ' . ( $d['projected'] ? rc_l( 'classes_p' ) : rc_l( 'classes' ) ) ),
			array( $d['platform'], 'Zoom' === $d['platform'] ? rc_l( 'next_online' ) : '' ),
			array( $d['finish'], ' ' . ( $d['certificate'] ? rc_l( 'next_cc' ) : rc_l( 'next_c' ) ) ),
			array( $d['fee'], ' ' . rc_l( 'next_fee' ) ),
		) as $f ) {
			if ( $f[0] ) {
				$l .= '<li><b>' . esc_html( $f[0] ) . '</b>' . esc_html( $f[1] ) . '</li>';
			}
		}
		$sum = rc_get( $b->ID, 'summary' );
		return '<div class="nx"><p class="dt">' . ( $day ? '<b>' . esc_html( $day ) . '</b>' : '' ) . '<span>' . esc_html( $month ) . '</span></p><div><h3>' . esc_html( $d['title'] . ' ' . rc_l( 'begins' ) . ( $d['programme'] ? ': ' . $d['programme'] : '' ) ) . '</h3>' . ( '' !== $sum ? '<p>' . esc_html( $sum ) . '</p>' : '' ) . ( $l ? '<ul>' . $l . '</ul>' : '' ) . '<p class="ac">' . rc_register_button( $b ) . ( rc_page_url( 'training' ) ? '<a class="btn alt" href="' . esc_url( rc_page_url( 'training' ) ) . '">' . esc_html( rc_l( 'programme' ) ) . '</a>' : '' ) . '</p></div></div>';
	}
);
add_shortcode(
	'rc_batches',
	function () {
		$all = rc_items( 'rc_batch' );
		if ( ! $all ) {
			return '';
		}
		$cur = rc_current_batch();
		$cur = $cur ? $cur : end( $all );
		$nav = '';
		$o   = '';
		foreach ( $all as $b ) {
			$on   = $b->ID === $cur->ID;
			$d    = rc_batch_data( $b );
			$t    = esc_html( $d['title'] );
			$nav .= '<button type="button" data-b="' . esc_attr( $b->ID ) . '" aria-pressed="' . ( $on ? 'true' : 'false' ) . '">' . $t . '</button>';
			$o   .= '<div class="bp" id="' . esc_attr( $b->post_name ) . '" data-b="' . esc_attr( $b->ID ) . '"' . ( $on ? '' : ' hidden' ) . '>';
			if ( $d['start'] && $d['period'] ) {
				$o .= '<h3 class="bh">' . $t . ' ' . esc_html( rc_l( 'timeline' ) ) . '</h3><div class="tl"><div><b>' . esc_html( $d['start'] ) . '</b>' . esc_html( rc_l( 'pbegins' ) ) . '</div><div><b>' . esc_html( $d['period'] ) . '</b>' . esc_html( rc_l( 'period' ) ) . '</div>' . ( $d['finish'] ? '<div><b>' . esc_html( $d['finish'] ) . '</b>' . esc_html( $d['certificate'] ? rc_l( 'cc' ) : rc_l( 'completion' ) ) . '</div>' : '' ) . '</div>';
			}
			$body = rc_body( $b );
			$o   .= false !== strpos( $body, '<details' ) ? '<div class="out">' . $body . '</div></div>' : $body . '</div>';
		}
		return '<div class="bt" id="bt" role="group" aria-label="' . esc_attr( rc_l( 'batch' ) ) . '">' . $nav . '</div><div aria-live="polite">' . $o . '</div>';
	}
);
add_shortcode(
	'rc_instructors',
	function () {
		$l = rc_items(
			'rc_person',
			array(
				'meta_key'   => '_rc_instructor', // phpcs:ignore WordPress.DB.SlowDBQuery -- a short list.
				'meta_value' => '1', // phpcs:ignore WordPress.DB.SlowDBQuery -- a short list.
			)
		); // phpcs:ignore WordPress.DB.SlowDBQuery -- a handful of people.
		usort(
			$l,
			function ( $a, $b ) {
				$x = (int) rc_get( $a->ID, 'teach' );
				$y = (int) rc_get( $b->ID, 'teach' );
				return ( $x ? $x : 99 ) <=> ( $y ? $y : 99 );
			}
		);
		$o = '';
		foreach ( $l as $p ) {
			$n   = rc_text( $p->post_title );
			$k   = rc_person_links( $p );
			$li  = rc_li( rc_get( $p->ID, 'roles' ) );
			$bio = rc_get( $p->ID, 'bio' );
			$o  .= '<div>' . rc_photo( $p, $n ) . '<h3>' . esc_html( $n ) . '</h3>' . ( $li ? '<ul>' . $li . '</ul>' : '' ) . ( '' !== $bio ? '<p>' . nl2br( esc_html( $bio ) ) . '</p>' : '' ) . ( $k ? '<div class="ln">' . $k . '</div>' : '' ) . '</div>';
		}
		return $o ? '<div class="peo" id="ins">' . $o . '</div>' : '';
	}
);

/* ---- Team and Ethical Board, with a profile behind each name ---- */
/**
 * Card of a person, followed by the profile that opens from it.
 *
 * @param WP_Post $p Person.
 * @return string
 */
function rc_person_card( $p ) {
	$n    = esc_html( rc_text( $p->post_title ) );
	$ov   = rc_get( $p->ID, 'overview' );
	$face = rc_photo( $p );
	$role = rc_get( $p->ID, 'role' );
	$ln   = rc_person_links( $p );
	$pos  = trim( str_replace( array( rc_set( 'brand' ), rc_setting_defaults()['brand'] ), '', $role ), ' ,' ); // The name of the organization is not repeated on the card.
	return '<div><button type="button" data-p="' . esc_attr( $p->post_name ) . '" aria-haspopup="dialog"><span class="pf">' . $face . rc_cut( $p ) . '</span><span class="pfn"><span class="pft">' . $n . '</span>' . ( '' !== $pos ? '<span class="pfr">' . esc_html( $pos ) . '</span>' : '' ) . '</span><span class="pfa" aria-hidden="true"></span></button><template><header>' . $face . '<div><h2 id="prn">' . $n . '</h2>' . ( '' !== $role ? '<p>' . esc_html( $role ) . '</p>' : '' ) . ( $ln ? '<div class="ln">' . $ln . '</div>' : '' ) . '</div></header>' . ( '' !== $ov ? '<p class="ov">' . esc_html( $ov ) . '</p>' : '' ) . '<div class="pgr">' . rc_body( $p ) . '</div></template></div>';
}

/**
 * The rows of cards and the window in which a profile opens.
 *
 * @param string $rows HTML of the rows.
 * @return string
 */
function rc_people_grid( $rows ) {
	return $rows ? '<div class="peo pk" id="ppl">' . $rows . '</div><dialog id="prf" aria-labelledby="prn"><div class="pbar"><button type="button" class="btn cls">' . esc_html( rc_l( 'close' ) ) . '</button></div><div class="pin"></div></dialog>' : '';
}

add_shortcode(
	'rc_team',
	function () {
		$rows = array(
			'1' => '',
			'2' => '',
			''  => '',
		);
		foreach ( rc_items(
			'rc_person',
			array(
				'meta_key'   => '_rc_about', // phpcs:ignore WordPress.DB.SlowDBQuery -- a short list.
				'meta_value' => '1', // phpcs:ignore WordPress.DB.SlowDBQuery -- a short list.
			)
		) as $p ) { // phpcs:ignore WordPress.DB.SlowDBQuery -- a handful of people.
			$t           = rc_get( $p->ID, 'tier' );
			$t           = isset( $rows[ $t ] ) ? $t : '';
			$rows[ $t ] .= rc_person_card( $p );
		}
		$o = '';
		foreach ( array_filter( $rows ) as $k => $html ) {
			$o .= '<div class="tier' . ( $k ? ' t' . (int) $k : '' ) . '">' . $html . '</div>';
		}
		return rc_people_grid( $o );
	}
);

// Advisors and resource persons: photo, name and position. With open="3", three empty places are shown until the names are known.
add_shortcode(
	'rc_people',
	function ( $a ) {
		$a = shortcode_atts(
			array(
				'group'   => 'resource',
				'open'    => '0',
				'profile' => '0', // With 1, a window with the whole profile opens from each photo.
			),
			$a
		);
		$o = '';
		foreach ( rc_items(
			'rc_person',
			array(
				'meta_key'   => '_rc_group', // phpcs:ignore WordPress.DB.SlowDBQuery -- a short list.
				'meta_value' => sanitize_key( $a['group'] ), // phpcs:ignore WordPress.DB.SlowDBQuery -- a short list.
			)
		) as $p ) { // phpcs:ignore WordPress.DB.SlowDBQuery -- a handful of people.
			if ( '1' === $a['profile'] ) {
				$o .= rc_person_card( $p );
				continue;
			}
			$r  = array_map( 'trim', explode( ',', (string) rc_get( $p->ID, 'role' ) ) );
			$f  = array_shift( $r );
			$l  = $r ? array_pop( $r ) : '';
			$ln = rc_person_links( $p );
			// The position and the country are translated, the name of the institution is not.
			$o .= '<li>' . rc_photo( $p, rc_text( $p->post_title ) ) . '<div><h3 data-nt>' . esc_html( rc_text( $p->post_title ) ) . '</h3><p><b>' . esc_html( $f ) . '</b>' . ( $r ? '<span data-nt>' . esc_html( implode( ', ', $r ) ) . '</span>' : '' ) . ( $l ? '<span>' . esc_html( $l ) . '</span>' : '' ) . '</p>' . ( $ln ? '<div class="ln">' . $ln . '</div>' : '' ) . '</div></li>';
		}
		if ( '1' === $a['profile'] ) {
			return rc_people_grid( $o ? '<div class="tier brd adv">' . $o . '</div>' : '' );
		}
		for ( $i = 0; $i < min( 12, absint( $a['open'] ) ); $i++ ) {
			$o .= '<li class="tba"><span class="ini" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4.2"/><path d="M3.5 21c.6-5 4-7.4 8.500-7.4s7.900 2.400 8.500 7.400z"/></svg></span><div><h3>' . esc_html( rc_l( 'p_tba' ) ) . '</h3><p><span>' . esc_html( rc_l( 'p_pos' ) ) . '</span></p></div></li>';
		}
		return $o ? '<ul class="rpg g-' . sanitize_html_class( $a['group'] ) . '">' . $o . '</ul>' : '';
	}
);

add_shortcode(
	'rc_board',
	function () {
		$o = implode( '', array_map( 'rc_person_card', rc_items( 'rc_board' ) ) );
		return rc_people_grid( $o ? '<div class="tier brd">' . $o . '</div>' : '' );
	}
);

// A row of small photos for the Research page. Each opens the profile on the page of the board.
add_shortcode(
	'rc_board_preview',
	function () {
		$u = rc_page_url( 'board' );
		$o = '';
		foreach ( $u ? rc_items( 'rc_board' ) : array() as $p ) {
			$o .= '<a href="' . esc_url( $u . '#' . $p->post_name ) . '">' . rc_photo( $p ) . '<span>' . esc_html( rc_text( $p->post_title ) ) . '</span></a>';
		}
		return $o ? '<div class="bdp">' . $o . '</div><p class="go"><a class="btn" href="' . esc_url( $u ) . '">' . esc_html( rc_l( 'board' ) ) . '</a></p>' : '';
	}
);

/* ---- Events ---- */
add_shortcode(
	'rc_events',
	function () {
		$o = '';
		foreach ( rc_items( 'rc_event' ) as $e ) {
			$o .= '<div><h3>' . esc_html( rc_text( $e->post_title ) ) . '</h3>' . rc_body( $e ) . '</div>';
		}
		return $o ? '<div class="ev">' . $o . '</div>' : '';
	}
);

/* ---- Jobs and internships ---- */
add_shortcode(
	'rc_jobs',
	function () {
		$kind  = array(
			'job'    => rc_l( 'job' ),
			'intern' => rc_l( 'intern' ),
		);
		$o     = '';
		$today = wp_date( 'Y-m-d' );
		foreach ( rc_items( 'rc_job' ) as $j ) {
			$g = function ( $k ) use ( $j ) {
				return rc_get( $j->ID, $k );
			};
			$t = rc_text( $j->post_title );
			$k = isset( $kind[ $g( 'kind' ) ] ) ? $g( 'kind' ) : 'job';
			if ( '1' === $g( 'soon' ) ) {
				$o .= '<div class="js" data-k="' . esc_attr( $k ) . '" data-st="soon"><div><h3>' . esc_html( $t ) . '</h3><span class="mt2">' . esc_html( $kind[ $k ] ) . '</span></div><span class="st">' . esc_html( rc_l( 'soon' ) ) . '</span></div>';
				continue;
			}
			$shut = $g( 'due' ) && $g( 'due' ) < $today;
			$m    = '';
			foreach ( array( $kind[ $k ], $g( 'place' ), $g( 'hours' ) ) as $x ) {
				if ( $x ) {
					$m .= '<span>' . esc_html( $x ) . '</span>';
				}
			}
			$does = rc_li( $g( 'does' ) );
			$need = rc_li( $g( 'need' ) );
			$o   .= '<details data-k="' . esc_attr( $k ) . '" data-st="' . ( $shut ? 'shut' : 'open' ) . '" data-due="' . esc_attr( $g( 'due' ) ) . '"><summary><span><b>' . esc_html( $t ) . '</b><span class="mt2">' . $m . '</span></span><span class="st' . ( $shut ? '' : ' ok' ) . '">' . esc_html( $shut ? rc_l( 'closed' ) : rc_l( 'open' ) ) . '</span></summary><div class="jd"><div>' . ( $does ? '<h3>' . esc_html( rc_l( 'does' ) ) . '</h3><ul>' . $does . '</ul>' : '' ) . '</div><div>' . ( $need ? '<h3>' . esc_html( rc_l( 'need' ) ) . '</h3><ul>' . $need . '</ul>' : '' ) . '</div><aside class="sum"><dl>';
			foreach ( array(
				'type'     => $kind[ $k ],
				'location' => $g( 'place' ),
				'hours'    => $g( 'hours' ),
				'deadline' => $g( 'due' ) ? gmdate( 'j F Y', strtotime( $g( 'due' ) ) ) : rc_l( 'tba' ),
			) as $a => $b ) {
				if ( $b ) {
					$o .= '<div><dt>' . esc_html( rc_l( $a ) ) . '</dt><dd>' . esc_html( $b ) . '</dd></div>';
				}
			}
			$mail = rc_email();
			$o   .= '</dl></aside><div class="ap"><p class="cl0"' . ( $shut ? '' : ' hidden' ) . '>' . esc_html( rc_l( 'shut' ) ) . '</p>' . ( $shut || ! $mail ? '' : '<a class="btn" href="' . esc_url( 'mailto:' . $mail . '?subject=' . rawurlencode( rc_l( 'application' ) . ' ' . $t ) ) . '">' . esc_html( rc_l( 'apply' ) ) . '</a>' ) . '</div></div></details>';
		}
		return '<div class="bt" id="jf" role="group" aria-label="' . esc_attr( rc_l( 'jtype' ) ) . '"><button type="button" data-j="" aria-pressed="true">' . esc_html( rc_l( 'all' ) ) . '</button><button type="button" data-j="job" aria-pressed="false">' . esc_html( rc_l( 'jobs' ) ) . '</button><button type="button" data-j="intern" aria-pressed="false">' . esc_html( rc_l( 'interns' ) ) . '</button></div><div id="jl" aria-live="polite"><p class="jn1" hidden></p><div class="jb">' . $o . '</div></div>';
	}
);

/* ---- My account: a labelled demo, see assets/js/account.js. Shown only when it is switched on. ---- */
add_shortcode(
	'rc_account',
	function () {
		return rc_account_on() ? '<div class="in" id="acc"></div>' : '';
	}
);

/**
 * Reviews and recommendations, one after another. Shown once on a page, and only when reviews are published.
 *
 * @return string
 */
function rc_reviews() {
	static $done = false;
	$l = $done ? array() : rc_items( 'rc_review' );
	$o = '';
	$n = 0;
	foreach ( $l as $p ) {
		$text = rc_get( $p->ID, 'text' );
		if ( '' === $text ) {
			continue;
		}
		$text = nl2br( esc_html( $text ) );
		foreach ( array_unique( array_filter( array( rc_set( 'brand' ), rc_setting_defaults()['brand'] ) ) ) as $org ) { // The name of the organization stands out.
			$text = str_replace( esc_html( $org ), '<strong data-nt><em>' . esc_html( $org ) . '</em></strong>', $text );
		}
		$name = esc_html( rc_text( $p->post_title ) );
		$link = rc_get( $p->ID, 'link' );
		$role = rc_get( $p->ID, 'role' );
		$pic  = rc_post_pic( $p, 'medium_large' );
		$o   .= '<li><figure>' . ( $pic ? '<img src="' . esc_url( $pic ) . '" alt="">' : rc_photo( $p ) ) . '<div><blockquote><p>' . $text . '</p></blockquote><figcaption><b data-nt>' . ( $link ? '<a href="' . esc_url( $link ) . '" target="_blank" rel="noopener noreferrer">' . $name . '</a>' : $name ) . '</b>' . ( '' !== $role ? '<span>' . esc_html( $role ) . '</span>' : '' ) . '</figcaption></div></figure></li>';
		++$n;
	}
	if ( ! $o ) {
		return '';
	}
	$done = true;
	$b    = function ( $label, $path ) {
		return '<button type="button" aria-label="' . esc_attr( $label ) . '"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . esc_attr( $path ) . '"/></svg></button>';
	};
	return '<div class="rv" role="region" aria-roledescription="carousel" aria-label="' . esc_attr( rc_l( 'reviews' ) ) . '"><ul class="rvt" tabindex="0">' . $o . '</ul>' . ( $n > 1 ? '<div class="ctl">' . $b( rc_l( 'rev_prev' ), 'M15 5l-7 7 7 7' ) . $b( rc_l( 'pause' ), 'M9 6v12M15 6v12' ) . $b( rc_l( 'rev_next' ), 'M9 5l7 7-7 7' ) . '</div>' : '' ) . '</div>';
}
add_shortcode( 'rc_reviews', 'rc_reviews' );

/**
 * The reviews section, above the questions on the pages chosen in the settings.
 *
 * @return string
 */
function rc_reviews_section() {
	$w = rc_set( 'reviews_where' );
	if ( 'off' === $w || ( 'all' !== $w && ! in_array( rc_page_key(), 'home' === $w ? array( 'home' ) : array( 'home', 'training' ), true ) ) ) {
		return '';
	}
	$r = rc_reviews();
	return $r ? '<section class="sec rvs" id="reviews"><div class="in"><h2>' . esc_html( rc_l( 'reviews' ) ) . '</h2>' . $r . '</div></section>' : '';
}

/**
 * Questions, shown above the contact details on the home page. The other pages show only their own content.
 *
 * @return string
 */
function rc_faq_section() {
	if ( '1' !== rc_set( 'faq_on' ) || 'home' !== rc_page_key() ) {
		return '';
	}
	$names = rc_faq_groups();
	$g     = array_fill_keys( array_keys( $names ), '' );
	foreach ( rc_items( 'rc_faq' ) as $q ) {
		$k = rc_get( $q->ID, 'group' );
		if ( isset( $g[ $k ] ) ) {
			$g[ $k ] .= '<details><summary>' . esc_html( rc_text( $q->post_title ) ) . '</summary><div>' . rc_body( $q ) . '</div></details>';
		}
	}
	$g = array_filter( $g );
	if ( ! $g ) {
		return '';
	}
	$on  = 'organization';
	$on  = isset( $g[ $on ] ) ? $on : key( $g );
	$b   = '';
	$o   = '';
	foreach ( $g as $k => $html ) {
		$b .= '<button type="button" data-f="' . esc_attr( $k ) . '" aria-pressed="' . ( $k === $on ? 'true' : 'false' ) . '">' . esc_html( $names[ $k ] ) . '</button>';
		$o .= '<div data-fg="' . esc_attr( $k ) . '"' . ( $k === $on ? '' : ' hidden' ) . '>' . $html . '</div>';
	}
	return '<section class="sec fq" id="faq"><div class="in"><div class="fh"><h2>' . esc_html( rc_l( 'faq' ) ) . '</h2><p class="hint">' . esc_html( rc_l( 'faq_hint' ) ) . '</p><div class="bt" id="fb" role="group" aria-label="' . esc_attr( rc_l( 'faq_subject' ) ) . '">' . $b . '</div></div><div class="fl">' . $o . '</div></div></section>';
}
