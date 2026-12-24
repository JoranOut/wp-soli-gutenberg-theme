<?php
/**
 * Agendapagina
 *
 * Startinhoud voor de agendapagina: maandkalender, lijst en agenda-abonnement (promo met stappenvenster) uit wp-soli-event-plugin. Gebruik het paginacanvas-sjabloon.
 *
 * Zonder de plugin renderen die blokken niets; .soli-event-section verbergt dan
 * de koppen eromheen (zie assets/css/soli.css).
 *
 * @package Soli_Gutenberg_Theme
 */

?>
<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|20"}}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"className":"soli-eyebrow"} -->
	<p class="soli-eyebrow"><?php esc_html_e( 'Concerten en repetities', 'soli-gutenberg-theme' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":1,"fontSize":"huge","className":"soli-page-title"} -->
	<h1 class="wp-block-heading has-huge-font-size soli-page-title">Agenda</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"muted"} -->
	<p class="has-muted-color has-text-color">Repetities, concerten en muzikale momenten. Bekijk wat er op het programma staat.</p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->

<!-- wp:group {"className":"soli-event-section","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group soli-event-section">
	<!-- wp:heading {"level":2,"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-x-large-font-size">Binnenkort</h2>
	<!-- /wp:heading -->

	<!-- wp:soli/event-view-list {"events_per_page":4,"only_concerts":true} /-->
</div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"is-style-soli-placeholder","backgroundColor":"cream","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|60","margin":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}}} -->
<section class="wp-block-group alignfull is-style-soli-placeholder has-cream-background-color has-background" style="margin-top:var(--wp--preset--spacing--70);margin-bottom:var(--wp--preset--spacing--70);padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:soli/event-view-calendar {"only_concerts":true} /-->
</section>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group">
<!-- wp:soli/calendar-subscribe {"align":"wide"} -->
<!-- wp:group {"tagName":"section","className":"soli-cal-subscribe__promo","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"border":{"radius":"24px"}},"backgroundColor":"maroon","textColor":"cream","layout":{"type":"constrained","contentSize":"100%"}} -->
<section class="wp-block-group soli-cal-subscribe__promo has-cream-color has-maroon-background-color has-text-color has-background" style="border-radius:24px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%"><!-- wp:paragraph {"className":"soli-eyebrow-gold"} -->
<p class="soli-eyebrow-gold">Mis nooit meer een concert</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"cream"} -->
<h2 class="wp-block-heading has-cream-color has-text-color">Zet de Soli-agenda in je eigen agenda</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Kies wat je wilt volgen: concerten, repetities of alleen je eigen orkest. Je agenda-app houdt daarna alles zelf bij. Verandert er een datum of tijd? Dan zie je dat meteen.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-gold-cta"} -->
<div class="wp-block-button is-style-gold-cta"><a class="wp-block-button__link wp-element-button" href="#agenda-abonneren">Zet in mijn agenda</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%"><!-- wp:list {"className":"soli-cal-subscribe__benefits"} -->
<ul class="wp-block-list soli-cal-subscribe__benefits"><!-- wp:list-item -->
<li>Altijd de actuele datums en tijden</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Werkt met iPhone, Android, Google en Outlook</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Gratis, zonder account</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>In drie stappen geregeld</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
<!-- /wp:soli/calendar-subscribe -->
</div>
<!-- /wp:group -->
