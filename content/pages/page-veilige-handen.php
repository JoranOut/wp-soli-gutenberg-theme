<?php
/**
 * In veilige handen-pagina
 *
 * Startinhoud voor de In veilige handen-pagina: vertrouwenspersonen, gedragscode, omgangsregels, meldprotocol en brochures op één pagina. Gebruik het paginacanvas-sjabloon.
 *
 * @package Soli_Gutenberg_Theme
 */

?>
<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60)">
	<!-- wp:heading {"level":1,"fontSize":"huge","className":"soli-page-title"} -->
	<h1 class="wp-block-heading has-huge-font-size soli-page-title">In veilige handen</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"soli-page-lede"} -->
	<p class="soli-page-lede">Iedereen moet zich bij Soli prettig en veilig kunnen voelen: leden, vrijwilligers, medewerkers en bezoekers. Sinds eind 2013 zorgt een werkgroep, opgericht vanuit de Algemene Ledenvergadering, ervoor dat je bij Soli in veilige handen bent.</p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"is-style-soli-card","backgroundColor":"paper","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-group is-style-soli-card has-paper-background-color has-background" style="margin-top:var(--wp--preset--spacing--40)">
		<!-- wp:paragraph {"className":"soli-eyebrow"} -->
		<p class="soli-eyebrow"><?php esc_html_e( 'Even praten?', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php esc_html_e( 'Is er iets dat je in vertrouwen wilt delen, of wil je gewoon even praten? Onze vertrouwenspersonen Rian Schelvis en Annemieke Wieleman zijn er voor je:', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:soli/members-only -->
		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><a href="mailto:rianschelvis@gmail.com">rianschelvis@gmail.com</a><br><a href="mailto:awieleman@gmail.com">awieleman@gmail.com</a></p>
		<!-- /wp:paragraph -->
		<!-- /wp:soli/members-only -->

		<!-- wp:soli/members-only {"mode":"guests"} -->
		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><a href="{login_url}"><?php esc_html_e( 'Log in op Mijn Soli', 'soli-gutenberg-theme' ); ?></a> <?php esc_html_e( 'om de vertrouwenspersonen te mailen.', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- /wp:soli/members-only -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60)">
	<!-- wp:heading -->
	<h2 class="wp-block-heading">Gedragscode en VOG</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p>We werken met de gedragscode van de Nederlandse Organisaties Vrijwilligerswerk (NOV), die in het Nederlandse verenigingsleven breed wordt toegepast. Eind 2014 heeft Soli de intentieverklaring van het NOV-stappenplan 'In Veilige Handen' ondertekend.</p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph -->
	<p>Sinds 2015 ondertekenen alle vrijwilligers en vaste medewerkers (instructeurs en dirigenten) deze gedragscode. Grensoverschrijdend gedrag valt er niet volledig mee te voorkomen, maar het geeft ons een gemeenschappelijk kader om elkaar aan te spreken op ongewenste zaken. Bij een veroordeling door een externe tuchtcommissie volgt bovendien registratie, zodat ook andere verenigingen kennis kunnen nemen van iemands verleden. Met het tekenen van de gedragscode geef je het bestuur tegelijk toestemming om een Verklaring Omtrent Gedrag (VOG) voor je aan te vragen bij Justis.</p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"anchor":"omgangsregels","style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group" id="omgangsregels" style="padding-top:var(--wp--preset--spacing--60)">
	<!-- wp:heading -->
	<h2 class="wp-block-heading">Onze omgangsregels</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"muted"} -->
	<p class="has-muted-color has-text-color">Iedereen die Soli bezoekt onderschrijft de doelstellingen en het huishoudelijk reglement en houdt zich aan deze omgangsregels. Wie dat doet, is van harte welkom. Prettig en veilig samen muziek maken kan alleen als je elkaar in je waarde laat en met respect behandelt: alle vormen van ongelijkwaardige behandeling vinden wij ontoelaatbaar: pesten, machtsmisbruik, discriminerende, racistische, seksistische of (seksueel) intimiderende gedragingen of opmerkingen.</p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":{"left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--40)">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:list -->
			<ul class="wp-block-list">
				<!-- wp:list-item --><li>Ik accepteer en respecteer de ander zoals die is en discrimineer niet. Iedereen telt mee binnen de vereniging.</li><!-- /wp:list-item -->
				<!-- wp:list-item --><li>Ik houd rekening met de grenzen die de ander aangeeft.</li><!-- /wp:list-item -->
				<!-- wp:list-item --><li>Ik val de ander niet lastig en berokken de ander geen schade.</li><!-- /wp:list-item -->
				<!-- wp:list-item --><li>Ik maak op geen enkele wijze misbruik van mijn machtspositie.</li><!-- /wp:list-item -->
				<!-- wp:list-item --><li>Ik scheld niet en maak geen gemene grappen of opmerkingen over anderen, ook niet via sociale media.</li><!-- /wp:list-item -->
				<!-- wp:list-item --><li>Ik negeer de ander niet en doe niet mee aan pesten, uitlachen of roddelen.</li><!-- /wp:list-item -->
				<!-- wp:list-item --><li>Ik vecht niet, gebruik geen geweld, bedreig de ander niet en neem geen wapens mee.</li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:list -->
			<ul class="wp-block-list">
				<!-- wp:list-item --><li>Ik kom niet ongewenst te dichtbij en raak de ander niet tegen zijn of haar wil aan.</li><!-- /wp:list-item -->
				<!-- wp:list-item --><li>Ik geef de ander geen ongewenste seksueel getinte aandacht.</li><!-- /wp:list-item -->
				<!-- wp:list-item --><li>Ik stel geen ongepaste vragen en maak geen ongewenste opmerkingen over iemands persoonlijk leven of uiterlijk.</li><!-- /wp:list-item -->
				<!-- wp:list-item --><li>Als iemand mij hindert of lastigvalt, vraag ik diegene hiermee te stoppen. Helpt dat niet, dan vraag ik een ander om hulp.</li><!-- /wp:list-item -->
				<!-- wp:list-item --><li>Ik help anderen zich ook aan deze afspraken te houden, spreek wie zich er niet aan houdt erop aan en meld het zo nodig bij het bestuur of de vertrouwenspersoon.</li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:paragraph {"textColor":"muted","fontSize":"small","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
	<p class="has-muted-color has-text-color has-small-font-size" style="margin-top:var(--wp--preset--spacing--40)"><?php esc_html_e( 'Niet alles wat anderen kan kwetsen is in regels te vangen. Dat iets hier niet genoemd wordt, betekent niet dat het wél toelaatbaar is.', 'soli-gutenberg-theme' ); ?></p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"anchor":"meldprotocol","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group" id="meldprotocol" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:heading -->
	<h2 class="wp-block-heading">Meldprotocol en brochures</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"muted"} -->
	<p class="has-muted-color has-text-color">Het meldprotocol beschrijft welke stappen we nemen bij een melding van ongewenst gedrag. In de brochures lees je wat 'In veilige handen' betekent voor jou of je kind.</p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"align":"wide","layout":{"type":"grid","minimumColumnWidth":"26rem"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--40)">
		<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group is-style-soli-panel">
			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} --><h3 class="wp-block-heading" style="font-size:22px"><?php esc_html_e( 'Documenten', 'soli-gutenberg-theme' ); ?></h3><!-- /wp:heading -->
			<!-- wp:list {"className":"soli-index-list"} -->
			<ul class="wp-block-list soli-index-list">
				<!-- wp:list-item --><li><a href="https://www.soli.nl/wp-content/uploads/Meldprotocol1.pdf"><span class="soli-index-label"><?php esc_html_e( 'Meldprotocol (pdf)', 'soli-gutenberg-theme' ); ?></span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="https://www.soli.nl/wp-content/uploads/Brochure-minderjarige-leden-Soli-1.pdf"><span class="soli-index-label"><?php esc_html_e( 'Brochure minderjarige leden (pdf)', 'soli-gutenberg-theme' ); ?></span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="https://www.soli.nl/wp-content/uploads/Brochure-ouders-en-begeleiders.pdf"><span class="soli-index-label"><?php esc_html_e( 'Brochure ouders en begeleiders (pdf)', 'soli-gutenberg-theme' ); ?></span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group is-style-soli-panel">
			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} --><h3 class="wp-block-heading" style="font-size:22px"><?php esc_html_e( 'Vertrouwenspersonen', 'soli-gutenberg-theme' ); ?></h3><!-- /wp:heading -->
			<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
			<div class="wp-block-group soli-fact">
				<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">Rian Schelvis<br>Annemieke Wieleman</p><!-- /wp:paragraph -->
				<!-- wp:soli/members-only -->
				<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><a href="mailto:rianschelvis@gmail.com">rianschelvis@gmail.com</a><br><a href="mailto:awieleman@gmail.com">awieleman@gmail.com</a></p><!-- /wp:paragraph -->
				<!-- /wp:soli/members-only -->
				<!-- wp:soli/members-only {"mode":"guests"} -->
				<!-- wp:paragraph {"className":"soli-fact-note"} --><p class="soli-fact-note"><a href="{login_url}"><?php esc_html_e( 'Log in op Mijn Soli', 'soli-gutenberg-theme' ); ?></a> <?php esc_html_e( 'om de vertrouwenspersonen te mailen.', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
				<!-- /wp:soli/members-only -->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Heb je andere vragen over In veilige handen? Mail dan naar', 'soli-gutenberg-theme' ); ?> <a href="mailto:secretariaat@soli.nl">secretariaat@soli.nl</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
