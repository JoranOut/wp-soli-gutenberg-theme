<?php
/**
 * Groepspagina: Bigband
 *
 * Volledige inhoud voor de Bigband-pagina (tekst, setlist met opnames om af te spelen, oproep voor trompet en trombone, zijbalk met praktische info, contact en agenda). Gebruik het Groepspagina-sjabloon.
 *
 * @package Soli_Gutenberg_Theme
 */

$soli_bb_cta = array(
	'buttonText'  => __( 'Kom eens langs', 'soli-gutenberg-theme' ),
	'dialogTitle' => __( 'Meespelen met de bigband', 'soli-gutenberg-theme' ),
	'to'          => 'bigband@soli.nl',
	'subject'     => __( 'Meespelen Bigband Soli', 'soli-gutenberg-theme' ),
	'body'        => __(
		"Beste Marjolein,\n\nGraag kom ik een keer langs bij de bigband.\n\nNaam:\nInstrument:\nErvaring:\n\nMet vriendelijke groet,",
		'soli-gutenberg-theme'
	),
);

// Concert of 1 November 2026, the latest recording with the whole setlist. Swap in media library files via the block once they are uploaded.
$soli_bb_recording = 'https://sad.soli.nl/opnamen/bigband/20261101%20BB%20Solicentrum/';
$soli_bb_tracks    = array(
	array( '08%20Skyfall.mp3', 'Skyfall', 'James Bond' ),
	array( '03%20Love%20boat%20theme.mp3', 'Love Boat', '' ),
	array( '05%20I%20wanna%20be%20like%20you.mp3', 'I Wanna Be Like You', 'Jungle Book' ),
	array( '06%20Feeling%20good.mp3', 'Feeling Good', '' ),
	array( '01%20Hawaii%205-0.mp3', 'Hawaii Five-O', '' ),
);
?>
<!-- wp:soli/featured-image {"lock":{"move":true,"remove":true}} /-->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide">
	<!-- wp:column {"className":"soli-fb-main"} -->
	<div class="wp-block-column soli-fb-main">
		<!-- wp:paragraph {"className":"soli-page-lede"} -->
		<p class="soli-page-lede"><?php esc_html_e( 'De bigband, onder leiding van Daniël Follmann, repeteert op woensdag in de even weken van 20.00 tot 22.30 uur in het Soli Muziekcentrum (naast station Driehuis).', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Vorig jaar vierden we ons 10-jarig jubileum met een spetterend concert, samen met andere jubilerende onderdelen van Soli. Een mijlpaal waar we met veel plezier op terugkijken.', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p><?php
		printf(
			/* translators: %s: the new genres in the repertoire, rendered in bold. */
			esc_html__( 'Dit jaar voegden we %s toe aan ons repertoire. Het programma zit vol herkenbare melodieën en swingende arrangementen. Muziek die zowel het publiek als de muzikanten volop laat genieten.', 'soli-gutenberg-theme' ),
			'<strong>' . esc_html__( 'film-, tv- en musicalmuziek', 'soli-gutenberg-theme' ) . '</strong>'
		);
		?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Daarbij mogen we ons gelukkig prijzen met onze vaste zangeres Suzanne van Dam, die met haar warme stem onze optredens extra kleur geeft.', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'De afgelopen jaren stond de bigband op diverse podia, waaronder het Havenfestival, de Summer Park Sessions en de Christmas Castle Fair. Ook dit jaar staan er weer mooie optredens op de agenda.', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"className":"soli-fact-label","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
		<h2 class="wp-block-heading soli-fact-label" style="margin-top:var(--wp--preset--spacing--40)"><?php esc_html_e( 'Gespeeld op', 'soli-gutenberg-theme' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:list {"className":"soli-tag-list"} -->
		<ul class="wp-block-list soli-tag-list">
			<!-- wp:list-item -->
			<li>Havenfestival</li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li>Summer Park Sessions</li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li>Christmas Castle Fair</li>
			<!-- /wp:list-item -->
		</ul>
		<!-- /wp:list -->

		<!-- wp:group {"className":"is-style-soli-panel soli-setlist","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
		<div class="wp-block-group is-style-soli-panel soli-setlist" style="margin-top:var(--wp--preset--spacing--50)">
			<!-- wp:heading {"style":{"typography":{"fontSize":"var:preset|font-size|x-large"}}} -->
			<h2 class="wp-block-heading" style="font-size:var(--wp--preset--font-size--x-large)"><?php esc_html_e( 'Zo spelen we onder andere', 'soli-gutenberg-theme' ); ?></h2>
			<!-- /wp:heading -->

			<?php foreach ( $soli_bb_tracks as $soli_bb_track ) : ?>
			<!-- wp:soli/audio <?php echo wp_json_encode( array_filter( array( 'url' => $soli_bb_recording . $soli_bb_track[0], 'title' => $soli_bb_track[1], 'caption' => $soli_bb_track[2] ) ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_json_encode returns valid JSON for the block comment. ?> /-->
			<?php endforeach; ?>

			<!-- wp:paragraph {"className":"soli-fact-note"} -->
			<p class="soli-fact-note"><?php esc_html_e( 'Live opgenomen op 1 november 2026 in het Soli Muziekcentrum.', 'soli-gutenberg-theme' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"anchor":"bigband-meespelen","className":"is-style-soli-card","backgroundColor":"paper","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
		<div id="bigband-meespelen" class="wp-block-group is-style-soli-card has-paper-background-color has-background" style="margin-top:var(--wp--preset--spacing--50)">
			<!-- wp:paragraph {"className":"soli-eyebrow"} -->
			<p class="soli-eyebrow"><?php esc_html_e( 'Meespelen?', 'soli-gutenberg-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php
			printf(
				/* translators: %s: the instruments the bigband is looking for, rendered in bold. */
				esc_html__( 'We hebben plaats voor %s. Ben jij een enthousiaste muzikant en lijkt het je leuk om deel uit te maken van een gezellige, ambitieuze bigband? Dan maken we graag kennis met je.', 'soli-gutenberg-theme' ),
				'<strong>' . esc_html__( 'een 1e trompettist en een trombonist', 'soli-gutenberg-theme' ) . '</strong>'
			);
			?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php esc_html_e( 'Wil je de sfeer eens proeven? Kom gerust een keer langs bij een repetitie, en laat het Marjolein even weten.', 'soli-gutenberg-theme' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"textColor":"maroon","fontSize":"large","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
		<p class="has-maroon-color has-text-color has-large-font-size" style="margin-top:var(--wp--preset--spacing--50)"><strong><?php esc_html_e( 'Samen muziek maken, plezier hebben en het publiek laten genieten: dát is Bigband Soli.', 'soli-gutenberg-theme' ); ?></strong></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"330px","className":"soli-fb-aside"} -->
	<div class="wp-block-column soli-fb-aside" style="flex-basis:330px">
		<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
		<div class="wp-block-group">
			<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-panel">
				<!-- wp:heading {"style":{"typography":{"fontSize":"var:preset|font-size|x-large"}}} -->
				<h2 class="wp-block-heading" style="font-size:var(--wp--preset--font-size--x-large)"><?php esc_html_e( 'Praktisch', 'soli-gutenberg-theme' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:group {"className":"soli-fact-list","layout":{"type":"default"},"style":{"spacing":{"blockGap":"1rem"}}} -->
				<div class="wp-block-group soli-fact-list">
					<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
					<div class="wp-block-group soli-fact">
						<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Dirigent', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">Daniël Follmann</p><!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->

					<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
					<div class="wp-block-group soli-fact">
						<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Zangeres', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">Suzanne van Dam</p><!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->

					<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
					<div class="wp-block-group soli-fact">
						<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Repetitie', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><?php esc_html_e( 'woensdag in de even weken, 20.00-22.30 uur, Soli Muziekcentrum', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->

					<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
					<div class="wp-block-group soli-fact">
						<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Repertoire', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><?php esc_html_e( 'swing, film-, tv- en musicalmuziek', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-panel">
				<!-- wp:heading {"style":{"typography":{"fontSize":"var:preset|font-size|x-large"}}} -->
				<h2 class="wp-block-heading" style="font-size:var(--wp--preset--font-size--x-large)"><?php esc_html_e( 'Meespelen & contact', 'soli-gutenberg-theme' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Contactpersoon', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">Marjolein van Giessen<br><a href="mailto:bigband@soli.nl">bigband@soli.nl</a></p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:soli/email-cta <?php echo wp_json_encode( $soli_bb_cta ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_json_encode returns valid, escaped JSON for the block comment. ?> /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-panel">
				<!-- wp:heading {"style":{"typography":{"fontSize":"var:preset|font-size|x-large"}}} -->
				<h2 class="wp-block-heading" style="font-size:var(--wp--preset--font-size--x-large)"><?php esc_html_e( 'Hoor ons live', 'soli-gutenberg-theme' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php esc_html_e( 'Benieuwd waar we te horen zijn? Kijk dan in de Soli-agenda voor de actuele speeldata.', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-outline-maroon"} -->
					<div class="wp-block-button is-style-outline-maroon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/agenda/' ) ); ?>"><?php esc_html_e( 'Naar de agenda', 'soli-gutenberg-theme' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
