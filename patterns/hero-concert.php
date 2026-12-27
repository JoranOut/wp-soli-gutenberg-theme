<?php
/**
 * Title: Hero met concertaankondiging
 * Slug: soli-gutenberg-theme/hero-concert
 * Categories: soli, banner
 * Viewport Width: 1400
 *
 * De concertkaart is soli/next-concert (wp-soli-event-plugin). Zonder plugin of
 * zonder komend concert rendert die niets en blijft een algemene hero over.
 *
 * @package Soli_Gutenberg_Theme
 */

use Soli\GutenbergTheme\Placeholder_Image;

?>
<!-- wp:cover {<?php echo Placeholder_Image::id_attr(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"url":"<?php echo esc_url( Placeholder_Image::src( 'full' ) ); ?>","dimRatio":100,"customGradient":"linear-gradient(120deg,rgba(42,26,51,0.88) 0%,rgba(42,26,51,0.55) 55%,rgba(42,26,51,0.3) 100%)","isUserOverlayColor":true,"minHeight":780,"contentPosition":"bottom left","align":"full","className":"soli-hero","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"80px","bottom":"112px"}}}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left soli-hero" style="padding-top:80px;padding-bottom:112px;min-height:780px">
	<span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:linear-gradient(120deg,rgba(42,26,51,0.88) 0%,rgba(42,26,51,0.55) 55%,rgba(42,26,51,0.3) 100%)"></span>
	<img class="wp-block-cover__image-background <?php echo esc_attr( Placeholder_Image::image_class() ); ?>" alt="" src="<?php echo esc_url( Placeholder_Image::src( 'full' ) ); ?>" data-object-fit="cover"/>
	<div class="wp-block-cover__inner-container">
		<!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"left":"48px"}}}} -->
		<div class="wp-block-columns alignwide are-vertically-aligned-bottom">
			<!-- wp:column {"verticalAlignment":"bottom","width":"58%"} -->
			<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:58%">
				<!-- wp:paragraph {"className":"soli-eyebrow-gold"} -->
				<p class="soli-eyebrow-gold"><?php esc_html_e( 'Muziekvereniging Soli, sinds 1909', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":1,"fontSize":"display","className":"soli-hero-title"} -->
				<h1 class="wp-block-heading soli-hero-title has-display-font-size">Samen muziek<br><em>maken.</em></h1>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"className":"soli-hero-lede","style":{"color":{"text":"#e7e0d2"},"typography":{"fontSize":"var:preset|font-size|large","lineHeight":"1.625"}}} -->
				<p class="soli-hero-lede has-text-color" style="color:#e7e0d2;font-size:var(--wp--preset--font-size--large);line-height:1.625">Een van de grootste en gezelligste muziekverenigingen in de regio. Kom luisteren naar een van onze concerten, of speel zelf mee in Driehuis.</p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-gold-cta"} -->
					<div class="wp-block-button is-style-gold-cta"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/agenda/' ) ); ?>"><?php esc_html_e( 'Bekijk de agenda', 'soli-gutenberg-theme' ); ?></a></div>
					<!-- /wp:button -->

					<!-- wp:button {"textColor":"cream","className":"is-style-outline-maroon","style":{"border":{"color":"var:preset|color|cream"}}} -->
					<div class="wp-block-button is-style-outline-maroon"><a class="wp-block-button__link has-cream-color has-text-color has-border-color wp-element-button" style="border-color:var(--wp--preset--color--cream)" href="<?php echo esc_url( home_url( '/word-lid/' ) ); ?>"><?php esc_html_e( 'Word lid van Soli', 'soli-gutenberg-theme' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column {"verticalAlignment":"bottom"} -->
			<div class="wp-block-column is-vertically-aligned-bottom">
				<!-- wp:soli/next-concert {"eyebrow":"Volgende concert","lead":"Het eerstvolgende concert van Soli. Kom luisteren.","buttonLabel":"Volledige agenda"} /-->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->
	</div>
</div>
<!-- /wp:cover -->
