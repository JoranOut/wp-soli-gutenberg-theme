<?php
/**
 * Steun Soli
 *
 * Overzicht van alle manieren om Soli te steunen, elk met een korte uitleg en een link. Gebruik het paginacanvas-sjabloon.
 *
 * @package Soli_Gutenberg_Theme
 */

$soli_steun_items = array(
	array(
		'title' => 'Vrienden van Soli',
		'text'  => 'Word vriend van de vereniging met een jaarlijkse bijdrage en ontvang uitnodigingen voor onze activiteiten.',
		'link'  => 'Word vriend',
		'url'   => home_url( '/vereniging/vrienden-van-soli/' ),
	),
	array(
		'title' => 'Doneren',
		'text'  => 'Doe een eenmalige gift aan Soli via onze webshop.',
		'link'  => 'Doneer via de webshop',
		'url'   => 'https://winkel.soli.nl/product/donatie/',
	),
	array(
		'title' => 'Webshop',
		'text'  => 'Koop een hoodie, pet of tas van Soli, of kaarten voor onze evenementen.',
		'link'  => 'Naar winkel.soli.nl',
		'url'   => 'https://winkel.soli.nl',
	),
	array(
		'title' => 'SponsorKliks',
		'text'  => 'Bestel je online via SponsorKliks, dan gaat een deel van de commissie naar Soli. Het kost je niets extra.',
		'link'  => 'Shop via SponsorKliks',
		'url'   => 'https://www.sponsorkliks.com/products/shops.php?club=3969&cn=nl&ln=nl',
	),
	array(
		'title' => 'VriendenLoterij',
		'text'  => 'Speel mee in de VriendenLoterij voor Soli: een deel van de lotprijs gaat naar de vereniging.',
		'link'  => 'Naar de VriendenLoterij',
		'url'   => 'https://www.vriendenloterij.nl/goede-doelen/clubs-verenigingen',
	),
	array(
		'title' => 'Vomar-actie',
		'text'  => 'Koppel je KIK-kaart via Club is Koning aan Soli en spaar met je boodschappen voor onze clubkas.',
		'link'  => 'Naar Club is Koning',
		'url'   => 'https://www.vomar.nl/kik-voordeel/club-is-koning',
	),
	array(
		'title' => 'Bollenactie',
		'text'  => 'Rond december verkopen onze leden hyacinten. Bestellen kan ook in de webshop zolang de actie loopt.',
		'link'  => 'Naar de webshop',
		'url'   => 'https://winkel.soli.nl',
	),
	array(
		'title' => 'Rabo ClubSupport',
		'text'  => 'Ben je lid van de Rabobank? Breng tijdens Rabo ClubSupport je stem uit op Soli.',
		'link'  => 'Naar Rabo ClubSupport',
		'url'   => 'https://www.rabobank.nl/leden/clubsupport',
	),
);
?>
<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60)">
	<!-- wp:heading {"level":1,"fontSize":"huge","className":"soli-page-title"} -->
	<h1 class="wp-block-heading has-huge-font-size soli-page-title">Steun Soli</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"soli-page-lede"} -->
	<p class="soli-page-lede">Soli draait op leden, vrijwilligers en vrienden. Met een gift, een aankoop of gewoon je dagelijkse boodschappen help je de vereniging om muziek te blijven maken.</p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"align":"wide","layout":{"type":"grid","minimumColumnWidth":"20rem"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group alignwide">
<?php foreach ( $soli_steun_items as $soli_steun_item ) : ?>
		<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group is-style-soli-panel">
			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} --><h3 class="wp-block-heading" style="font-size:22px"><?php echo esc_html( $soli_steun_item['title'] ); ?></h3><!-- /wp:heading -->
			<!-- wp:paragraph {"className":"soli-index-intro","fontSize":"small"} --><p class="soli-index-intro has-small-font-size"><?php echo esc_html( $soli_steun_item['text'] ); ?></p><!-- /wp:paragraph -->
			<!-- wp:list {"className":"soli-index-list"} -->
			<ul class="wp-block-list soli-index-list">
				<!-- wp:list-item --><li><a href="<?php echo esc_url( $soli_steun_item['url'] ); ?>"><span class="soli-index-label"><?php echo esc_html( $soli_steun_item['link'] ); ?></span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->
<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:paragraph {"textColor":"muted","fontSize":"small","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
	<p class="has-muted-color has-text-color has-small-font-size" style="margin-top:var(--wp--preset--spacing--40)">Vragen over steunen of sponsoren? Mail <a href="mailto:secretariaat@soli.nl">secretariaat@soli.nl</a>.</p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
