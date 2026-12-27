<?php
/**
 * Vrijwilligerstaken
 *
 * Ledenpagina met het A–Z-overzicht van alle taken (soli-taken/taken-index uit wp-soli-taken-plugin), alleen voor ingelogde leden (`members_only` in de manifest). Mijn Soli en de footer linken hierheen. Gebruik het paginacanvas-sjabloon.
 *
 * @package Soli_Gutenberg_Theme
 */

?>
<!-- wp:group {"tagName":"section","gradient":"maroon-fade","align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} -->
<section class="wp-block-group alignfull has-white-color has-maroon-fade-gradient-background has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:group {"align":"wide","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"soli-mp-hi"} -->
		<p class="soli-mp-hi"><a href="<?php echo esc_url( home_url( '/mijn-pagina/' ) ); ?>"><?php esc_html_e( '← Mijn Soli', 'soli-gutenberg-theme' ); ?></a></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":1,"textColor":"white","style":{"typography":{"fontSize":"var:preset|font-size|xx-large","lineHeight":"1"}}} -->
		<h1 class="wp-block-heading has-white-color has-text-color" style="font-size:var(--wp--preset--font-size--xx-large);line-height:1"><?php esc_html_e( 'Vrijwilligerstaken', 'soli-gutenberg-theme' ); ?></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Van bardienst tot penningmeester: zoek een taak die bij je past, lees wat erbij komt kijken en zie bij wie je je aanmeldt.', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"soli-gutenberg-theme/taken-index"} /-->
