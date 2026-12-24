<?php
/**
 * Mijn Soli
 *
 * Ledenpagina, alleen voor ingelogde leden (`members_only` in de manifest). Alle persoonlijke inhoud komt uit plugin-blokken: groepen en agenda uit wp-soli-event-plugin, mededelingen uit wp-soli-mededelingen-plugin, taken uit wp-soli-taken-plugin en de FAQ uit wp-soli-faq-plugin. Gebruik het paginacanvas-sjabloon.
 *
 * @package Soli_Gutenberg_Theme
 */

?>
<!-- wp:group {"tagName":"section","gradient":"maroon-fade","align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} -->
<section class="wp-block-group alignfull has-white-color has-maroon-fade-gradient-background has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:group {"align":"wide","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"soli-mp-hi"} -->
		<p class="soli-mp-hi"><?php esc_html_e( 'Voor leden', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":1,"textColor":"white","style":{"typography":{"fontSize":"clamp(30px, 4vw, 46px)","lineHeight":"1"}}} -->
		<h1 class="wp-block-heading has-white-color has-text-color" style="font-size:clamp(30px, 4vw, 46px);line-height:1"><?php esc_html_e( 'Welkom op Mijn Soli', 'soli-gutenberg-theme' ); ?></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Je groepen, de mededelingen, de taken en de agenda op één plek.', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"wide","className":"soli-quicklinks","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap"},"fontSize":"small","fontFamily":"sans"} -->
	<div class="wp-block-group alignwide soli-quicklinks has-sans-font-family has-small-font-size" style="margin-top:var(--wp--preset--spacing--40)">
		<!-- wp:paragraph {"className":"soli-ic soli-ic-link"} --><p class="soli-ic soli-ic-link"><a href="#mededelingen"><?php esc_html_e( 'Mededelingen', 'soli-gutenberg-theme' ); ?></a></p><!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"soli-ic soli-ic-link"} --><p class="soli-ic soli-ic-link"><a href="#mijn-taken"><?php esc_html_e( 'Taken', 'soli-gutenberg-theme' ); ?></a></p><!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"soli-ic soli-ic-link"} --><p class="soli-ic soli-ic-link"><a href="#mijn-agenda"><?php esc_html_e( 'Agenda', 'soli-gutenberg-theme' ); ?></a></p><!-- /wp:paragraph -->
		<!-- wp:loginout /-->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60","top":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"62%"} -->
		<div class="wp-block-column" style="flex-basis:62%">
			<!-- wp:group {"anchor":"mededelingen","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
			<div id="mededelingen" class="wp-block-group">
				<!-- wp:heading {"level":2,"fontSize":"xx-large"} -->
				<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Mededelingen', 'soli-gutenberg-theme' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:soli/post-search {"postType":"soli_mededeling","label":"Zoeken in mededelingen","placeholder":"Zoek een mededeling…"} /-->

				<!-- wp:query {"query":{"perPage":5,"pages":0,"offset":0,"postType":"soli_mededeling","order":"desc","orderBy":"date","inherit":false},"namespace":"soli-mededelingen/mededelingen-loop"} -->
				<div class="wp-block-query">
					<!-- wp:post-template {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
						<!-- wp:group {"className":"is-style-soli-card soli-mp-mini","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
						<div class="wp-block-group is-style-soli-card soli-mp-mini">
							<!-- wp:post-date {"format":"j F Y","fontSize":"small"} /-->

							<!-- wp:post-title {"isLink":true,"level":3,"style":{"typography":{"fontSize":"20px","lineHeight":"1.2"}}} /-->

							<!-- wp:post-excerpt {"moreText":"Lees meer →","excerptLength":30,"fontSize":"small"} /-->
						</div>
						<!-- /wp:group -->
					<!-- /wp:post-template -->

					<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
						<!-- wp:query-pagination-previous {"label":"Nieuwere"} /-->

						<!-- wp:query-pagination-next {"label":"Oudere"} /-->
					<!-- /wp:query-pagination -->

					<!-- wp:query-no-results -->
						<!-- wp:paragraph -->
						<p><?php esc_html_e( 'Geen mededelingen gevonden.', 'soli-gutenberg-theme' ); ?></p>
						<!-- /wp:paragraph -->
					<!-- /wp:query-no-results -->
				</div>
				<!-- /wp:query -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
			<div class="wp-block-group">
				<!-- wp:soli/my-groups {"title":"Mijn groepen"} /-->

				<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
				<div class="wp-block-group is-style-soli-panel">
					<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"22px"}}} -->
					<h2 class="wp-block-heading" style="font-size:22px"><?php esc_html_e( 'Documenten', 'soli-gutenberg-theme' ); ?></h2>
					<!-- /wp:heading -->

					<!-- wp:list {"className":"soli-index-list"} -->
					<ul class="wp-block-list soli-index-list">
						<!-- wp:list-item --><li><a href="https://www.soli.nl/wp-content/uploads/Versie-1.3-Huishoudelijk-Reglement-12-6-2022.pdf"><span class="soli-index-label"><?php esc_html_e( 'Huishoudelijk reglement (pdf)', 'soli-gutenberg-theme' ); ?></span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
						<!-- wp:list-item --><li><a href="https://www.soli.nl/wp-content/uploads/Informatieboek-Soli-2021.pdf"><span class="soli-index-label"><?php esc_html_e( 'Informatieboekje Soli (pdf)', 'soli-gutenberg-theme' ); ?></span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
					</ul>
					<!-- /wp:list -->

					<!-- wp:paragraph {"fontSize":"small"} -->
					<p class="has-small-font-size"><?php esc_html_e( 'De statuten en het vijfjarenplan vraag je op bij het secretariaat:', 'soli-gutenberg-theme' ); ?> <a href="mailto:secretariaat@soli.nl">secretariaat@soli.nl</a></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"is-style-soli-card","backgroundColor":"paper","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
				<div class="wp-block-group is-style-soli-card has-paper-background-color has-background">
					<!-- wp:paragraph {"className":"soli-eyebrow"} -->
					<p class="soli-eyebrow"><?php esc_html_e( 'Vertrouwenspersonen', 'soli-gutenberg-theme' ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"22px"}}} -->
					<h2 class="wp-block-heading" style="font-size:22px"><?php esc_html_e( 'Even praten?', 'soli-gutenberg-theme' ); ?></h2>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"fontSize":"small"} -->
					<p class="has-small-font-size"><?php esc_html_e( 'Is er iets dat je in vertrouwen wilt delen, of wil je gewoon even praten? Neem contact op met een van onze vertrouwenspersonen.', 'soli-gutenberg-theme' ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
					<div class="wp-block-group soli-fact">
						<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Onze vertrouwenspersonen', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">Annemieke Wieleman<br><a href="mailto:awieleman@gmail.com">awieleman@gmail.com</a></p><!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">Rian Schelvis<br><a href="mailto:rianschelvis@gmail.com">rianschelvis@gmail.com</a></p><!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->

					<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
					<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Meer over hoe Soli zorgt voor een veilige omgeving lees je op', 'soli-gutenberg-theme' ); ?> <a href="<?php echo esc_url( home_url( '/vereniging/in-veilige-handen/' ) ); ?>"><?php esc_html_e( 'In veilige handen', 'soli-gutenberg-theme' ); ?></a>.</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"sand","anchor":"mijn-taken","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}}} -->
<section id="mijn-taken" class="wp-block-group alignfull has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:group {"align":"wide","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:heading {"level":2,"fontSize":"xx-large"} -->
		<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Taken', 'soli-gutenberg-theme' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Wie doet wat bij Soli? Zoek een taak en zie bij wie je terechtkunt.', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:soli-taken/taken-index {"align":"wide"} /-->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"mijn-agenda","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}}} -->
<section id="mijn-agenda" class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60","top":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"62%"} -->
		<div class="wp-block-column" style="flex-basis:62%">
			<!-- wp:heading {"level":2,"fontSize":"xx-large"} -->
			<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Agenda', 'soli-gutenberg-theme' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:soli/event-view-list {"events_per_page":5,"show_navigation":true} /-->

			<!-- wp:paragraph {"className":"soli-lees-meer"} -->
			<p class="soli-lees-meer"><a href="<?php echo esc_url( home_url( '/agenda/' ) ); ?>"><?php esc_html_e( 'Hele agenda →', 'soli-gutenberg-theme' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:soli/calendar-subscribe /-->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"sand","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}}} -->
<section class="wp-block-group alignfull has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:heading {"level":2,"fontSize":"xx-large"} -->
	<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Veelgestelde vragen', 'soli-gutenberg-theme' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:soli-faq/search /-->
</section>
<!-- /wp:group -->
