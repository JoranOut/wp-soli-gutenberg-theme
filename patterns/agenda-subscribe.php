<?php
/**
 * Title: Agenda-abonnement
 * Slug: soli-gutenberg-theme/agenda-subscribe
 * Categories: soli, call-to-action
 * Keywords: agenda, abonneren, ical, kalender
 * Description: Bordeauxrode promo met een knop die het stappenvenster van het agenda-abonnement opent. Vereist wp-soli-event-plugin.
 *
 * @package Soli_Gutenberg_Theme
 */

?>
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
<p>Kies wat je wilt volgen: alles, alleen de concerten of alleen je eigen orkest. Je agenda-app houdt het daarna zelf bij. Verandert er een datum of tijd? Dan zie je dat meteen.</p>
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
<li>In drie stappen geregeld</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
<!-- /wp:soli/calendar-subscribe -->
