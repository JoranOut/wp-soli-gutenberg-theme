<?php
/**
 * Muzieklessenpagina
 *
 * Startinhoud voor de muzieklessenpagina: wat de lessen inhouden, wat ze kosten en hoe je je aanmeldt. Gebruik het paginacanvas-sjabloon.
 *
 * @package Soli_Gutenberg_Theme
 */

use Soli\GutenbergTheme\Dino_Image;

?>
<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60)">
	<!-- wp:heading {"level":1,"fontSize":"huge","className":"soli-page-title"} -->
	<h1 class="wp-block-heading has-huge-font-size soli-page-title">Muzieklessen</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"soli-page-lede"} -->
	<p class="soli-page-lede">Of je nu klarinet, trompet of saxofoon wilt spelen: bij Soli vind je een docent die bij je past. Vanaf 9 jaar kun je les nemen op allerlei blaas- en slaginstrumenten, en je docent stoomt je klaar voor de landelijk erkende HaFaBra-diploma's.</p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"align":"wide","layout":{"type":"grid","minimumColumnWidth":"14rem"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--40)">
		<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
		<div class="wp-block-group is-style-soli-panel">
			<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Leeftijd', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><?php esc_html_e( 'vanaf 9 jaar', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
		<div class="wp-block-group is-style-soli-panel">
			<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Lessen', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><?php esc_html_e( 'aantal en lengte spreek je af met je docent', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
		<div class="wp-block-group is-style-soli-panel">
			<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'In bruikleen', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><?php esc_html_e( 'instrument én lesboeken', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
		<div class="wp-block-group is-style-soli-panel">
			<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Kosten', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><?php esc_html_e( 'tarief van je docent, leden uit Velsen krijgen tot € 150 subsidie', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60)">
	<!-- wp:group {"className":"is-style-soli-kids","backgroundColor":"paper","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
	<div class="wp-block-group is-style-soli-kids has-paper-background-color has-background">
		<!-- wp:paragraph {"className":"soli-eyebrow"} -->
		<p class="soli-eyebrow"><?php esc_html_e( 'Kies je instrument', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"style":{"typography":{"fontSize":"var:preset|font-size|x-large"}}} -->
		<h2 class="wp-block-heading" style="font-size:var(--wp--preset--font-size--x-large)"><?php esc_html_e( 'Welke dino ben jij?', 'soli-gutenberg-theme' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php esc_html_e( 'Op al deze instrumenten en meer kun je bij Soli les nemen. Twijfel je nog? Kom eens luisteren bij een repetitie, dan hoor je ze allemaal van dichtbij.', 'soli-gutenberg-theme' ); ?> <?php esc_html_e( 'Of klik op een dino: dan zie je een filmpje over dat instrument.', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

<?php
	// Mostly "De Instrumenten Uit Het Orkest" (Orkest van het Oosten); saxofoon (Kubus Lelystad) and euphonium (Philharmonia) come from elsewhere. Slagwerk gets the pauken.
	$soli_ml_videos = array(
		'dwarsfluit'    => 'https://www.youtube.com/watch?v=xNCbEYVU2S4',
		'klarinet'      => 'https://www.youtube.com/watch?v=YcLpSkeEf0k',
		'saxofoon-geel' => 'https://www.youtube.com/watch?v=Nf45zp_5N1E',
		'trompet'       => 'https://www.youtube.com/watch?v=7KOn122QEqc',
		'trombone'      => 'https://www.youtube.com/watch?v=As2UCik45wM',
		'euphonium'     => 'https://www.youtube.com/watch?v=l5aomOpZoaU',
		'trom'          => 'https://www.youtube.com/watch?v=dibpYXxNsXs',
	);
	echo Dino_Image::band( array( 'dwarsfluit', 'klarinet', 'saxofoon-geel', 'trompet', 'trombone', 'euphonium', 'trom' ), true, '40', $soli_ml_videos ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped inside.
?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60)">
	<!-- wp:heading -->
	<h2 class="wp-block-heading">Snel samenspelen</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p>Les nemen is bij Soli nooit een solo-avontuur: als leerling stroom je snel door naar een van de startorkesten: de <a href="<?php echo esc_url( home_url( '/orkesten-en-groepen/opstapklas/' ) ); ?>">opstapklas</a> voor de jeugd of de <a href="<?php echo esc_url( home_url( '/orkesten-en-groepen/volwassenen-opstapklas/' ) ); ?>">volwassenen opstapklas</a> (18+). Voor deelname aan de orkesten betaal je in de regel niets extra.</p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:heading -->
	<h2 class="wp-block-heading">Wat kosten de lessen?</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p>Je docent bepaalt de prijs, en samen spreek je af hoeveel lessen je neemt en hoe lang ze duren. Vraag de docent dus vooraf wat het kost. Voor volwassenen (21+) komt er btw bij.</p>
	<!-- /wp:paragraph -->

	<!-- wp:list -->
	<ul class="wp-block-list">
		<!-- wp:list-item --><li>Soli-leden uit Velsen kunnen gebruikmaken van een gemeentelijke subsidie van maximaal &euro; 150.</li><!-- /wp:list-item -->
		<!-- wp:list-item --><li>Voor muzieklessen is een Soli-lidmaatschap verplicht (vanaf &euro; 12,50 per maand, zie <a href="<?php echo esc_url( home_url( '/vereniging/lidmaatschap/' ) ); ?>">lidmaatschap</a>).</li><!-- /wp:list-item -->
		<!-- wp:list-item --><li>Je schrijft je zelf in bij een HaFaBra-muziekdocent en betaalt de lessen rechtstreeks aan de docent.</li><!-- /wp:list-item -->
	</ul>
	<!-- /wp:list -->

	<!-- wp:group {"className":"is-style-soli-card soli-card-ink","backgroundColor":"ink","textColor":"cream","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-group is-style-soli-card soli-card-ink has-ink-background-color has-cream-color has-text-color has-background" style="margin-top:var(--wp--preset--spacing--40)">
		<!-- wp:paragraph {"className":"soli-eyebrow-gold"} -->
		<p class="soli-eyebrow-gold"><?php esc_html_e( 'Opgeven of meer weten?', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php esc_html_e( 'Marian Miessen, hoofd opleidingen, denkt graag mee over instrument en docent:', 'soli-gutenberg-theme' ); ?> <a href="mailto:opleidingen@soli.nl">opleidingen@soli.nl</a></p>
		<!-- /wp:paragraph -->

<?php
	$soli_ml_cta = array(
		'buttonText'  => __( 'Meld je aan voor muziekles', 'soli-gutenberg-theme' ),
		'dialogTitle' => __( 'Aanmelden muziekles', 'soli-gutenberg-theme' ),
		'to'          => 'opleidingen@soli.nl',
		'subject'     => __( 'Aanmelding muziekles', 'soli-gutenberg-theme' ),
		'body'        => __(
			"Beste Marian,\n\nGraag wil ik (of wil mijn kind) muziekles volgen bij Soli.\n\nNaam:\nLeeftijd:\nGewenst instrument:\n\nMet vriendelijke groet,",
			'soli-gutenberg-theme'
		),
	);
	?>
		<!-- wp:soli/email-cta <?php echo wp_json_encode( $soli_ml_cta ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_json_encode returns valid, escaped JSON for the block comment. ?> /-->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
