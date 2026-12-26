<?php
/**
 * Title: Veelgestelde vragen (verwijzing)
 * Slug: soli-gutenberg-theme/faq-teaser
 * Categories: soli, call-to-action
 * Keywords: faq, veelgestelde vragen, vragen, link
 * Description: Kort blok met een knop naar de pagina Veelgestelde vragen.
 *
 * @package Soli_Gutenberg_Theme
 */

?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"sand","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}}} -->
<section class="wp-block-group alignfull has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":2,"fontSize":"xx-large"} -->
			<h2 class="wp-block-heading has-xx-large-font-size">Veelgestelde vragen</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>Instrument lenen, contributie, afmelden of declareren? Zoek het antwoord op onze vragenpagina.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons"><!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/veelgestelde-vragen/' ) ); ?>">Naar de veelgestelde vragen →</a></div>
		<!-- /wp:button --></div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
