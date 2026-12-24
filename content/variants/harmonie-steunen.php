<?php
/**
 * Variant: Harmonie orkest voor sponsors, donateurs en Vrienden van Soli
 *
 * Verhaal eerst, dan wat steun mogelijk maakt, dan de manieren om te helpen. Gebruik het Groepspagina-sjabloon.
 *
 * @package Soli_Gutenberg_Theme
 */

use Soli\GutenbergTheme\Placeholder_Image;

$soli_hs_moments = array(
	array( 'Voorjaar', 'Voorjaarsconcert', 'Het jaarlijkse concert van Soli, met de harmonie als vaste waarde op het podium.' ),
	array( 'Najaar', 'VG-concert', 'In het najaar staat er meestal een VG-concert op het programma.' ),
	array( '26 december', 'Kerstconcert', 'Op tweede kerstdag spelen we samen met de jonge muzikanten van het opleidingsorkest.' ),
	array( 'Einde seizoen', 'Muziek in de zorg', 'We sluiten het seizoen af met concerten voor de bewoners van De Luchte en De Roos en Beek.' ),
);

$soli_hs_impact = array(
	array( '01', 'Bladmuziek', 'Elk nieuw programma begint met nieuwe partijen. Van concourswerk tot filmmuziek: muziek voor een volledig harmonieorkest is een flinke uitgave.' ),
	array( '02', 'Instrumenten', 'Soli geeft instrumenten in bruikleen, zodat meespelen niet afhangt van een dure aankoop. Die instrumenten moeten onderhouden en soms vervangen worden.' ),
	array( '03', 'Concours', 'De harmonie speelt in de 1e divisie. Een concours vraagt extra voorbereiding en nieuw repertoire, en houdt het orkest scherp.' ),
	array( '04', 'Dirigent en repetities', 'Elke dinsdagavond werkt dirigent Vincent van den Bijlaard met het orkest in het Soli Muziekcentrum. Uw steun houdt professionele leiding betaalbaar.' ),
);

$soli_hs_free = array(
	array( 'SponsorKliks: online shoppen, Soli krijgt commissie', 'https://www.sponsorkliks.com/products/shops.php?club=3969&cn=nl&ln=nl' ),
	array( 'VriendenLoterij: meespelen voor Soli', 'https://www.vriendenloterij.nl/goede-doelen/clubs-verenigingen' ),
	array( 'Vomar Club is Koning: sparen met uw boodschappen', 'https://www.vomar.nl/kik-voordeel/club-is-koning' ),
	array( 'Rabo ClubSupport: uw stem op Soli', 'https://www.rabobank.nl/leden/clubsupport' ),
	array( 'Alle manieren om Soli te steunen', home_url( '/steun/' ) ),
);

$soli_hs_cta = array(
	'buttonText'  => 'Mail over sponsoring →',
	'dialogTitle' => 'Sponsor worden van de harmonie',
	'to'          => 'secretariaat@soli.nl',
	'subject'     => 'Sponsoring harmonieorkest Soli',
	'body'        => "Beste Soli,\n\nGraag praat ik met u over het steunen van het harmonieorkest.\n\nNaam:\nBedrijf:\nTelefoon of e-mail:\nWaar denk ik aan:\n\nMet vriendelijke groet,",
);
?>
<!-- wp:soli/featured-image {"lock":{"move":true,"remove":true}} /-->

<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center">
	<!-- wp:column {"verticalAlignment":"center","width":"62%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:62%">
		<!-- wp:paragraph {"className":"soli-eyebrow"} -->
		<p class="soli-eyebrow">Sinds 1909 in Driehuis</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"xx-large"} -->
		<h2 class="wp-block-heading has-xx-large-font-size">Als de harmonie speelt, komt Driehuis samen.</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"soli-page-lede"} -->
		<p class="soli-page-lede">Al meer dan honderd jaar speelt het harmonieorkest van Soli op de momenten die ertoe doen. Op tweede kerstdag, in het voorjaar op het podium, en aan het eind van het seizoen voor de bewoners van De Luchte en De Roos en Beek.</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p>Dat kan omdat muzikanten elke dinsdagavond samen repeteren. En omdat mensen en bedrijven uit de buurt ons steunen. Zonder hen geen nieuwe bladmuziek, geen instrumenten in bruikleen en geen concours.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
		<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#helpen">Zo kunt u helpen →</a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-outline-maroon"} -->
			<div class="wp-block-button is-style-outline-maroon"><a class="wp-block-button__link wp-element-button" href="#wat-uw-steun-doet">Wat uw steun doet</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center"} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<!-- wp:group {"className":"is-style-soli-card","backgroundColor":"paper","layout":{"type":"default"}} -->
		<div class="wp-block-group is-style-soli-card has-paper-background-color has-background">
			<!-- wp:group {"className":"soli-fact-list","layout":{"type":"default"},"style":{"spacing":{"blockGap":"1rem"}}} -->
			<div class="wp-block-group soli-fact-list">
				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label">Opgericht</p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">1909</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label">Niveau</p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">1e divisie harmonie</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label">Vereniging</p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">zo'n 200 leden</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label">Thuisbasis</p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">Soli Muziekcentrum</p><!-- /wp:paragraph -->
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

<!-- wp:group {"tagName":"section","align":"wide","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}}} -->
<section class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--70)">
	<!-- wp:paragraph {"className":"soli-eyebrow"} -->
	<p class="soli-eyebrow">Een jaar met de harmonie</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-x-large-font-size">Hier hoort u ons</h2>
	<!-- /wp:heading -->

	<!-- wp:group {"layout":{"type":"grid","minimumColumnWidth":"14rem"},"style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40)">
<?php foreach ( $soli_hs_moments as $soli_hs_m ) : ?>
		<!-- wp:group {"className":"is-style-soli-card","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group is-style-soli-card">
			<!-- wp:paragraph {"className":"soli-eyebrow"} --><p class="soli-eyebrow"><?php echo esc_html( $soli_hs_m[0] ); ?></p><!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"20px"}}} --><h3 class="wp-block-heading" style="font-size:20px"><?php echo esc_html( $soli_hs_m[1] ); ?></h3><!-- /wp:heading -->
			<!-- wp:paragraph {"fontSize":"small"} --><p class="has-small-font-size"><?php echo esc_html( $soli_hs_m[2] ); ?></p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"},"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center" style="margin-top:var(--wp--preset--spacing--70)">
	<!-- wp:column {"verticalAlignment":"center","width":"44%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%">
		<!-- wp:image {<?php echo Placeholder_Image::id_attr(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"sizeSlug":"large","aspectRatio":"4/3","scale":"cover","className":"soli-card-media"} -->
		<figure class="wp-block-image size-large soli-card-media"><img src="<?php echo esc_url( Placeholder_Image::src() ); ?>" alt="Jonge muzikanten van het opleidingsorkest en de harmonie samen op het podium"<?php echo Placeholder_Image::class_attr(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> style="aspect-ratio:4/3;object-fit:cover"/></figure>
		<!-- /wp:image -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center"} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<!-- wp:paragraph {"className":"soli-eyebrow"} -->
		<p class="soli-eyebrow">De volgende generatie</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-x-large-font-size">Van eerste les tot de harmonie</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p>Bij Soli beginnen kinderen met <a href="<?php echo esc_url( home_url( '/vereniging/muzieklessen/' ) ); ?>">muziekles</a> en spelen ze eerst in het <a href="<?php echo esc_url( home_url( '/orkesten-en-groepen/opleidingsorkest/' ) ); ?>">opleidingsorkest</a>. Wie het niveau van HaFaBra B haalt, schuift door naar de harmonie. Op tweede kerstdag staan ze al samen op het podium.</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p>Zo blijft een orkest van ruim honderd jaar jong. Wie de harmonie steunt, steunt ook de muzikanten van morgen.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:quote {"className":"is-style-soli-quote"} -->
<blockquote class="wp-block-quote is-style-soli-quote">
	<!-- wp:paragraph -->
	<p>[citaat van een bewoner, bezoeker of lid invullen]</p>
	<!-- /wp:paragraph -->
	<cite>[naam en wie het is invullen]</cite>
</blockquote>
<!-- /wp:quote -->

<!-- wp:group {"tagName":"section","anchor":"wat-uw-steun-doet","align":"full","backgroundColor":"paper","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"var:preset|spacing|60"}}}} -->
<section class="wp-block-group alignfull has-paper-background-color has-background" id="wat-uw-steun-doet" style="margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"soli-eyebrow"} -->
		<p class="soli-eyebrow">Uw bijdrage in de praktijk</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"xx-large"} -->
		<h2 class="wp-block-heading has-xx-large-font-size">Wat uw steun mogelijk maakt</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"soli-lead"} -->
		<p class="soli-lead">Contributie dekt niet alles. Dit zijn de vier dingen waar steun van buiten het verschil maakt.</p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"layout":{"type":"grid","minimumColumnWidth":"15rem"},"style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|50"}}}} -->
		<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">
<?php foreach ( $soli_hs_impact as $soli_hs_i ) : ?>
			<!-- wp:group {"className":"is-style-soli-card","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-card">
				<!-- wp:paragraph {"textColor":"gold","style":{"typography":{"fontSize":"40px","lineHeight":"1"}},"fontFamily":"display"} --><p class="has-gold-color has-text-color has-display-font-family" style="font-size:40px;line-height:1"><?php echo esc_html( $soli_hs_i[0] ); ?></p><!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} --><h3 class="wp-block-heading" style="font-size:22px"><?php echo esc_html( $soli_hs_i[1] ); ?></h3><!-- /wp:heading -->
				<!-- wp:paragraph {"fontSize":"small"} --><p class="has-small-font-size"><?php echo esc_html( $soli_hs_i[2] ); ?></p><!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"soli-placeholder-note"} --><p class="soli-placeholder-note">Bijvoorbeeld: [€ bedrag] betaalt [voorbeeld invullen]</p><!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
<?php endforeach; ?>
		</div>
		<!-- /wp:group -->

		<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":{"left":"var:preset|spacing|60"}}}} -->
		<div class="wp-block-columns are-vertically-aligned-center" style="margin-top:var(--wp--preset--spacing--60)">
			<!-- wp:column {"verticalAlignment":"center","width":"38%"} -->
			<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:38%">
				<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
				<h3 class="wp-block-heading has-x-large-font-size">Hoor waar u aan bijdraagt</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p>Het repertoire loopt van concourswerken tot pop- en filmmuziek. Hier speelt de harmonie One O'Clock Jump.</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><a href="<?php echo esc_url( home_url( '/blog/2025/11/02/harmonie-soli-op-concours/' ) ); ?>">Lees over het concours van 8 november →</a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column {"verticalAlignment":"center"} -->
			<div class="wp-block-column is-vertically-aligned-center">
				<!-- wp:embed {"url":"https://www.youtube.com/watch?v=5it8rQ8PrdQ","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
				<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://www.youtube.com/watch?v=5it8rQ8PrdQ
</div><figcaption class="wp-element-caption">Soli Harmonie speelt One O'Clock Jump.</figcaption></figure>
				<!-- /wp:embed -->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"helpen","align":"wide","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}}} -->
<section class="wp-block-group alignwide" id="helpen" style="margin-top:var(--wp--preset--spacing--70)">
	<!-- wp:paragraph {"className":"soli-eyebrow"} -->
	<p class="soli-eyebrow">Meedoen zonder instrument</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"fontSize":"xx-large"} -->
	<h2 class="wp-block-heading has-xx-large-font-size">Zo kunt u helpen</h2>
	<!-- /wp:heading -->

	<!-- wp:group {"layout":{"type":"grid","minimumColumnWidth":"20rem"},"style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">
		<!-- wp:group {"className":"is-style-soli-card","backgroundColor":"maroon","textColor":"white","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group is-style-soli-card has-white-color has-maroon-background-color has-text-color has-background">
			<!-- wp:paragraph {"className":"soli-eyebrow-gold"} --><p class="soli-eyebrow-gold">Voor ondernemers</p><!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"textColor":"white","style":{"typography":{"fontSize":"24px"}}} --><h3 class="wp-block-heading has-white-color has-text-color" style="font-size:24px">Sponsor de harmonie</h3><!-- /wp:heading -->
			<!-- wp:paragraph {"fontSize":"small"} --><p class="has-small-font-size">Verbind uw bedrijf aan een orkest dat sinds 1909 in de regio speelt. We denken graag mee over wat bij u past.</p><!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"small","style":{"typography":{"fontStyle":"italic"}}} --><p class="has-small-font-size" style="font-style:italic">[sponsormogelijkheden invullen, bijvoorbeeld wat een sponsor terugkrijgt]</p><!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-gold-cta"} -->
				<div class="wp-block-button is-style-gold-cta"><a class="wp-block-button__link wp-element-button" href="#sponsor">Neem contact op →</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-soli-card","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group is-style-soli-card">
			<!-- wp:paragraph {"className":"soli-eyebrow"} --><p class="soli-eyebrow">Voor iedereen</p><!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"24px"}}} --><h3 class="wp-block-heading" style="font-size:24px">Word Vriend van Soli</h3><!-- /wp:heading -->
			<!-- wp:paragraph {"fontSize":"small"} --><p class="has-small-font-size">Vanaf € 15 per jaar. U krijgt korting op het voorjaarsconcert, een uitnodiging voor onze activiteiten en acties die alleen voor vrienden zijn.</p><!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/vereniging/vrienden-van-soli/' ) ); ?>">Word vriend →</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-soli-card","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group is-style-soli-card">
			<!-- wp:paragraph {"className":"soli-eyebrow"} --><p class="soli-eyebrow">Eenmalig</p><!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"24px"}}} --><h3 class="wp-block-heading" style="font-size:24px">Doe een gift</h3><!-- /wp:heading -->
			<!-- wp:paragraph {"fontSize":"small"} --><p class="has-small-font-size">Groot of klein, elke gift helpt. Doneren gaat via onze webshop.</p><!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-outline-maroon"} -->
				<div class="wp-block-button is-style-outline-maroon"><a class="wp-block-button__link wp-element-button" href="https://winkel.soli.nl/product/donatie/">Doneer via de webshop →</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":{"left":"var:preset|spacing|30","top":"var:preset|spacing|30"}}}} -->
	<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--40)">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-panel">
				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} --><h3 class="wp-block-heading" style="font-size:22px">Steunen zonder dat het u iets extra kost</h3><!-- /wp:heading -->
				<!-- wp:list {"className":"soli-index-list"} -->
				<ul class="wp-block-list soli-index-list">
<?php foreach ( $soli_hs_free as $soli_hs_f ) : ?>
					<!-- wp:list-item --><li><a href="<?php echo esc_url( $soli_hs_f[1] ); ?>"><span class="soli-index-label"><?php echo esc_html( $soli_hs_f[0] ); ?></span><span class="soli-index-arrow" aria-hidden="true">→</span></a></li><!-- /wp:list-item -->
<?php endforeach; ?>
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-soli-placeholder","layout":{"type":"default"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-placeholder" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"className":"soli-eyebrow"} --><p class="soli-eyebrow">Met dank aan</p><!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} --><h3 class="wp-block-heading" style="font-size:22px">Zij steunen de harmonie al</h3><!-- /wp:heading -->
				<!-- wp:paragraph {"fontSize":"small"} --><p class="has-small-font-size">[logo's of namen van huidige sponsors invullen]</p><!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"anchor":"sponsor","align":"wide","className":"is-style-soli-card soli-card-ink","backgroundColor":"ink","textColor":"cream","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|50","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group alignwide is-style-soli-card soli-card-ink has-cream-color has-ink-background-color has-text-color has-background" id="sponsor" style="margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">
	<!-- wp:paragraph {"className":"soli-eyebrow-gold"} -->
	<p class="soli-eyebrow-gold">Voor bedrijven in Velsen en omgeving</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textColor":"white","fontSize":"xx-large"} -->
	<h2 class="wp-block-heading has-white-color has-text-color has-xx-large-font-size">Laten we kennismaken.</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"style":{"typography":{"fontSize":"18px"}}} -->
	<p style="font-size:18px">Vertel ons wat u zoekt. Het secretariaat neemt contact met u op en denkt met u mee.</p>
	<!-- /wp:paragraph -->

	<!-- wp:soli/email-cta <?php echo wp_json_encode( $soli_hs_cta ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> /-->

	<!-- wp:paragraph {"fontSize":"small"} -->
	<p class="has-small-font-size">Liever de harmonie op uw eigen evenement? <a href="<?php echo esc_url( home_url( '/vereniging/pr-boekingen/' ) ); ?>">Bekijk PR en boekingen →</a></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
