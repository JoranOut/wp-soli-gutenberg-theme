<?php
/**
 * Title: Agenda-teaser
 * Slug: soli-gutenberg-theme/home-agenda-teaser
 * Categories: soli
 * Description: “Binnenkort in de agenda” met de eerstvolgende activiteiten uit wp-soli-event-plugin.
 *
 * Zonder de plugin rendert soli/event-view-list niets; .soli-event-section
 * verbergt dan de hele band (zie assets/css/soli.css).
 *
 * @package Soli_Gutenberg_Theme
 */

?>
<!-- wp:group {"tagName":"section","className":"soli-event-section","backgroundColor":"paper","layout":{"type":"constrained"},"align":"full","style":{"spacing":{"padding":{"top":"80px","bottom":"80px"}},"border":{"top":{"color":"var:preset|color|line","width":"1px","style":"solid"},"bottom":{"color":"var:preset|color|line","width":"1px","style":"solid"}}}} -->
<section class="wp-block-group alignfull soli-event-section has-paper-background-color has-background" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:80px;padding-bottom:80px">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"3rem"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"36%"} -->
		<div class="wp-block-column" style="flex-basis:36%">
			<!-- wp:heading -->
			<h2 class="wp-block-heading">Binnenkort in de agenda.</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"soli-lead"} -->
			<p class="soli-lead">Repetities, concerten en muzikale momenten. Bekijk wat er de komende weken op het programma staat.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/agenda/' ) ); ?>"><?php esc_html_e( 'Volledige agenda →', 'soli-gutenberg-theme' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:soli/event-view-list {"events_per_page":5} /-->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
