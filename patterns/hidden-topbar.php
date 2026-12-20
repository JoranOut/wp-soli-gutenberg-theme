<?php
/**
 * Title: Topbalk
 * Slug: soli-gutenberg-theme/hidden-topbar
 * Inserter: no
 *
 * Dark utility bar above the header, as on soli.nl. Scrolls away; only the header below it sticks.
 *
 * @package Soli_Gutenberg_Theme
 */

$soli_topbar_links = array(
	'left'  => array(
		__( 'Opleidingen', 'soli-gutenberg-theme' ) => home_url( '/vereniging/muzieklessen/' ),
		__( 'Mijn Soli', 'soli-gutenberg-theme' )   => home_url( '/mijn-pagina/' ),
	),
	'right' => array(
		__( 'Contact', 'soli-gutenberg-theme' ) => home_url( '/contact/' ),
		__( 'Zoeken', 'soli-gutenberg-theme' )  => home_url( '/?s=' ),
	),
);
?>
<!-- wp:group {"className":"soli-topbar","style":{"spacing":{"padding":{"top":"0","bottom":"0"}},"elements":{"link":{"color":{"text":"var:preset|color|cream"}}}},"backgroundColor":"ink","textColor":"cream","layout":{"type":"constrained"}} -->
<div class="wp-block-group soli-topbar has-cream-color has-ink-background-color has-text-color has-background has-link-color" style="padding-top:0;padding-bottom:0">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
		<?php foreach ( $soli_topbar_links as $soli_topbar_side ) : ?>
		<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<?php foreach ( $soli_topbar_side as $soli_topbar_label => $soli_topbar_url ) : ?>
			<!-- wp:paragraph -->
			<p><a href="<?php echo esc_url( $soli_topbar_url ); ?>"><?php echo esc_html( $soli_topbar_label ); ?></a></p>
			<!-- /wp:paragraph -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
