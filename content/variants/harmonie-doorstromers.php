<?php
/**
 * Variant Harmonie orkest: doorstromers
 *
 * Voor jonge muzikanten (14-20) uit het opleidingsorkest, het JAT of op les, en hun ouders. Toont de route naar de harmonie en maakt de volgende stap concreet. Gebruik het Groepspagina-sjabloon.
 *
 * @package Soli_Gutenberg_Theme
 */

$soli_door_cta = array(
	'buttonText'  => __( 'Ik wil doorstromen →', 'soli-gutenberg-theme' ),
	'dialogTitle' => __( 'Doorstromen naar de harmonie', 'soli-gutenberg-theme' ),
	'to'          => 'harmonie@soli.nl',
	'subject'     => __( 'Ik wil doorstromen naar de harmonie', 'soli-gutenberg-theme' ),
	'body'        => __(
		"Hoi Helen,\n\nIk wil graag doorstromen naar de harmonie en kom een keer meespelen op dinsdagavond.\n\nNaam:\nLeeftijd:\nInstrument:\nDiploma (of bijna):\nIk speel nu in / heb les bij:\n\nGroetjes,",
		'soli-gutenberg-theme'
	),
);
?>
<!-- wp:soli/featured-image {"lock":{"move":true,"remove":true}} /-->

<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
	<!-- wp:paragraph {"className":"soli-eyebrow"} -->
	<p class="soli-eyebrow"><?php esc_html_e( 'Voor jonge muzikanten en hun ouders', 'soli-gutenberg-theme' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"style":{"typography":{"fontSize":"clamp(34px, 5vw, 60px)","lineHeight":"1.05"}}} -->
	<h2 class="wp-block-heading" style="font-size:clamp(34px, 5vw, 60px);line-height:1.05"><?php esc_html_e( 'Jouw route naar de grote harmonie', 'soli-gutenberg-theme' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"soli-page-lede"} -->
	<p class="soli-page-lede"><?php esc_html_e( 'Je speelt in het opleidingsorkest of zit op les, en je B-diploma komt in zicht. Dan is de harmonie je volgende stap: een groot orkest dat concours speelt in de 1e divisie, met muzikanten die je graag op weg helpen.', 'soli-gutenberg-theme' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--50)">
	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:group {"className":"is-style-soli-card","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"},"dimensions":{"minHeight":"100%"},"border":{"top":{"color":"var:preset|color|sand","width":"6px"}}}} -->
		<div class="wp-block-group is-style-soli-card" style="border-top-color:var(--wp--preset--color--sand);border-top-width:6px;min-height:100%">
			<!-- wp:paragraph {"textColor":"sand","fontFamily":"display","style":{"typography":{"fontSize":"64px","lineHeight":"1"}}} -->
			<p class="has-sand-color has-text-color has-display-font-family" style="font-size:64px;line-height:1">1</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"soli-eyebrow"} -->
			<p class="soli-eyebrow"><?php esc_html_e( 'Waar je nu bent', 'soli-gutenberg-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"26px"}}} -->
			<h3 class="wp-block-heading" style="font-size:26px"><?php esc_html_e( 'Opleidingsorkest of les', 'soli-gutenberg-theme' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php esc_html_e( 'Hier leer je samenspelen. Je zit in het opleidingsorkest, op muziekles of doet mee met het JAT.', 'soli-gutenberg-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><a href="/orkesten-en-groepen/opleidingsorkest/"><?php esc_html_e( 'Naar het opleidingsorkest', 'soli-gutenberg-theme' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:group {"className":"is-style-soli-card","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"},"dimensions":{"minHeight":"100%"},"border":{"top":{"color":"var:preset|color|gold","width":"6px"}}}} -->
		<div class="wp-block-group is-style-soli-card" style="border-top-color:var(--wp--preset--color--gold);border-top-width:6px;min-height:100%">
			<!-- wp:paragraph {"textColor":"gold","fontFamily":"display","style":{"typography":{"fontSize":"64px","lineHeight":"1"}}} -->
			<p class="has-gold-color has-text-color has-display-font-family" style="font-size:64px;line-height:1">2</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"soli-eyebrow"} -->
			<p class="soli-eyebrow"><?php esc_html_e( 'Je ticket', 'soli-gutenberg-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"26px"}}} -->
			<h3 class="wp-block-heading" style="font-size:26px"><?php esc_html_e( 'HaFaBra B-diploma', 'soli-gutenberg-theme' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php esc_html_e( 'Met je B-diploma, of een gelijkwaardig niveau, kun je in de harmonie meespelen. Bijna zover? Mail ons gerust al eerder.', 'soli-gutenberg-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><a href="/vereniging/muzieklessen/"><?php esc_html_e( 'Over muzieklessen en diploma\'s', 'soli-gutenberg-theme' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:group {"className":"is-style-soli-card","backgroundColor":"maroon","textColor":"white","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"},"dimensions":{"minHeight":"100%"},"border":{"top":{"color":"var:preset|color|maroon","width":"6px"}},"elements":{"link":{"color":{"text":"var:preset|color|gold"}}}}} -->
		<div class="wp-block-group is-style-soli-card has-white-color has-maroon-background-color has-text-color has-background has-link-color" style="border-top-color:var(--wp--preset--color--maroon);border-top-width:6px;min-height:100%">
			<!-- wp:paragraph {"textColor":"gold","fontFamily":"display","style":{"typography":{"fontSize":"64px","lineHeight":"1"}}} -->
			<p class="has-gold-color has-text-color has-display-font-family" style="font-size:64px;line-height:1">3</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"soli-eyebrow-gold"} -->
			<p class="soli-eyebrow-gold"><?php esc_html_e( 'Je volgende stap', 'soli-gutenberg-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3,"textColor":"white","style":{"typography":{"fontSize":"26px"}}} -->
			<h3 class="wp-block-heading has-white-color has-text-color" style="font-size:26px"><?php esc_html_e( 'De harmonie', 'soli-gutenberg-theme' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php esc_html_e( 'Elke dinsdagavond repeteren onder Vincent van den Bijlaard, concerten in grote zalen en concours in de 1e divisie.', 'soli-gutenberg-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><a href="#doorstromen"><?php esc_html_e( 'Zo zet je de stap ↓', 'soli-gutenberg-theme' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:group {"align":"full","backgroundColor":"ink","textColor":"cream","layout":{"type":"constrained"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"elements":{"link":{"color":{"text":"var:preset|color|gold"}}}}} -->
<div class="wp-block-group alignfull has-cream-color has-ink-background-color has-text-color has-background has-link-color" style="margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--30)">
	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"44%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%">
			<!-- wp:paragraph {"className":"soli-eyebrow-gold"} -->
			<p class="soli-eyebrow-gold"><?php esc_html_e( 'Waarom de harmonie?', 'soli-gutenberg-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"textColor":"white","style":{"typography":{"fontSize":"clamp(30px, 3.6vw, 46px)","lineHeight":"1.1"}}} -->
			<h2 class="wp-block-heading has-white-color has-text-color" style="font-size:clamp(30px, 3.6vw, 46px);line-height:1.1"><?php esc_html_e( 'Groter orkest, groter geluid', 'soli-gutenberg-theme' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}}} -->
			<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40)">
				<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"padding":{"left":"var:preset|spacing|30"},"blockGap":"0.25rem"},"border":{"left":{"color":"var:preset|color|gold","width":"3px"}}}} -->
				<div class="wp-block-group" style="border-left-color:var(--wp--preset--color--gold);border-left-width:3px;padding-left:var(--wp--preset--spacing--30)">
					<!-- wp:heading {"level":3,"textColor":"white","style":{"typography":{"fontSize":"20px"}}} -->
					<h3 class="wp-block-heading has-white-color has-text-color" style="font-size:20px"><?php esc_html_e( 'Concours in de 1e divisie', 'soli-gutenberg-theme' ); ?></h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"fontSize":"small"} -->
					<p class="has-small-font-size"><?php esc_html_e( 'Een jury, een eigen programma en een orkest dat er maanden naartoe werkt. Lees hoe het ging in', 'soli-gutenberg-theme' ); ?> <a href="/blog/2020/03/14/op-weg-naar-het-concours-2020/">Zutphen 2020</a> <?php esc_html_e( 'en op', 'soli-gutenberg-theme' ); ?> <a href="/blog/2025/11/02/harmonie-soli-op-concours/"><?php esc_html_e( '8 november', 'soli-gutenberg-theme' ); ?></a>.</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"padding":{"left":"var:preset|spacing|30"},"blockGap":"0.25rem"},"border":{"left":{"color":"var:preset|color|gold","width":"3px"}}}} -->
				<div class="wp-block-group" style="border-left-color:var(--wp--preset--color--gold);border-left-width:3px;padding-left:var(--wp--preset--spacing--30)">
					<!-- wp:heading {"level":3,"textColor":"white","style":{"typography":{"fontSize":"20px"}}} -->
					<h3 class="wp-block-heading has-white-color has-text-color" style="font-size:20px"><?php esc_html_e( 'Grote concerten', 'soli-gutenberg-theme' ); ?></h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"fontSize":"small"} -->
					<p class="has-small-font-size"><?php esc_html_e( 'Van klassieke concourswerken tot pop- en filmmuziek, voor een volle zaal.', 'soli-gutenberg-theme' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"padding":{"left":"var:preset|spacing|30"},"blockGap":"0.25rem"},"border":{"left":{"color":"var:preset|color|gold","width":"3px"}}}} -->
				<div class="wp-block-group" style="border-left-color:var(--wp--preset--color--gold);border-left-width:3px;padding-left:var(--wp--preset--spacing--30)">
					<!-- wp:heading {"level":3,"textColor":"white","style":{"typography":{"fontSize":"20px"}}} -->
					<h3 class="wp-block-heading has-white-color has-text-color" style="font-size:20px"><?php esc_html_e( 'Naast ervaren muzikanten', 'soli-gutenberg-theme' ); ?></h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"fontSize":"small"} -->
					<p class="has-small-font-size"><?php esc_html_e( 'Je zit in je sectie naast mensen die al jaren spelen. Zo leer je in een paar repetities meer dan je denkt.', 'soli-gutenberg-theme' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:embed {"url":"https://www.youtube.com/watch?v=5it8rQ8PrdQ","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
			<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://www.youtube.com/watch?v=5it8rQ8PrdQ
</div><figcaption class="wp-element-caption"><?php esc_html_e( "Zo klinkt het: de harmonie speelt One O'Clock Jump.", 'soli-gutenberg-theme' ); ?></figcaption></figure>
			<!-- /wp:embed -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"className":"soli-eyebrow"} -->
	<p class="soli-eyebrow"><?php esc_html_e( 'Jouw eerste seizoen', 'soli-gutenberg-theme' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"style":{"typography":{"fontSize":"clamp(30px, 3.6vw, 46px)"}}} -->
	<h2 class="wp-block-heading" style="font-size:clamp(30px, 3.6vw, 46px)"><?php esc_html_e( 'Hier speel je straks', 'soli-gutenberg-theme' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"}}}} -->
	<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--40)">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"paper","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"},"border":{"radius":"14px"},"dimensions":{"minHeight":"100%"}}} -->
			<div class="wp-block-group has-paper-background-color has-background" style="border-radius:14px;min-height:100%;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"className":"soli-eyebrow"} -->
				<p class="soli-eyebrow"><?php esc_html_e( 'Voorjaar', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} -->
				<h3 class="wp-block-heading" style="font-size:22px"><?php esc_html_e( 'Voorjaarsconcert', 'soli-gutenberg-theme' ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php esc_html_e( 'Het grote concert van Soli, met de harmonie op het podium.', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"paper","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"},"border":{"radius":"14px"},"dimensions":{"minHeight":"100%"}}} -->
			<div class="wp-block-group has-paper-background-color has-background" style="border-radius:14px;min-height:100%;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"className":"soli-eyebrow"} -->
				<p class="soli-eyebrow"><?php esc_html_e( 'Najaar', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} -->
				<h3 class="wp-block-heading" style="font-size:22px"><?php esc_html_e( 'VG-concert', 'soli-gutenberg-theme' ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php esc_html_e( 'Meestal staat er in het najaar een VG-concert op het programma.', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"sand","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"},"border":{"radius":"14px"},"dimensions":{"minHeight":"100%"}}} -->
			<div class="wp-block-group has-sand-background-color has-background" style="border-radius:14px;min-height:100%;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"className":"soli-eyebrow"} -->
				<p class="soli-eyebrow"><?php esc_html_e( '26 december', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} -->
				<h3 class="wp-block-heading" style="font-size:22px"><?php esc_html_e( 'Kerstconcert', 'soli-gutenberg-theme' ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php esc_html_e( 'Samen met het opleidingsorkest. Oud en nieuw orkest op één podium.', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"backgroundColor":"paper","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"},"border":{"radius":"14px"},"dimensions":{"minHeight":"100%"}}} -->
			<div class="wp-block-group has-paper-background-color has-background" style="border-radius:14px;min-height:100%;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"className":"soli-eyebrow"} -->
				<p class="soli-eyebrow"><?php esc_html_e( 'Zomer', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} -->
				<h3 class="wp-block-heading" style="font-size:22px"><?php esc_html_e( 'Seizoensafsluiting', 'soli-gutenberg-theme' ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php esc_html_e( 'Traditioneel met concerten bij De Luchte en De Roos en Beek.', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:quote {"className":"is-style-soli-quote"} -->
<blockquote class="wp-block-quote is-style-soli-quote">
	<!-- wp:paragraph -->
	<p><?php esc_html_e( '[citaat van een lid dat van het opleidingsorkest naar de harmonie doorstroomde]', 'soli-gutenberg-theme' ); ?></p>
	<!-- /wp:paragraph -->
	<cite><?php esc_html_e( '[naam], [instrument], speelt sinds [jaar] in de harmonie', 'soli-gutenberg-theme' ); ?></cite>
</blockquote>
<!-- /wp:quote -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide">
	<!-- wp:column {"width":"60%"} -->
	<div class="wp-block-column" style="flex-basis:60%">
		<!-- wp:paragraph {"className":"soli-eyebrow"} -->
		<p class="soli-eyebrow"><?php esc_html_e( 'Goed om te weten', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"style":{"typography":{"fontSize":"clamp(30px, 3.6vw, 46px)"}}} -->
		<h2 class="wp-block-heading" style="font-size:clamp(30px, 3.6vw, 46px)"><?php esc_html_e( 'Wat je je afvraagt', 'soli-gutenberg-theme' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:group {"className":"soli-details","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":"0.75rem"}}} -->
		<div class="wp-block-group soli-details" style="margin-top:var(--wp--preset--spacing--40)">
			<!-- wp:details {"showContent":true} -->
			<details class="wp-block-details" open><summary><?php esc_html_e( 'Hoe maak ik kennis met de dirigent?', 'soli-gutenberg-theme' ); ?></summary>
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php esc_html_e( 'Je stuurt Helen een mailtje en spreekt een dinsdagavond af. Dan speel je een repetitie mee en maak je kennis met dirigent Vincent van den Bijlaard. [hoe het kennismakingsgesprek of de speelproef verloopt invullen]', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->

			<!-- wp:details -->
			<details class="wp-block-details"><summary><?php esc_html_e( 'Tot 22.00 uur op een schoolavond, kan dat?', 'soli-gutenberg-theme' ); ?></summary>
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php esc_html_e( 'De repetitie is elke dinsdag van 19.30 tot 22.00 uur in het Soli Muziekcentrum. Huiswerk plan je dus voor het avondeten. Toetsweek of examens? [afspraak bij toetsweken en examens invullen]', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->

			<!-- wp:details -->
			<details class="wp-block-details"><summary><?php esc_html_e( 'Ik heb mijn B-diploma nog niet. Kan ik toch komen?', 'soli-gutenberg-theme' ); ?></summary>
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php esc_html_e( 'Het niveau is HaFaBra B of gelijkwaardig. Twijfel je of je zover bent? Mail Helen, dan kijken we samen naar het goede moment.', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->

			<!-- wp:details -->
			<details class="wp-block-details"><summary><?php esc_html_e( 'Moet ik dan stoppen met het opleidingsorkest?', 'soli-gutenberg-theme' ); ?></summary>
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php esc_html_e( 'Nee hoor. Veel muzikanten spelen na hun overstap nog een tijdje mee in het opleidingsorkest om nieuwe leden op weg te helpen.', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"40%"} -->
	<div class="wp-block-column" style="flex-basis:40%">
		<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group is-style-soli-panel">
			<!-- wp:heading {"style":{"typography":{"fontSize":"22px"}}} -->
			<h2 class="wp-block-heading" style="font-size:22px"><?php esc_html_e( 'Voor ouders', 'soli-gutenberg-theme' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:group {"className":"soli-fact-list","layout":{"type":"default"},"style":{"spacing":{"blockGap":"1rem"}}} -->
			<div class="wp-block-group soli-fact-list">
				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Repetitie', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><?php esc_html_e( 'dinsdag 19.30-22.00 uur', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Waar', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><?php esc_html_e( 'Soli Muziekcentrum', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Dirigent', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">Vincent van den Bijlaard</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Vaste concerten', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><?php esc_html_e( 'voorjaar, najaar, 26 december en de seizoensafsluiting', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Vragen', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">Helen van Wolferen<br><a href="mailto:harmonie@soli.nl">harmonie@soli.nl</a></p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","anchor":"doorstromen","className":"is-style-soli-card soli-card-ink","backgroundColor":"ink","textColor":"cream","layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}}} -->
<div id="doorstromen" class="wp-block-group alignwide is-style-soli-card soli-card-ink has-cream-color has-ink-background-color has-text-color has-background" style="margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">
	<!-- wp:paragraph {"className":"soli-eyebrow-gold"} -->
	<p class="soli-eyebrow-gold"><?php esc_html_e( 'Klaar voor stap 3?', 'soli-gutenberg-theme' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textColor":"white","style":{"typography":{"fontSize":"clamp(30px, 3.6vw, 46px)","lineHeight":"1.1"}}} -->
	<h2 class="wp-block-heading has-white-color has-text-color" style="font-size:clamp(30px, 3.6vw, 46px);line-height:1.1"><?php esc_html_e( 'Kom een dinsdagavond meespelen', 'soli-gutenberg-theme' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p><?php esc_html_e( 'Stuur Helen een mail met je naam, instrument en diploma. Zij spreekt een avond met je af. We zoeken vooral trombone, hoorn en trompet, maar elk instrument is welkom.', 'soli-gutenberg-theme' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:soli/email-cta <?php echo wp_json_encode( $soli_door_cta ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_json_encode returns valid, escaped JSON for the block comment. ?> /-->
</div>
<!-- /wp:group -->
