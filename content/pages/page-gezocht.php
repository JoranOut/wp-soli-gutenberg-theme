<?php
/**
 * Gezocht!-pagina
 *
 * Startinhoud voor de vacaturepagina: gezochte vrijwilligers, bestuursleden en muzikanten. Gebruik het paginacanvas-sjabloon.
 *
 * @package Soli_Gutenberg_Theme
 */

?>
<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60)">
	<!-- wp:heading {"level":1,"fontSize":"huge","className":"soli-page-title"} -->
	<h1 class="wp-block-heading has-huge-font-size soli-page-title">Gezocht!</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"soli-page-lede"} -->
	<p class="soli-page-lede">Zoals elke grote vereniging is Soli altijd op zoek naar verse krachten: vrijwilligers, bestuursleden &eacute;n muzikanten. Hieronder lees je waar je kunt instappen.</p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50"}}}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50)">
	<!-- wp:group {"className":"is-style-soli-card","backgroundColor":"paper","layout":{"type":"default"}} -->
	<div class="wp-block-group is-style-soli-card has-paper-background-color has-background">
		<!-- wp:paragraph {"className":"soli-eyebrow"} -->
		<p class="soli-eyebrow"><?php esc_html_e( 'Vacature', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"22px"}}} -->
		<h2 class="wp-block-heading" style="font-size:22px"><?php esc_html_e( 'Algemeen bestuurslid', 'soli-gutenberg-theme' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php esc_html_e( 'Als algemeen bestuurslid denk je mee over het beleid en pak je taken op die qua inhoud en tijdsbesteding in overleg worden afgestemd. Het bestuur vergadert één keer per maand. Meer weten? Ons secretariaat vertelt je graag meer:', 'soli-gutenberg-theme' ); ?> <a href="mailto:secretariaat@soli.nl">secretariaat@soli.nl</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:heading -->
	<h2 class="wp-block-heading">Muzikanten gezocht</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"muted"} -->
	<p class="has-muted-color has-text-color"><?php esc_html_e( 'Soli heeft veel leden, maar ook veel orkesten en groepen. Daarom zoeken we altijd muzikanten. Elk orkest en elke groep kan je goed gebruiken, of je nu net begint of je instrument na jaren weer oppakt.', 'soli-gutenberg-theme' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"align":"wide","layout":{"type":"grid","minimumColumnWidth":"18rem"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--40)">
		<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
		<div class="wp-block-group is-style-soli-panel">
			<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Orkesten', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><a href="<?php echo esc_url( home_url( '/orkesten-en-groepen/orkesten/' ) ); ?>"><?php esc_html_e( 'Harmonie, Klein Orkest, Bigband, Oud Goud en Slagwerkgroep →', 'soli-gutenberg-theme' ); ?></a></p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
		<div class="wp-block-group is-style-soli-panel">
			<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Ensembles', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><a href="<?php echo esc_url( home_url( '/orkesten-en-groepen/ensembles/' ) ); ?>"><?php esc_html_e( 'Marsorkest, Funband, Stil Orkest en meer →', 'soli-gutenberg-theme' ); ?></a></p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
		<div class="wp-block-group is-style-soli-panel">
			<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Opleidingsgroepen', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><a href="<?php echo esc_url( home_url( '/orkesten-en-groepen/opleidingsgroepen-2/' ) ); ?>"><?php esc_html_e( 'Opleidingsorkest, samenspelklas en meer →', 'soli-gutenberg-theme' ); ?></a></p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
		<div class="wp-block-group is-style-soli-panel">
			<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Overig', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><a href="<?php echo esc_url( home_url( '/orkesten-en-groepen/overig/' ) ); ?>"><?php esc_html_e( 'TwirlTeam en andere groepen →', 'soli-gutenberg-theme' ); ?></a></p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
	<p style="margin-top:var(--wp--preset--spacing--40)"><?php esc_html_e( 'Op elke groepspagina staat wanneer en waar de groep repeteert. Kom gerust een keer meespelen. Twijfel je welke groep bij je past? Ons secretariaat denkt graag mee:', 'soli-gutenberg-theme' ); ?> <a href="mailto:secretariaat@soli.nl">secretariaat@soli.nl</a>. <?php esc_html_e( 'De contactpersoon van elke groep vind je op de', 'soli-gutenberg-theme' ); ?> <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'contactpagina', 'soli-gutenberg-theme' ); ?></a>.</p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
