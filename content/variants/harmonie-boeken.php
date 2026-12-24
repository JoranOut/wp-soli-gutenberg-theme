<?php
/**
 * Variant Harmonie orkest: boeken
 *
 * Harmoniepagina voor organisatoren die het orkest willen boeken: kerngegevens, gelegenheden, programma's, locatie-eisen en drie stappen naar een aanvraag. Gebruik het Groepspagina-sjabloon. Waarden tussen [haken] zijn nog in te vullen.
 *
 * @package Soli_Gutenberg_Theme
 */

$soli_hb_cta = array(
	'buttonText'  => 'Vraag de harmonie aan →',
	'dialogTitle' => 'Optreden harmonie aanvragen',
	'to'          => 'secretariaat@soli.nl',
	'subject'     => 'Aanvraag optreden harmonieorkest Soli',
	'body'        => "Beste Soli,\n\nGraag boeken we het harmonieorkest.\n\nGelegenheid:\nDatum en tijd:\nLocatie (binnen of buiten):\nProgramma (ceremonieel, lichte muziek, kerst of concert):\nGewenste speelduur:\nContactpersoon en telefoon:\n\nMet vriendelijke groet,",
);

$soli_hb_facts = array(
	array( 'Bezetting', '[aantal] muzikanten', 'Volledige harmonie met dirigent' ),
	array( 'Speelruimte', '[m² invullen]', 'Binnen en buiten' ),
	array( 'Vooraf boeken', '[termijn invullen]', 'Rond 4 mei, Koningsdag en kerst graag eerder' ),
	array( 'Kosten', 'Op aanvraag', '[prijsindicatie invullen]' ),
);

$soli_hb_occasions = array(
	'Herdenking 4 mei',
	'Koningsdag',
	'Gemeentelijke plechtigheden',
	'Openingen en jubilea',
	'Zorginstellingen',
	'Kerkdiensten en kerstvieringen',
	'Bedrijfsevenementen',
	'Festivals en braderieën',
);

$soli_hb_sets = array(
	array( 'Ceremonieel', 'Herdenking en plechtigheid', 'Ingetogen en waardig, met signalen en koralen waar de ceremonie om vraagt.', '[repertoirevoorbeelden invullen]' ),
	array( 'Lichte muziek', 'Pop, film en swing', 'Bekende melodieën voor een feestelijk publiek, van filmmuziek tot One O\'Clock Jump.', '[repertoirevoorbeelden invullen]' ),
	array( 'Kerst', 'Kerstprogramma', 'Gekozen uit het repertoire van ons eigen kerstconcert op tweede kerstdag.', '[repertoirevoorbeelden invullen]' ),
	array( 'Concert', 'Volledig concert', 'Het orkest speelt in de 1e divisie harmonie. Stevig genoeg als hoofdprogramma.', '[repertoirevoorbeelden invullen]' ),
);

$soli_hb_needs = array(
	array( 'Ruimte', '[afmetingen speelvlak invullen]' ),
	array( 'Stoelen', '[aantal en soort invullen]' ),
	array( 'Buiten', '[afspraak bij regen of kou invullen]' ),
	array( 'Stroom', '[nodig of niet invullen]' ),
	array( 'Opbouw', '[minuten opbouw en afbouw invullen]' ),
	array( 'Vervoer', '[laden, lossen en parkeren invullen]' ),
);

$soli_hb_steps = array(
	array( '1', 'Stuur uw aanvraag', 'Mail het secretariaat met datum, locatie en gelegenheid. Het voorbeeldbericht hieronder helpt u op weg.' ),
	array( '2', 'Wij stemmen af', 'We kijken of het orkest beschikbaar is en kiezen samen een programma en speelduur.' ),
	array( '3', 'Bevestiging', 'U ontvangt een bevestiging met de praktische afspraken. Daarna hoeft u alleen nog de ruimte klaar te zetten.' ),
);
?>
<!-- wp:soli/featured-image {"lock":{"move":true,"remove":true}} /-->

<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"-1.5rem"},"padding":{"top":"1px"}}}} -->
<div class="wp-block-group" style="margin-top:-1.5rem;padding-top:1px">
<!-- wp:columns {"className":"soli-ticket-strip soli-video-ticket"} -->
<div class="wp-block-columns soli-ticket-strip soli-video-ticket">
<?php foreach ( $soli_hb_facts as $soli_hb_fact ) : ?>
	<!-- wp:column {"className":"soli-fact"} -->
	<div class="wp-block-column soli-fact">
		<!-- wp:paragraph {"className":"soli-fact-label"} -->
		<p class="soli-fact-label"><?php echo esc_html( $soli_hb_fact[0] ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"soli-fact-value"} -->
		<p class="soli-fact-value"><?php echo esc_html( $soli_hb_fact[1] ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"soli-fact-note"} -->
		<p class="soli-fact-note"><?php echo esc_html( $soli_hb_fact[2] ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center" style="margin-top:var(--wp--preset--spacing--50)">
	<!-- wp:column {"verticalAlignment":"center","width":"62%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:62%">
		<!-- wp:paragraph {"className":"soli-page-lede"} -->
		<p class="soli-page-lede">Het harmonieorkest van Soli speelt bij herdenkingen, openingen, vieringen en concerten in Velsen en omstreken. Eén e-mail aan het secretariaat is genoeg om te vragen of uw datum kan.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center"} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<!-- wp:soli/email-cta <?php echo wp_json_encode( $soli_hb_cta ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> /-->

		<!-- wp:paragraph {"fontSize":"small","textColor":"muted"} -->
		<p class="has-muted-color has-text-color has-small-font-size">Of mail direct naar <a href="mailto:secretariaat@soli.nl">secretariaat@soli.nl</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:group {"tagName":"section","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group" style="margin-top:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"className":"soli-eyebrow"} -->
	<p class="soli-eyebrow">Geschikt voor</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading -->
	<h2 class="wp-block-heading">Waar u ons kunt laten spelen</h2>
	<!-- /wp:heading -->

	<!-- wp:list {"className":"soli-tag-list"} -->
	<ul class="wp-block-list soli-tag-list">
	<?php foreach ( $soli_hb_occasions as $soli_hb_occasion ) : ?>
		<!-- wp:list-item -->
		<li><?php echo esc_html( $soli_hb_occasion ); ?></li>
		<!-- /wp:list-item -->
	<?php endforeach; ?>
	</ul>
	<!-- /wp:list -->

	<!-- wp:paragraph {"fontSize":"small","textColor":"muted"} -->
	<p class="has-muted-color has-text-color has-small-font-size">Binnen of buiten: elk seizoen sluiten we af met buitenconcerten bij De Luchte en De Roos en Beek.</p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group" style="margin-top:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"className":"soli-eyebrow"} -->
	<p class="soli-eyebrow">Wat we spelen</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading -->
	<h2 class="wp-block-heading">Vier programma's als vertrekpunt</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"soli-lead"} -->
	<p class="soli-lead">Kies wat bij uw gelegenheid past. Lengte en volgorde stemmen we samen af.</p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"layout":{"type":"grid","minimumColumnWidth":"14rem"},"style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40)">
	<?php foreach ( $soli_hb_sets as $soli_hb_set ) : ?>
		<!-- wp:group {"className":"is-style-soli-card","backgroundColor":"white","layout":{"type":"default"},"style":{"border":{"top":{"color":"var:preset|color|gold","width":"3px"}},"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group is-style-soli-card has-white-background-color has-background" style="border-top-color:var(--wp--preset--color--gold);border-top-width:3px">
			<!-- wp:paragraph {"className":"soli-eyebrow"} -->
			<p class="soli-eyebrow"><?php echo esc_html( $soli_hb_set[0] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} -->
			<h3 class="wp-block-heading" style="font-size:22px"><?php echo esc_html( $soli_hb_set[1] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php echo esc_html( $soli_hb_set[2] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"soli-fact-note"} -->
			<p class="soli-fact-note">Bijvoorbeeld: <?php echo esc_html( $soli_hb_set[3] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group" style="margin-top:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"className":"soli-eyebrow"} -->
	<p class="soli-eyebrow">Wie u boekt</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading -->
	<h2 class="wp-block-heading">Hoor eerst hoe we klinken</h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":{"left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--40)">
		<!-- wp:column {"width":"60%"} -->
		<div class="wp-block-column" style="flex-basis:60%">
			<!-- wp:embed {"url":"https://www.youtube.com/watch?v=5it8rQ8PrdQ","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
			<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://www.youtube.com/watch?v=5it8rQ8PrdQ
</div><figcaption class="wp-element-caption">Soli Harmonie speelt One O'Clock Jump.</figcaption></figure>
			<!-- /wp:embed -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-panel">
				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} -->
				<h3 class="wp-block-heading" style="font-size:22px">Het orkest</h3>
				<!-- /wp:heading -->

				<!-- wp:group {"className":"soli-fact-list","layout":{"type":"default"},"style":{"spacing":{"blockGap":"1rem"}}} -->
				<div class="wp-block-group soli-fact-list">
				<?php
				foreach ( array(
					array( 'Dirigent', 'Vincent van den Bijlaard' ),
					array( 'Niveau', '1e divisie harmonie, concours onder meer in Zutphen (2020)' ),
					array( 'Vereniging', 'Soli Driehuis, sinds 1909, zo\'n 200 leden' ),
					array( 'Vaste momenten', 'Voorjaarsconcert, najaarsconcert en kerstconcert op 26 december' ),
				) as $soli_hb_row ) :
					?>
					<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
					<div class="wp-block-group soli-fact">
						<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php echo esc_html( $soli_hb_row[0] ); ?></p><!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><?php echo esc_html( $soli_hb_row[1] ); ?></p><!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				<?php endforeach; ?>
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

<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--60)">
	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:group {"className":"soli-program-card","layout":{"type":"default"}} -->
		<div class="wp-block-group soli-program-card">
			<!-- wp:heading -->
			<h2 class="wp-block-heading">Wat we van u nodig hebben</h2>
			<!-- /wp:heading -->

			<?php foreach ( $soli_hb_needs as $soli_hb_need ) : ?>
			<!-- wp:paragraph {"className":"soli-program-rows__item"} -->
			<p class="soli-program-rows__item"><strong><?php echo esc_html( $soli_hb_need[0] ); ?></strong> <?php echo esc_html( $soli_hb_need[1] ); ?></p>
			<!-- /wp:paragraph -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:paragraph {"className":"soli-eyebrow"} -->
		<p class="soli-eyebrow">Zo boekt u</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading">In drie stappen geregeld</h2>
		<!-- /wp:heading -->

		<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"top":"var:preset|spacing|40"}}}} -->
		<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40)">
		<?php foreach ( $soli_hb_steps as $soli_hb_step ) : ?>
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
			<div class="wp-block-group">
				<!-- wp:group {"layout":{"type":"default"},"style":{"layout":{"selfStretch":"fixed","flexSize":"2.5rem"}}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"textColor":"gold","fontFamily":"display","style":{"typography":{"fontSize":"44px","lineHeight":"1"}}} -->
					<p class="has-gold-color has-text-color has-display-font-family" style="font-size:44px;line-height:1"><?php echo esc_html( $soli_hb_step[0] ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.35rem"},"layout":{"selfStretch":"fixed","flexSize":"calc(100% - 3.5rem)"}}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"20px"}}} -->
					<h3 class="wp-block-heading" style="font-size:20px"><?php echo esc_html( $soli_hb_step[1] ); ?></h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"fontSize":"small"} -->
					<p class="has-small-font-size"><?php echo esc_html( $soli_hb_step[2] ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		<?php endforeach; ?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:group {"className":"is-style-soli-card soli-card-ink","backgroundColor":"ink","textColor":"cream","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group is-style-soli-card soli-card-ink has-ink-background-color has-cream-color has-text-color has-background" style="margin-top:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"className":"soli-eyebrow-gold"} -->
	<p class="soli-eyebrow-gold">Datum in gedachten?</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textColor":"white"} -->
	<h2 class="wp-block-heading has-white-color has-text-color">Leg uw datum voor aan het secretariaat</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"fontSize":"small"} -->
	<p class="has-small-font-size">Een kleinere bezetting is soms genoeg, zoals een ensemble of het Marsorkest. Op <a href="<?php echo esc_url( home_url( '/vereniging/pr-boekingen/' ) ); ?>">PR en Boekingen</a> ziet u alle groepen die u kunt boeken. Een vraag over het orkest zelf? Mail Helen van Wolferen via <a href="mailto:harmonie@soli.nl">harmonie@soli.nl</a>.</p>
	<!-- /wp:paragraph -->

	<!-- wp:soli/email-cta <?php echo wp_json_encode( $soli_hb_cta ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> /-->
</div>
<!-- /wp:group -->
