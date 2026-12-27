<?php
/**
 * Groepspagina: TwirlTeam
 *
 * Volledige inhoud voor de TwirlTeam-pagina (tekst, video en zijbalk met contactgegevens). Gebruik het Groepspagina-sjabloon.
 *
 * @package Soli_Gutenberg_Theme
 */

use Soli\GutenbergTheme\Dino_Image;

?>
<!-- wp:soli/featured-image {"lock":{"move":true,"remove":true}} /-->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide">
	<!-- wp:column {"className":"soli-fb-main"} -->
	<div class="wp-block-column soli-fb-main">
		<!-- wp:paragraph {"className":"soli-page-lede"} -->
		<p class="soli-page-lede">TwirlTeamSoli doet aan dancetwirl</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p>Dancetwirl is een showsport waarbij gymnastiek- en dansoefeningen op ritmische muziek worden gecombineerd met bewegingen van een baton (stok). Met de baton doe je verschillende twirls (draaien) of andere tricks. Dat maakt het dansen soms best lastig, maar het geeft ook een extra uitdaging om zo met het team een show te maken.</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p>Voor de variatie maken we ook regelmatig gebruik van pompoms, vlaggen en andere attributen.</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"var:preset|font-size|x-large"}}} -->
		<h3 class="wp-block-heading" style="font-size:var(--wp--preset--font-size--x-large)">Onze groep heeft door het jaar heen diverse optredens.</h3>
		<!-- /wp:heading -->

		<!-- wp:list -->
		<ul class="wp-block-list">
			<!-- wp:list-item --><li><strong>Eigen shows</strong>: de teams maken elk jaar een show op, door het team zelf gekozen, mechanische muziek. Daarnaast werken de teams ook samen aan een show. Hiermee treden we als zelfstandige groep op.</li><!-- /wp:list-item -->
			<!-- wp:list-item --><li><strong>Shows op livemuziek</strong>: op de muziek van de verschillende orkesten van Soli maken we elk jaar een show, die we uitvoeren tijdens het voorjaarsconcert en zo mogelijk ook andere concerten.</li><!-- /wp:list-item -->
			<!-- wp:list-item --><li><strong>Marsoptredens</strong>: TwirlTeamSoli is ook onderdeel van het marsorkest. We zijn daarbij het zo gezegde visitekaartje en lopen dan voor het orkest uit, terwijl we kleine showtjes doen. Het marsorkest treedt enkele keren per jaar op.</li><!-- /wp:list-item -->
		</ul>
		<!-- /wp:list -->

		<!-- wp:paragraph -->
		<p>TwirlTeamSoli staat onder leiding van instructrice Wendy van Gijlswijk en Saskia Haan. Saskia is tevens contactpersoon van de groep binnen muziekvereniging Soli.</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"var:preset|font-size|x-large"}}} -->
		<h3 class="wp-block-heading" style="font-size:var(--wp--preset--font-size--x-large)">Woensdagavond = trainingsavond</h3>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p>We trainen elke woensdagavond van 18.30 uur tot 19.30 uur/18.45 uur tot 20.00 uur, afhankelijk van in elk team je zit.</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p>Tijdens de trainingen dragen we sportkleding, d.w.z. een trainingsbroek, een t-shirt en gympen. Verder zit ons haar in een staart en hebben we, voor de veiligheid, geen sierraden om. Tijdens onze optredens zorgen we er natuurlijk voor dat we er tiptop uitzien, met mooie jurkjes, verzorgde haren en hier en daar wat glitters.</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p>Dancetwirl is lekker afwisselend en dus echt iets voor jou.</p>
		<!-- /wp:paragraph -->

		<!-- wp:embed {"url":"https://www.youtube.com/watch?v=8rFRkSQCYh8","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
		<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://www.youtube.com/watch?v=8rFRkSQCYh8
</div><figcaption class="wp-element-caption"><?php esc_html_e( "Het A-team danst I Love Rock 'n Roll.", 'soli-gutenberg-theme' ); ?></figcaption></figure>
		<!-- /wp:embed -->

		<!-- wp:embed {"url":"https://www.youtube.com/watch?v=rX9UwrMJSCg","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
		<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://www.youtube.com/watch?v=rX9UwrMJSCg
</div></figure>
		<!-- /wp:embed -->

		<!-- wp:group {"className":"is-style-soli-kids","backgroundColor":"paper","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}}} -->
		<div class="wp-block-group is-style-soli-kids has-paper-background-color has-background" style="margin-top:var(--wp--preset--spacing--70)">
			<!-- wp:paragraph {"className":"soli-eyebrow"} -->
			<p class="soli-eyebrow"><?php esc_html_e( 'Enthousiast geworden?', 'soli-gutenberg-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php
			printf(
				/* translators: %s: "De eerste 4 lessen zijn gratis" rendered in bold. */
				esc_html__( 'Kom dan een keertje kijken en meedoen. Iedereen vanaf 7 jaar is van harte welkom. %s.', 'soli-gutenberg-theme' ),
				'<strong>' . esc_html__( 'De eerste 4 lessen zijn gratis', 'soli-gutenberg-theme' ) . '</strong>'
			);
			?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php esc_html_e( 'Wilt u nog meer informatie? Mail dan naar', 'soli-gutenberg-theme' ); ?> <a href="mailto:twirlteamsoli@gmail.com">twirlteamsoli@gmail.com</a>. <?php esc_html_e( 'Kijk voor actueel nieuws en foto’s ook op onze facebooksite.', 'soli-gutenberg-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<?php echo Dino_Image::block( 'twirl', '', 'soli-dino-peek' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped inside. ?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"330px","className":"soli-fb-aside"} -->
	<div class="wp-block-column soli-fb-aside" style="flex-basis:330px">
		<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
		<div class="wp-block-group">
			<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-panel">
				<!-- wp:heading {"style":{"typography":{"fontSize":"22px"}}} -->
				<h2 class="wp-block-heading" style="font-size:22px"><?php esc_html_e( 'Praktisch', 'soli-gutenberg-theme' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:group {"className":"soli-fact-list","layout":{"type":"default"},"style":{"spacing":{"blockGap":"1rem"}}} -->
				<div class="wp-block-group soli-fact-list">
					<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
					<div class="wp-block-group soli-fact">
						<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Leiding', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">Wendy van Gijlswijk &amp; Saskia Haan</p><!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->

					<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
					<div class="wp-block-group soli-fact">
						<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Training', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><?php esc_html_e( 'woensdag 18.30-19.30 of 18.45-20.00 uur (per team)', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->

					<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
					<div class="wp-block-group soli-fact">
						<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Voor wie', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><?php esc_html_e( 'iedereen vanaf 7 jaar; eerste 4 lessen gratis', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-panel">
				<!-- wp:heading {"style":{"typography":{"fontSize":"22px"}}} -->
				<h2 class="wp-block-heading" style="font-size:22px"><?php esc_html_e( 'Meedoen & contact', 'soli-gutenberg-theme' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Contactpersoon', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">Saskia Haan<br><a href="mailto:twirlteamsoli@gmail.com">twirlteamsoli@gmail.com</a></p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

<?php
			$soli_tt_cta = array(
				'buttonText'  => __( 'Kom gratis proeflessen doen', 'soli-gutenberg-theme' ),
				'dialogTitle' => __( 'Proeflessen TwirlTeam', 'soli-gutenberg-theme' ),
				'to'          => 'twirlteamsoli@gmail.com',
				'subject'     => __( 'Proeflessen TwirlTeam', 'soli-gutenberg-theme' ),
				'body'        => __(
					"Beste TwirlTeam,\n\nGraag kom ik (of komt mijn kind) een keertje kijken en meedoen.\n\nNaam:\nLeeftijd:\n\nMet vriendelijke groet,",
					'soli-gutenberg-theme'
				),
			);
			?>
				<!-- wp:soli/email-cta <?php echo wp_json_encode( $soli_tt_cta ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_json_encode returns valid, escaped JSON for the block comment. ?> /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
