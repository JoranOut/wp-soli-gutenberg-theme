<?php
/**
 * Title: Snel naar (taken, vragen, Portaal, Muzitheek)
 * Slug: soli-gutenberg-theme/leden-links
 * Categories: soli
 * Keywords: taken, vrijwilligers, faq, veelgestelde vragen, portaal, muzitheek, bladmuziek, leden, links
 * Description: Zandkleurige band met vier links voor leden: Vrijwilligerstaken, Veelgestelde vragen, Portaal en Muzitheek.
 *
 * @package Soli_Gutenberg_Theme
 */

?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"sand","anchor":"mijn-taken","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}}} -->
<section id="mijn-taken" class="wp-block-group alignfull has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60","top":"var:preset|spacing|30"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"34%"} -->
		<div class="wp-block-column" style="flex-basis:34%">
			<!-- wp:heading {"level":2,"fontSize":"xx-large"} -->
			<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Snel naar', 'soli-gutenberg-theme' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Een taak oppakken, een vraag opzoeken, je gegevens bijwerken of je bladmuziek downloaden.', 'soli-gutenberg-theme' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"66%"} -->
		<div class="wp-block-column" style="flex-basis:66%">
			<!-- wp:list {"className":"soli-member-links"} -->
			<ul class="wp-block-list soli-member-links">
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/vrijwilligerstaken/' ) ); ?>"><span class="soli-member-links-label"><?php esc_html_e( 'Taken', 'soli-gutenberg-theme' ); ?></span><span class="soli-member-links-desc"><?php esc_html_e( 'Van schoonmaakteam tot bestuur: welke vrijwilligerstaak past bij je?', 'soli-gutenberg-theme' ); ?></span><span class="soli-member-links-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/veelgestelde-vragen/' ) ); ?>"><span class="soli-member-links-label"><?php esc_html_e( 'Veelgestelde vragen', 'soli-gutenberg-theme' ); ?></span><span class="soli-member-links-desc"><?php esc_html_e( 'Instrument lenen, contributie, afmelden of declareren.', 'soli-gutenberg-theme' ); ?></span><span class="soli-member-links-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="https://portaal.soli.nl"><span class="soli-member-links-label"><?php esc_html_e( 'Portaal', 'soli-gutenberg-theme' ); ?></span><span class="soli-member-links-desc"><?php esc_html_e( 'Je gegevens en je wachtwoord, op portaal.soli.nl.', 'soli-gutenberg-theme' ); ?></span><span class="soli-member-links-arrow" aria-hidden="true">↗</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="https://muzitheek.soli.nl"><span class="soli-member-links-label"><?php esc_html_e( 'Muzitheek', 'soli-gutenberg-theme' ); ?></span><span class="soli-member-links-desc"><?php esc_html_e( 'Bladmuziek voor je orkest en instrument, op muzitheek.soli.nl.', 'soli-gutenberg-theme' ); ?></span><span class="soli-member-links-arrow" aria-hidden="true">↗</span></a></li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
