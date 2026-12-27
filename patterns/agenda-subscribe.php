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
<!-- wp:group {"tagName":"section","className":"soli-cal-subscribe__promo","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"border":{"radius":"var:custom|card-radius"}},"backgroundColor":"maroon","textColor":"cream","layout":{"type":"constrained","contentSize":"40rem","justifyContent":"left"}} -->
<section class="wp-block-group soli-cal-subscribe__promo has-cream-color has-maroon-background-color has-text-color has-background" style="border-radius:var(--wp--custom--card-radius);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"className":"soli-eyebrow-gold"} -->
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
<!-- /wp:buttons --></section>
<!-- /wp:group -->
<!-- /wp:soli/calendar-subscribe -->
