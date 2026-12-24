<?php
/**
 * Variant: Harmonie orkest voor herintreders
 *
 * Voor volwassenen die jaren geleden speelden en twijfelen of ze weer willen beginnen. Gebruik het Groepspagina-sjabloon.
 *
 * @package Soli_Gutenberg_Theme
 */

$soli_herintreder_cta = array(
	'buttonText'  => 'Speel een keer mee →',
	'dialogTitle' => 'Een keer meespelen met de harmonie',
	'to'          => 'harmonie@soli.nl',
	'subject'     => 'Ik wil een keer meespelen',
	'body'        => "Beste Helen,\n\nIk speelde vroeger en wil graag een keer meespelen met het harmonieorkest.\n\nNaam:\nInstrument:\nHoe lang geleden gespeeld:\nDiploma (als je het nog weet):\n\nMet vriendelijke groet,",
);
$soli_cta_json = wp_json_encode( $soli_herintreder_cta );

?>
<!-- wp:soli/featured-image {"lock":{"move":true,"remove":true}} /-->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide">
	<!-- wp:column {"className":"soli-fb-main"} -->
	<div class="wp-block-column soli-fb-main">
		<!-- wp:paragraph {"className":"soli-eyebrow"} -->
		<p class="soli-eyebrow">Weer beginnen</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"xx-large"} -->
		<h2 class="wp-block-heading has-xx-large-font-size">Lang niet gespeeld? Je bent echt niet de enige.</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"soli-page-lede"} -->
		<p class="soli-page-lede">Veel muzikanten in de harmonie hebben ook een paar jaar stilgelegen. Voor school, werk, kinderen of een verhuizing. En toch zitten ze nu weer elke dinsdag in het orkest.</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p>Het mooie is: wat je ooit geleerd hebt, ben je niet kwijt. Je lip, je vingers en je gehoor komen sneller terug dan je denkt, zeker als je met anderen speelt. Kom dus gerust eerst een keer kijken en meespelen. Je zit nergens aan vast.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"330px","className":"soli-fb-aside"} -->
	<div class="wp-block-column soli-fb-aside" style="flex-basis:330px">
		<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group is-style-soli-panel">
			<!-- wp:heading {"style":{"typography":{"fontSize":"22px"}}} -->
			<h2 class="wp-block-heading" style="font-size:22px">Proefrepetitie in het kort</h2>
			<!-- /wp:heading -->

			<!-- wp:group {"className":"soli-fact-list","layout":{"type":"default"},"style":{"spacing":{"blockGap":"1rem"}}} -->
			<div class="wp-block-group soli-fact-list">
				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label">Wanneer</p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">elke dinsdag, 19.30-22.00 uur</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label">Waar</p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><a href="/vereniging/muziekcentrum/">Soli Muziekcentrum, Driehuis</a></p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label">Neem mee</p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">je instrument, als je er een hebt</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label">Aanspreekpunt</p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">Helen van Wolferen<br><a href="mailto:harmonie@soli.nl">harmonie@soli.nl</a></p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:soli/email-cta <?php echo $soli_cta_json; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:group {"align":"full","backgroundColor":"maroon","textColor":"white","layout":{"type":"constrained"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}}} -->
<div class="wp-block-group alignfull has-white-color has-maroon-background-color has-text-color has-background has-link-color" style="margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--30)">
	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%">
			<!-- wp:paragraph {"className":"soli-eyebrow-gold"} -->
			<p class="soli-eyebrow-gold">Gezocht</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"textColor":"white","fontSize":"xx-large"} -->
			<h2 class="wp-block-heading has-white-color has-text-color has-xx-large-font-size">Speelde je vroeger trombone, hoorn of trompet?</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"large"} -->
			<p class="has-large-font-size">Dan zitten we echt op je te wachten. In de kopersectie is plek, en een extra stem hoor je meteen terug in het orkest. Andere blazers en slagwerkers zijn natuurlijk ook welkom.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%">
			<!-- wp:list {"className":"soli-tag-list","style":{"typography":{"fontSize":"18px"}}} -->
			<ul style="font-size:18px" class="wp-block-list soli-tag-list">
				<!-- wp:list-item --><li>Trombone</li><!-- /wp:list-item -->
				<!-- wp:list-item --><li>Hoorn</li><!-- /wp:list-item -->
				<!-- wp:list-item --><li>Trompet</li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->

			<!-- wp:paragraph {"fontSize":"small","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
			<p class="has-small-font-size" style="margin-top:var(--wp--preset--spacing--30)">Geen instrument meer in huis? Bij Soli krijg je er een in bruikleen, als hij voorradig is.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--60)">
	<!-- wp:group {"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"soli-eyebrow"} -->
		<p class="soli-eyebrow">Stap voor stap</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"xx-large"} -->
		<h2 class="wp-block-heading has-xx-large-font-size">Zo gaat je eerste dinsdag</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"textColor":"muted"} -->
		<p class="has-muted-color has-text-color">Geen auditie, geen test. Je speelt gewoon een avond mee en kijkt hoe het voelt.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30","top":"var:preset|spacing|30"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-soli-card","backgroundColor":"paper","layout":{"type":"default"},"style":{"dimensions":{"minHeight":"100%"},"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-card has-paper-background-color has-background" style="min-height:100%">
				<!-- wp:paragraph {"textColor":"gold","fontFamily":"display","style":{"typography":{"fontSize":"56px","lineHeight":"1"}}} -->
				<p class="has-gold-color has-text-color has-display-font-family" style="font-size:56px;line-height:1">1</p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"20px"}}} -->
				<h3 class="wp-block-heading" style="font-size:20px">Je stuurt Helen een mailtje</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">Zeg welk instrument je speelt en hoe lang het geleden is. Meer hoeft niet.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-soli-card","backgroundColor":"paper","layout":{"type":"default"},"style":{"dimensions":{"minHeight":"100%"},"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-card has-paper-background-color has-background" style="min-height:100%">
				<!-- wp:paragraph {"textColor":"gold","fontFamily":"display","style":{"typography":{"fontSize":"56px","lineHeight":"1"}}} -->
				<p class="has-gold-color has-text-color has-display-font-family" style="font-size:56px;line-height:1">2</p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"20px"}}} -->
				<h3 class="wp-block-heading" style="font-size:20px">Jullie kiezen een dinsdag</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">Helen laat weten welke avond goed uitkomt en of er een instrument voor je klaarligt. [controleren: krijgt een nieuweling de partijen vooraf?]</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-soli-card","backgroundColor":"paper","layout":{"type":"default"},"style":{"dimensions":{"minHeight":"100%"},"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-card has-paper-background-color has-background" style="min-height:100%">
				<!-- wp:paragraph {"textColor":"gold","fontFamily":"display","style":{"typography":{"fontSize":"56px","lineHeight":"1"}}} -->
				<p class="has-gold-color has-text-color has-display-font-family" style="font-size:56px;line-height:1">3</p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"20px"}}} -->
				<h3 class="wp-block-heading" style="font-size:20px">Je schuift aan in je sectie</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">Kom iets voor half acht, dan word je voorgesteld en zoek je rustig je plek. Speel mee wat lukt. Niemand verwacht dat alles de eerste avond meteen goed gaat.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-soli-card","backgroundColor":"paper","layout":{"type":"default"},"style":{"dimensions":{"minHeight":"100%"},"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-card has-paper-background-color has-background" style="min-height:100%">
				<!-- wp:paragraph {"textColor":"gold","fontFamily":"display","style":{"typography":{"fontSize":"56px","lineHeight":"1"}}} -->
				<p class="has-gold-color has-text-color has-display-font-family" style="font-size:56px;line-height:1">4</p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"20px"}}} -->
				<h3 class="wp-block-heading" style="font-size:20px">Daarna kies jij</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">Smaakt het naar meer? Dan regelen we samen het lidmaatschap. Nog twijfels? Kom gerust nog een keer.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--60)">
	<!-- wp:column {"width":"38%"} -->
	<div class="wp-block-column" style="flex-basis:38%">
		<!-- wp:paragraph {"className":"soli-eyebrow"} -->
		<p class="soli-eyebrow">Twijfels</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"xx-large"} -->
		<h2 class="wp-block-heading has-xx-large-font-size">Wat herintreders ons vaak vragen</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"textColor":"muted"} -->
		<p class="has-muted-color has-text-color">Staat je vraag er niet bij? Mail Helen op <a href="mailto:harmonie@soli.nl">harmonie@soli.nl</a>. Geen vraag is te klein.</p>
		<!-- /wp:paragraph -->

		<!-- wp:quote {"className":"is-style-soli-quote","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
		<blockquote class="wp-block-quote is-style-soli-quote" style="margin-top:var(--wp--preset--spacing--40)">
			<!-- wp:paragraph -->
			<p>[citaat van een lid dat na jaren weer is gaan spelen]</p>
			<!-- /wp:paragraph -->
			<cite>[naam lid, instrument]</cite>
		</blockquote>
		<!-- /wp:quote -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"62%"} -->
	<div class="wp-block-column" style="flex-basis:62%">
		<!-- wp:group {"className":"soli-details","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
		<div class="wp-block-group soli-details">
			<!-- wp:details {"showContent":true} -->
			<details class="wp-block-details" open><summary>Is mijn niveau wel goed genoeg?</summary>
				<!-- wp:paragraph -->
				<p>De harmonie speelt op het niveau van een HaFaBra B-diploma of iets wat daarmee vergelijkbaar is. Had je dat vroeger, of speelde je in een orkest van dat niveau? Dan kom je er meestal snel weer in. Weet je het niet zeker, speel dan een keer mee. Na één avond weet je het allebei.</p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->

			<!-- wp:details -->
			<details class="wp-block-details"><summary>Ik ben behoorlijk roestig. Is dat erg?</summary>
				<!-- wp:paragraph -->
				<p>Nee. Iedereen die na een pauze terugkomt, moet even inkomen. Wil je eerst wat bijspijkeren, dan kun je bij Soli muziekles nemen bij een vakdocent, ook als volwassene.</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><a href="/vereniging/muzieklessen/">Bekijk de muzieklessen →</a></p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->

			<!-- wp:details -->
			<details class="wp-block-details"><summary>En als het B-niveau (nog) te hoog is?</summary>
				<!-- wp:paragraph -->
				<p>Dan is er bij Soli nog steeds een plek voor je. Het Klein Orkest speelt op een rustiger niveau. Begin je eigenlijk weer bij nul, dan is de volwassenen opstapklas een fijne start. Overstappen naar de harmonie kan later altijd nog.</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><a href="/orkesten-en-groepen/klein-orkest/">Klein Orkest →</a>  <a href="/orkesten-en-groepen/volwassenen-opstapklas/">Volwassenen opstapklas →</a></p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->

			<!-- wp:details -->
			<details class="wp-block-details"><summary>Moet ik een eigen instrument hebben?</summary>
				<!-- wp:paragraph -->
				<p>Nee. Soli geeft instrumenten in bruikleen, als het instrument voorradig is. Zo hoef je niet eerst een duur instrument te kopen om te kijken of het je bevalt.</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><a href="/vereniging/instrumenten/">Meer over instrumenten →</a></p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->

			<!-- wp:details -->
			<details class="wp-block-details"><summary>Wat kost het?</summary>
				<!-- wp:paragraph -->
				<p>Meespelen op een proefavond kost [controleren: niets?]. Word je lid, dan betaal je een maandelijkse contributie. De bedragen staan op de pagina over lidmaatschap.</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><a href="/vereniging/lidmaatschap/#contributie">Contributie bekijken →</a></p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->

			<!-- wp:details -->
			<details class="wp-block-details"><summary>Pas ik er wel tussen?</summary>
				<!-- wp:paragraph -->
				<p>Soli is een vereniging van zo'n 200 leden, en gezelligheid hoort er net zo bij als de muziek. Je wordt niet als gast behandeld, maar als nieuwe muzikant in de sectie.</p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->

			<!-- wp:details -->
			<details class="wp-block-details"><summary>Ik woon hier net. Waar moet ik zijn?</summary>
				<!-- wp:paragraph -->
				<p>We repeteren in het Soli Muziekcentrum in Driehuis. Een muziekvereniging is trouwens een snelle manier om mensen in je nieuwe woonplaats te leren kennen.</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><a href="/vereniging/muziekcentrum/">Route naar het Muziekcentrum →</a></p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--60)">
	<!-- wp:group {"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"soli-eyebrow"} -->
		<p class="soli-eyebrow">Waar je voor terugkomt</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"xx-large"} -->
		<h2 class="wp-block-heading has-xx-large-font-size">Een jaar met de harmonie</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"textColor":"muted"} -->
		<p class="has-muted-color has-text-color">Van klassiek tot pop- en filmmuziek, onder leiding van dirigent Vincent van den Bijlaard. Elk seizoen heeft vaste momenten om naartoe te werken.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60","top":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
			<div class="wp-block-group">
				<!-- wp:group {"className":"soli-reason","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.25rem"}}} -->
				<div class="wp-block-group soli-reason">
					<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"20px"}}} --><h3 class="wp-block-heading" style="font-size:20px">Voorjaarsconcert</h3><!-- /wp:heading -->
					<!-- wp:paragraph {"fontSize":"small"} --><p class="has-small-font-size">Het grote concert van Soli in het voorjaar.</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"soli-reason","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.25rem"}}} -->
				<div class="wp-block-group soli-reason">
					<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"20px"}}} --><h3 class="wp-block-heading" style="font-size:20px">VG-concert</h3><!-- /wp:heading -->
					<!-- wp:paragraph {"fontSize":"small"} --><p class="has-small-font-size">Meestal in het najaar.</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"soli-reason","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.25rem"}}} -->
				<div class="wp-block-group soli-reason">
					<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"20px"}}} --><h3 class="wp-block-heading" style="font-size:20px">Kerstconcert op 26 december</h3><!-- /wp:heading -->
					<!-- wp:paragraph {"fontSize":"small"} --><p class="has-small-font-size">Samen met het opleidingsorkest, op tweede kerstdag.</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"soli-reason","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.25rem"}}} -->
				<div class="wp-block-group soli-reason">
					<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"20px"}}} --><h3 class="wp-block-heading" style="font-size:20px">Seizoensafsluiting</h3><!-- /wp:heading -->
					<!-- wp:paragraph {"fontSize":"small"} --><p class="has-small-font-size">Concerten bij De Luchte en De Roos en Beek, voor de zomer begint.</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:paragraph {"fontSize":"small","textColor":"muted"} -->
				<p class="has-muted-color has-text-color has-small-font-size">De harmonie speelt in de 1e divisie en doet af en toe mee aan een concours. Ook dan geldt: je groeit er vanzelf in mee.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:embed {"url":"https://www.youtube.com/watch?v=5it8rQ8PrdQ","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
			<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://www.youtube.com/watch?v=5it8rQ8PrdQ
</div><figcaption class="wp-element-caption">Zo klinkt het op dinsdag: de harmonie speelt One O'Clock Jump.</figcaption></figure>
			<!-- /wp:embed -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"is-style-soli-card soli-card-ink","backgroundColor":"ink","textColor":"cream","layout":{"type":"constrained","contentSize":"640px"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group alignwide is-style-soli-card soli-card-ink has-cream-color has-ink-background-color has-text-color has-background" style="margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:paragraph {"align":"center","className":"soli-eyebrow-gold"} -->
	<p class="has-text-align-center soli-eyebrow-gold">Dinsdag 19.30 uur</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textAlign":"center","textColor":"white","fontSize":"xx-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color has-xx-large-font-size">Haal je instrument maar weer van zolder</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
	<p class="has-text-align-center has-large-font-size">Eén mailtje naar Helen is genoeg. Zij spreekt een avond met je af en zorgt dat je weet waar je moet zijn.</p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-group">
		<!-- wp:soli/email-cta <?php echo $soli_cta_json; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:paragraph {"align":"center","fontSize":"small"} -->
	<p class="has-text-align-center has-small-font-size">Of mail zelf: <a href="mailto:harmonie@soli.nl">harmonie@soli.nl</a></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
