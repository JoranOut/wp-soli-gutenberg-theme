<?php
/**
 * Variant: Harmonie orkest voor het concertpubliek
 *
 * Voor luisteraars uit IJmuiden, Driehuis en Velsen: wanneer en waar speelt de harmonie,
 * hoe klinkt het, wat kost het en hoe kom je er. Meespelen staat alleen als korte noot onderaan.
 * Gebruik het Groepspagina-sjabloon.
 *
 * @package Soli_Gutenberg_Theme
 */

$soli_pub_term     = get_term_by( 'slug', 'harmonie-orkest', 'category' );
$soli_pub_cat_id   = $soli_pub_term ? (int) $soli_pub_term->term_id : 0;
$soli_pub_next     = array(
	'eyebrow'      => 'Eerstvolgend concert van de harmonie',
	'lead'         => 'Kom luisteren. Bij het concert in de agenda staan de tijd, de plek en of je een kaartje nodig hebt.',
	'buttonLabel'  => 'Alle concerten →',
	'agendaUrl'    => '/agenda/',
	'onlyConcerts' => true,
	'categoryId'   => $soli_pub_cat_id,
);
$soli_pub_subscribe = array(
	'heading'           => 'Mis geen concert van de harmonie',
	'description'       => 'Zet de concerten van de harmonie in je eigen agenda. Nieuwe data verschijnen er dan vanzelf in.',
	'defaultCategories' => array( 'harmonie-orkest' ),
);
?>
<!-- wp:soli/featured-image {"lock":{"move":true,"remove":true}} /-->

<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center">
	<!-- wp:column {"verticalAlignment":"center","width":"56%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:56%">
		<!-- wp:paragraph {"className":"soli-eyebrow"} -->
		<p class="soli-eyebrow">Kom luisteren</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"xx-large"} -->
		<h2 class="wp-block-heading has-xx-large-font-size">Een groot orkest, <em>vlak bij huis.</em></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"soli-page-lede"} -->
		<p class="soli-page-lede">Blazers, slagwerk en een volle zaal. De harmonie van Soli speelt klassiek, pop- en filmmuziek, gewoon in de buurt.</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p>Je hoeft niets van muziek te weten om te genieten. Neem je buren, je kinderen of je opa mee.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
		<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#harmonie-concerten">Wanneer kan ik komen?</a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-outline-maroon"} -->
			<div class="wp-block-button is-style-outline-maroon"><a class="wp-block-button__link wp-element-button" href="#harmonie-luisteren">Eerst even luisteren</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center","width":"44%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%">
		<!-- wp:group {"className":"soli-event-section","layout":{"type":"default"}} -->
		<div class="wp-block-group soli-event-section">
			<!-- wp:soli/next-concert <?php echo wp_json_encode( $soli_pub_next ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","className":"soli-ticket-strip","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide soli-ticket-strip" style="margin-top:var(--wp--preset--spacing--60)">
	<!-- wp:column {"className":"soli-fact"} -->
	<div class="wp-block-column soli-fact">
		<!-- wp:paragraph {"className":"soli-fact-label"} -->
		<p class="soli-fact-label">Waar</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"soli-fact-value"} -->
		<p class="soli-fact-value">Muziekcentrum</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"soli-fact-note"} -->
		<p class="soli-fact-note">Kerkpad 83, Santpoort-Noord, en soms op locatie</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"className":"soli-fact"} -->
	<div class="wp-block-column soli-fact">
		<!-- wp:paragraph {"className":"soli-fact-label"} -->
		<p class="soli-fact-label">Muziek</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"soli-fact-value"} -->
		<p class="soli-fact-value">Klassiek, pop en film</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"soli-fact-note"} -->
		<p class="soli-fact-note">Bekende melodieën en concourswerken</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"className":"soli-fact"} -->
	<div class="wp-block-column soli-fact">
		<!-- wp:paragraph {"className":"soli-fact-label"} -->
		<p class="soli-fact-label">Toegang</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"soli-fact-value"} -->
		<p class="soli-fact-value">[gratis / prijs invullen]</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"soli-fact-note"} -->
		<p class="soli-fact-note">Staat bij elk concert in de agenda</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"className":"soli-fact"} -->
	<div class="wp-block-column soli-fact">
		<!-- wp:paragraph {"className":"soli-fact-label"} -->
		<p class="soli-fact-label">Niveau</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"soli-fact-value"} -->
		<p class="soli-fact-value">1e divisie</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"soli-fact-note"} -->
		<p class="soli-fact-note">o.l.v. Vincent van den Bijlaard</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:group {"tagName":"section","anchor":"harmonie-concerten","align":"wide","className":"soli-event-section","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|40"}}} -->
<section id="harmonie-concerten" class="wp-block-group alignwide soli-event-section" style="margin-top:var(--wp--preset--spacing--70)">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column {"width":"34%"} -->
		<div class="wp-block-column" style="flex-basis:34%">
			<!-- wp:paragraph {"className":"soli-eyebrow"} -->
			<p class="soli-eyebrow">Agenda</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"fontSize":"x-large"} -->
			<h2 class="wp-block-heading has-x-large-font-size">Binnenkort te horen</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color">De eerstvolgende concerten van Soli. De harmonie staat er vaak bij, soms samen met andere groepen van de vereniging.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-outline-maroon"} -->
				<div class="wp-block-button is-style-outline-maroon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/agenda/' ) ); ?>">Volledige agenda →</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"66%"} -->
		<div class="wp-block-column" style="flex-basis:66%">
			<!-- wp:soli/event-view-list {"events_per_page":5,"only_concerts":true} /-->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:soli/calendar-subscribe <?php echo wp_json_encode( $soli_pub_subscribe ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> /-->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"harmonie-luisteren","align":"full","className":"soli-video-stage","backgroundColor":"ink","textColor":"cream","layout":{"type":"constrained"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|70"},"padding":{"bottom":"var:preset|spacing|60"}}}} -->
<section id="harmonie-luisteren" class="wp-block-group alignfull soli-video-stage has-cream-color has-ink-background-color has-text-color has-background" style="margin-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"verticalAlignment":"bottom","className":"soli-video-stage-head"} -->
	<div class="wp-block-columns are-vertically-aligned-bottom soli-video-stage-head">
		<!-- wp:column {"verticalAlignment":"bottom"} -->
		<div class="wp-block-column is-vertically-aligned-bottom">
			<!-- wp:paragraph {"className":"soli-eyebrow-gold"} -->
			<p class="soli-eyebrow-gold">Zo klinkt het</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"textColor":"white","fontSize":"xx-large"} -->
			<h2 class="wp-block-heading has-white-color has-text-color has-xx-large-font-size">Druk op play, <em>zet het harder.</em></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"bottom","width":"40%"} -->
		<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:40%">
			<!-- wp:paragraph {"className":"soli-video-lede"} -->
			<p class="soli-video-lede">De harmonie swingt ook. Hier speelt het orkest One O'Clock Jump, een bigbandklassieker.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:embed {"url":"https://www.youtube.com/watch?v=5it8rQ8PrdQ","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
	<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://www.youtube.com/watch?v=5it8rQ8PrdQ
</div><figcaption class="wp-element-caption">Soli Harmonie speelt One O'Clock Jump. <a href="https://www.youtube.com/@muziekverenigingsoli4755">Meer video's op YouTube →</a></figcaption></figure>
	<!-- /wp:embed -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"wide","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|40"}}} -->
<section class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--70)">
	<!-- wp:paragraph {"className":"soli-eyebrow"} -->
	<p class="soli-eyebrow">Elk jaar terug</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-x-large-font-size">Vier vaste momenten om te komen luisteren</h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40","top":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-soli-card","style":{"dimensions":{"minHeight":"100%"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-soli-card" style="min-height:100%">
				<!-- wp:paragraph {"className":"soli-fact-label"} -->
				<p class="soli-fact-label">Voorjaar</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} -->
				<h3 class="wp-block-heading" style="font-size:22px">Voorjaarsconcert</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">Het grote concert van Soli, waar de harmonie elk voorjaar aan meedoet.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-soli-card","style":{"dimensions":{"minHeight":"100%"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-soli-card" style="min-height:100%">
				<!-- wp:paragraph {"className":"soli-fact-label"} -->
				<p class="soli-fact-label">Najaar</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} -->
				<h3 class="wp-block-heading" style="font-size:22px">VG-concert</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">Meestal speelt de harmonie in het najaar een VG-concert. [korte uitleg VG-concert voor publiek]</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-soli-card soli-card-ink","backgroundColor":"maroon","textColor":"cream","style":{"dimensions":{"minHeight":"100%"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-soli-card soli-card-ink has-cream-color has-maroon-background-color has-text-color has-background" style="min-height:100%">
				<!-- wp:paragraph {"className":"soli-eyebrow-gold"} -->
				<p class="soli-eyebrow-gold">26 december</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"textColor":"white","style":{"typography":{"fontSize":"22px"}}} -->
				<h3 class="wp-block-heading has-white-color has-text-color" style="font-size:22px">Kerstconcert</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">Op tweede kerstdag, samen met het <a href="<?php echo esc_url( home_url( '/orkesten-en-groepen/opleidingsorkest/' ) ); ?>">opleidingsorkest</a>. Een mooi uitje met de hele familie.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-soli-card","style":{"dimensions":{"minHeight":"100%"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-soli-card" style="min-height:100%">
				<!-- wp:paragraph {"className":"soli-fact-label"} -->
				<p class="soli-fact-label">Einde seizoen</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} -->
				<h3 class="wp-block-heading" style="font-size:22px">In de buurt</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size">We sluiten het seizoen af met concerten bij De Luchte en De Roos en Beek.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"},"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--70)">
	<!-- wp:column {"width":"58%"} -->
	<div class="wp-block-column" style="flex-basis:58%">
		<!-- wp:paragraph {"className":"soli-eyebrow"} -->
		<p class="soli-eyebrow">Goed om te weten</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-x-large-font-size">Voor je komt</h2>
		<!-- /wp:heading -->

		<!-- wp:group {"className":"soli-details","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.6rem"}}} -->
		<div class="wp-block-group soli-details">
			<!-- wp:details -->
			<details class="wp-block-details"><summary>Moet ik betalen of een kaartje kopen?</summary>
				<!-- wp:paragraph -->
				<p>Dat verschilt per concert. [invullen: welke concerten gratis zijn en wat een kaartje kost]. Bij elk concert in de <a href="<?php echo esc_url( home_url( '/agenda/' ) ); ?>">agenda</a> staat wat je moet weten.</p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->

			<!-- wp:details -->
			<details class="wp-block-details"><summary>Hoe kom ik bij het muziekcentrum?</summary>
				<!-- wp:paragraph -->
				<p>Het Soli Muziekcentrum staat aan het Kerkpad 83 in Santpoort-Noord, vlak bij Driehuis. Route en parkeren vind je op de <a href="<?php echo esc_url( home_url( '/vereniging/muziekcentrum/' ) ); ?>">pagina van het muziekcentrum</a>. Speelt de harmonie op een andere plek, dan staat het adres in de agenda.</p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->

			<!-- wp:details -->
			<details class="wp-block-details"><summary>Hoe lang duurt een concert?</summary>
				<!-- wp:paragraph -->
				<p>[invullen: gemiddelde duur en of er een pauze is]</p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->

			<!-- wp:details -->
			<details class="wp-block-details"><summary>Is de zaal goed bereikbaar met rollator of rolstoel?</summary>
				<!-- wp:paragraph -->
				<p>[invullen: toegankelijkheid van het muziekcentrum]</p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->

			<!-- wp:details -->
			<details class="wp-block-details"><summary>Mogen kinderen mee?</summary>
				<!-- wp:paragraph -->
				<p>[invullen: of kinderen welkom zijn en vanaf welke leeftijd]</p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"42%","verticalAlignment":"center"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%">
		<!-- wp:quote {"className":"is-style-soli-quote"} -->
		<blockquote class="wp-block-quote is-style-soli-quote">
			<!-- wp:paragraph -->
			<p>[citaat van een bezoeker over een concert van de harmonie]</p>
			<!-- /wp:paragraph -->
			<cite>[naam bezoeker, woonplaats]</cite>
		</blockquote>
		<!-- /wp:quote -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"},"blockGap":{"left":"var:preset|spacing|40","top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--70)">
	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:group {"className":"is-style-soli-card soli-card-ink","backgroundColor":"ink","textColor":"cream","style":{"dimensions":{"minHeight":"100%"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group is-style-soli-card soli-card-ink has-cream-color has-ink-background-color has-text-color has-background" style="min-height:100%">
			<!-- wp:paragraph {"className":"soli-eyebrow-gold"} -->
			<p class="soli-eyebrow-gold">Optreden boeken</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"textColor":"white","fontSize":"x-large"} -->
			<h2 class="wp-block-heading has-white-color has-text-color has-x-large-font-size">De harmonie op jouw feest</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size">Een jubileum, een opening of een dorpsfeest? Vraag een optreden aan.</p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/vereniging/pr-en-boekingen/' ) ); ?>">Boekingen →</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:group {"className":"is-style-soli-card","backgroundColor":"paper","style":{"dimensions":{"minHeight":"100%"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group is-style-soli-card has-paper-background-color has-background" style="min-height:100%">
			<!-- wp:paragraph {"className":"soli-eyebrow"} -->
			<p class="soli-eyebrow">Genoten?</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"fontSize":"x-large"} -->
			<h2 class="wp-block-heading has-x-large-font-size">Word Vriend van Soli</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size">Met jouw steun blijft er live muziek in Velsen, voor jong en oud.</p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-outline-maroon"} -->
				<div class="wp-block-button is-style-outline-maroon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/vereniging/vrienden-van-soli/' ) ); ?>">Vrienden van Soli</a></div>
				<!-- /wp:button -->
				<!-- wp:button {"className":"is-style-outline-maroon"} -->
				<div class="wp-block-button is-style-outline-maroon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/steun/' ) ); ?>">Andere manieren om te steunen</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<p class="has-text-align-center has-muted-color has-text-color has-small-font-size" style="margin-top:var(--wp--preset--spacing--60)">Speel je zelf trombone, hoorn of trompet? De harmonie zoekt nieuwe muzikanten. Mail <a href="mailto:harmonie@soli.nl">harmonie@soli.nl</a>.</p>
<!-- /wp:paragraph -->
