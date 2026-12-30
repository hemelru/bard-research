<?php
/**
 * Bottom of every page: reviews, questions, contact details, offices and footer links.
 *
 * @package Bard_Research
 */

defined( 'ABSPATH' ) || exit;

echo '</main>';
echo rc_reviews_section(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped where it is built.
echo rc_faq_section(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped where it is built.

$rc_mail    = rc_email();
$rc_head    = rc_set( 'contact_heading' );
$rc_soc     = rc_social( 'contact' );
$rc_offices = rc_offices();
if ( $rc_head || $rc_mail || $rc_soc || $rc_offices ) :
	?>
<section class="con sec" id="contact"><div class="in">
<span class="lf" role="img" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"></span>
	<?php if ( $rc_head || $rc_mail || $rc_soc ) : ?>
<div>
		<?php if ( $rc_head ) : ?>
<h2><?php echo esc_html( $rc_head ); ?></h2>
		<?php endif; ?>
		<?php if ( $rc_mail ) : ?>
<a class="mail" href="<?php echo esc_url( 'mailto:' . $rc_mail ); ?>"><?php echo esc_html( $rc_mail ); ?></a>
		<?php endif; ?>
		<?php if ( $rc_soc ) : ?>
<div class="soc" data-nt>
			<?php
			foreach ( $rc_soc as $rc_s ) {
				echo '<a href="' . esc_url( $rc_s['url'] ) . '"' . rc_new_tab( $rc_s['url'] ) . '>' . rc_icon( $rc_s['icon'] ) . esc_html( $rc_s['name'] ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rc_new_tab and rc_icon return fixed or escaped markup.
			}
			?>
</div>
		<?php endif; ?>
</div>
	<?php endif; ?>
	<?php if ( $rc_offices ) : ?>
<div class="ofs">
		<?php foreach ( $rc_offices as $rc_o ) : ?>
<div>
		<?php if ( ! empty( $rc_o['name'] ) ) : ?>
<h3><?php echo esc_html( $rc_o['name'] ); ?></h3>
		<?php endif; ?>
		<?php if ( ! empty( $rc_o['address'] ) || ! empty( $rc_o['phone'] ) ) : ?>
<p><?php echo nl2br( esc_html( trim( ( isset( $rc_o['address'] ) ? $rc_o['address'] : '' ) . "\n" . ( isset( $rc_o['phone'] ) ? $rc_o['phone'] : '' ) ) ) ); ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $rc_o['wa'] ) && rc_whatsapp() ) : ?>
<p data-nt><a href="<?php echo esc_url( rc_whatsapp() ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp <?php echo esc_html( rc_set( 'whatsapp' ) ); ?></a></p>
		<?php endif; ?>
</div>
		<?php endforeach; ?>
</div>
	<?php endif; ?>
</div></section>
<?php endif; ?>
<?php echo rc_visits(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped where it is built. ?>
<footer class="ft dark"><div class="in">
<?php
echo rc_menu( 'footer' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rc_menu escapes every part.
foreach ( rc_social( 'footer' ) as $rc_s ) {
	echo '<a href="' . esc_url( $rc_s['url'] ) . '"' . rc_new_tab( $rc_s['url'] ) . '>' . esc_html( $rc_s['name'] ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rc_new_tab returns fixed markup.
}
$rc_copy = str_replace( '{year}', wp_date( 'Y' ), (string) rc_set( 'copyright' ) );
if ( '' !== trim( $rc_copy ) ) {
	echo '<p>' . wp_kses_post( $rc_copy ) . '</p>';
}
?>
</div></footer>
<?php wp_footer(); ?>
</body></html>
