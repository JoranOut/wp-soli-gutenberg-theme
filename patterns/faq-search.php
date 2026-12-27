<?php
/**
 * Title: Veelgestelde vragen (zoeken)
 * Slug: soli-gutenberg-theme/faq-search
 * Categories: soli
 * Keywords: faq, veelgestelde vragen, zoeken, vragen
 * Description: Zoekveld met alle veelgestelde vragen per onderwerp, acht per pagina met het hele antwoord, en een mailknop voor een vraag die er niet tussen staat. Vereist wp-soli-faq-plugin.
 *
 * @package Soli_Gutenberg_Theme
 */

?>
<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:soli-faq/search {"perPage":8,"showAnswer":true,"showUpdated":false,"showReadMore":false,"align":"wide"} /-->

	<!-- wp:group {"align":"wide","backgroundColor":"paper","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"},"style":{"border":{"radius":"16px"},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group alignwide has-paper-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
		<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"var:preset|font-size|x-large"}}} -->
			<h2 class="wp-block-heading" style="font-size:var(--wp--preset--font-size--x-large)">Staat je vraag er niet tussen?</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>Mail het secretariaat. Wij sturen je vraag door naar wie het antwoord weet.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons"><!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:secretariaat@soli.nl?subject=Vraag%20aan%20Soli">Stel je vraag</a></div>
		<!-- /wp:button --></div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
