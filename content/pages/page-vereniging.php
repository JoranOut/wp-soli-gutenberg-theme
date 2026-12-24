<?php
/**
 * Verenigingspagina
 *
 * Startinhoud voor de verenigingspagina: intro, waarom lid worden en linkraster naar onderliggende pagina's. Gebruik het paginacanvas-sjabloon.
 * Neemt sinds 2026-12-14 ook de inhoud van /vereniging/vereniging/ (soli.nl pagina 8724, "Over de vereniging") over.
 *
 * @package Soli_Gutenberg_Theme
 */

use Soli\GutenbergTheme\Placeholder_Image;

?>
<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60)">
	<!-- wp:heading {"level":1,"fontSize":"huge","className":"soli-page-title"} -->
	<h1 class="wp-block-heading has-huge-font-size soli-page-title">Vereniging</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"soli-page-lede"} -->
	<p class="soli-page-lede">Muziekvereniging Soli bestaat uit zo&rsquo;n 200 enthousiaste leden van jong tot oud. De vereniging is in 1909 opgericht in Driehuis en is altijd een belangrijke culturele factor in de omgeving geweest.</p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50"}}}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50)">
	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:paragraph -->
			<p>Goed muziekonderwijs staat voorop bij Soli. Maar ook gezelligheid is belangrijk, en zelfredzaamheid. Soli heeft een eigen verenigingsgebouw, en kan daardoor veel activiteiten ontplooien. Indrukwekkend zijn de uitgebreide muziekbibliotheek en de spiegelzaal waar balletschool Jolein en het eigen TwirlTeam oefenen. Dat het gebouw er goed bij staat, danken we aan de Beheercommissie.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/word-lid/' ) ); ?>"><?php esc_html_e( 'Waarom lid worden →', 'soli-gutenberg-theme' ); ?></a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-outline-maroon"} -->
				<div class="wp-block-button is-style-outline-maroon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/vereniging/muziekcentrum/' ) ); ?>"><?php esc_html_e( 'Muziekcentrum', 'soli-gutenberg-theme' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:image {<?php echo Placeholder_Image::id_attr(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"sizeSlug":"large","className":"soli-card-media"} -->
			<figure class="wp-block-image size-large soli-card-media"><img src="<?php echo esc_url( Placeholder_Image::src() ); ?>" alt="<?php esc_attr_e( 'Groepsfoto van Muziekvereniging Soli voor de muziektent', 'soli-gutenberg-theme' ); ?>"<?php echo Placeholder_Image::class_attr(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:heading -->
		<h2 class="wp-block-heading">Bekijk de onderliggende pagina's.</h2>
		<!-- /wp:heading -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-outline-maroon"} -->
			<div class="wp-block-button is-style-outline-maroon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact →', 'soli-gutenberg-theme' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"wide","layout":{"type":"grid","minimumColumnWidth":"26rem"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--40)">
		<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group is-style-soli-panel">
			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} --><h3 class="wp-block-heading" style="font-size:22px">Vereniging</h3><!-- /wp:heading -->
			<!-- wp:list {"className":"soli-index-list"} -->
			<ul class="wp-block-list soli-index-list">
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/vereniging/bestuur/' ) ); ?>"><span class="soli-index-label">Bestuur</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/vereniging/eregalerij/' ) ); ?>"><span class="soli-index-label">Eregalerij</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/vereniging/muziekcentrum/' ) ); ?>"><span class="soli-index-label">Muziekcentrum</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group is-style-soli-panel">
			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} --><h3 class="wp-block-heading" style="font-size:22px">In veilige handen</h3><!-- /wp:heading -->
			<!-- wp:paragraph {"className":"soli-index-intro","fontSize":"small"} --><p class="soli-index-intro has-small-font-size">Eind 2013 is er binnen Muziekvereniging Soli een werkgroep gevormd vanuit een Algemene Ledenvergadering. Die zorgt ervoor dat leden, vrijwilligers, medewerkers en bezoekers van Soli in veilige handen zijn.</p><!-- /wp:paragraph -->
			<!-- wp:list {"className":"soli-index-list"} -->
			<ul class="wp-block-list soli-index-list">
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/vereniging/in-veilige-handen/' ) ); ?>"><span class="soli-index-label">Vertrouwenspersonen &amp; gedragscode</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/vereniging/in-veilige-handen/#omgangsregels' ) ); ?>"><span class="soli-index-label">Omgangsregels</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/vereniging/in-veilige-handen/#meldprotocol' ) ); ?>"><span class="soli-index-label">Meldprotocol & brochures</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group is-style-soli-panel">
			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} --><h3 class="wp-block-heading" style="font-size:22px">Leden</h3><!-- /wp:heading -->
			<!-- wp:paragraph {"className":"soli-index-intro","fontSize":"small"} --><p class="soli-index-intro has-small-font-size">Soli kent een groot ledenbestand met zo&rsquo;n 200 leden. Op onderstaande pagina's staan de diensten die wij onze leden bieden, van het Jeugd Activiteiten Team tot de uitleen van instrumenten.</p><!-- /wp:paragraph -->
			<!-- wp:list {"className":"soli-index-list"} -->
			<ul class="wp-block-list soli-index-list">
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/vereniging/leden/' ) ); ?>"><span class="soli-index-label">Voor leden</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/vereniging/instrumenten/' ) ); ?>"><span class="soli-index-label">Instrumenten</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/vereniging/jat/' ) ); ?>"><span class="soli-index-label">JAT</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/vereniging/lidmaatschap/' ) ); ?>"><span class="soli-index-label">Lidmaatschap</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/vereniging/muzieklessen/' ) ); ?>"><span class="soli-index-label">Muzieklessen</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>"><span class="soli-index-label">Privacyreglement</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/mijn-pagina/' ) ); ?>"><span class="soli-index-label">Mijn Soli</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group is-style-soli-panel">
			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} --><h3 class="wp-block-heading" style="font-size:22px">Overig</h3><!-- /wp:heading -->
			<!-- wp:list {"className":"soli-index-list"} -->
			<ul class="wp-block-list soli-index-list">
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/vereniging/muziek-op-schoot/' ) ); ?>"><span class="soli-index-label">Muziek op Schoot</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/vereniging/pr-en-boekingen/' ) ); ?>"><span class="soli-index-label">PR en Boekingen</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/orkesten-en-groepen/vacatures/' ) ); ?>"><span class="soli-index-label">Gezocht: vrijwilligers &amp; muzikanten</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/vereniging/overig/project-meer-muziek-in-de-klas/' ) ); ?>"><span class="soli-index-label">Meer muziek in de klas</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/vereniging/vrienden-van-soli/' ) ); ?>"><span class="soli-index-label">Vrienden van Soli</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/steun/' ) ); ?>"><span class="soli-index-label">Steun Soli</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/vereniging/overig/' ) ); ?>"><span class="soli-index-label">Alles onder Overig</span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
