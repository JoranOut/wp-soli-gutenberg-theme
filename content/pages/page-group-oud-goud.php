<?php
/**
 * Groepspagina: Oud Goud
 *
 * Volledige inhoud voor de Oud Goud-pagina (verhaal, redenen, dirigent, filmpjes, repertoire, foto en zijbalk met praktische info, repertoire en contact). Gebruik het Groepspagina-sjabloon.
 *
 * De lichte, wit-gouden variant (zie .soli-oud-goud in soli.css), de gouden scheidslijn met muzieknoot en het citaat knipogen naar de eigen site van de Kennemer Harmoniekapel.
 *
 * @package Soli_Gutenberg_Theme
 */

use Soli\GutenbergTheme\Placeholder_Image;

$soli_og_join_cta = array(
	'buttonText'  => __( 'Kom eens luisteren', 'soli-gutenberg-theme' ),
	'dialogTitle' => __( 'Kennismaken met Oud Goud', 'soli-gutenberg-theme' ),
	'to'          => 'oudgoud@soli.nl',
	'subject'     => __( 'Kennismaken met Oud Goud', 'soli-gutenberg-theme' ),
	'body'        => __(
		"Beste Oud Goud,\n\nGraag kom ik een keer luisteren of meespelen.\n\nNaam:\nInstrument:\n\nMet vriendelijke groet,",
		'soli-gutenberg-theme'
	),
);

$soli_og_book_cta = array(
	'buttonText'  => __( 'Oud Goud boeken', 'soli-gutenberg-theme' ),
	'dialogTitle' => __( 'Oud Goud boeken', 'soli-gutenberg-theme' ),
	'to'          => 'oudgoud@soli.nl',
	'subject'     => __( 'Optreden Oud Goud', 'soli-gutenberg-theme' ),
	'body'        => __(
		"Beste Oud Goud,\n\nGraag boeken wij Oud Goud voor een optreden.\n\nGelegenheid:\nDatum:\nLocatie:\n\nMet vriendelijke groet,",
		'soli-gutenberg-theme'
	),
);

// Studiemateriaal: titel, componist, arrangeur, luistervoorbeeld.
$soli_og_repertoire = array(
	array( 'Beguine Festival', 'Glenn Osser', '', 'https://www.youtube.com/watch?v=Dimjil_f-Hs' ),
	array( 'Donkey Serenade', 'Friml-Stothart', 'Hautvast', 'https://www.youtube.com/watch?v=5guBUh9C9WU' ),
	array( 'March “Sky Blue Dream”', 'Manabu Yato', '', 'https://music.youtube.com/watch?v=eXlW34hK_M8' ),
	array( 'Rikudim', 'Jan van der Roost', '', 'https://music.youtube.com/watch?v=WM00l-3U7mo' ),
	array( 'Big Band Stomp', 'Kees Vlak', '', 'https://www.youtube.com/watch?v=YWmDLscmFnk' ),
	array( 'Happy Flutes', 'Joseph Robert Eastman', '', 'https://www.youtube.com/watch?v=CgZa-NqnAtM' ),
	array( 'Eres Tú', 'Juan Carlos Calderón', 'Frits Kessels Jr.', 'https://www.youtube.com/watch?v=dpFDBLiEhkw' ),
	array( 'Indonesian Boat Song', 'Jef Penders', '', 'https://www.youtube.com/watch?v=vcx915Uz-Cc' ),
	array( 'Pastorale', 'Jan de Haan', '', 'https://www.youtube.com/watch?v=ermd6CMlipY' ),
	array( 'Sangre de Artista', 'Jaime Texidor', '', 'https://music.youtube.com/watch?v=dSQ0eSBqIT4' ),
	array( 'Air', 'Bach', 'Hautvast', 'https://www.youtube.com/watch?v=vaipnT6reCY' ),
	array( 'Adagio', 'Albinoni', 'Jacob de Haan', 'https://www.youtube.com/watch?v=jBS0FRis7Kc' ),
	array( 'Louis Armstrong Revival Collection', 'Willy Hautvast', '', 'https://www.youtube.com/watch?v=flveJhXFYKQ' ),
	array( 'Olé Guapa', 'Malando', '', '' ),
	array( 'Rock Baroque', 'Marcel Chapuis', '', 'https://music.youtube.com/watch?v=F2fVy_kXsOY' ),
	array( 'The Story', 'Martin Scharnagl', '', 'https://www.youtube.com/watch?v=kT38VPxxbv4' ),
	array( 'Fanfare in Es', 'Jan Mul', 'Piet van Mever', 'https://www.youtube.com/watch?v=bKjuDj02c0A' ),
	array( 'Lilo & Stitch', '', 'Peter Kleine Schaars', 'https://www.youtube.com/watch?v=rn8uE8tG5so' ),
	array( 'Peter Gunn', 'Henry Mancini', 'Paul Murtha', 'https://www.youtube.com/watch?v=0mMrROodsxI' ),
	array( 'Beyond the Sea', 'Trenet/Lawrence', 'Frank Bernaerts', 'https://www.youtube.com/watch?v=SEs8zJrj-fo' ),
);

// Filmpjes van de oude Oud Goud-site: titel, toelichting, YouTube-id.
$soli_og_videos = array(
	array( 'Wien bleibt Wien', '', 'kyUFSJfJhNw' ),
	array( 'Oregon', '', 'Xw2BjDdfgX0' ),
	array( 'Ja zuster, nee zuster', '', 'KHzAoM4QP1A' ),
	array( 'Down by the Riverside', '', 'JJwluVyDJzo' ),
	array( 'Vitezny Navrat', '', 'lCmhGZHBF2U' ),
	array( 'Shalom Alechem', 'Austerlitz, 2016', 'ao0zCKKWkTc' ),
	array( 'Havenfestival', '16 augustus 2015', 'Fh5B15tlzco' ),
	array( 'Jaarmarkt Velsen-Zuid', '2015', 'SQLDR7rEPV4' ),
	array( 'Senioren Muziekfestival', 'Mijdrecht, 2014', 'uqdmQrbHzwY' ),
);
?>
<!-- wp:soli/featured-image {"lock":{"move":true,"remove":true}} /-->

<!-- wp:columns {"align":"wide","className":"soli-oud-goud","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide soli-oud-goud">
	<!-- wp:column {"className":"soli-fb-main"} -->
	<div class="wp-block-column soli-fb-main">
		<!-- wp:paragraph {"className":"soli-page-lede"} -->
		<p class="soli-page-lede"><?php esc_html_e( 'Welkom op de informatiepagina van Oud Goud, het seniorenorkest van Muziekvereniging Soli uit Driehuis. Wij zijn een hecht orkest met een gemiddelde leeftijd van 70 jaar.', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Al sinds 1980 maken wij samen muziek en beleven we daar veel plezier aan. Sinds 1 januari 2023 zijn we officieel onderdeel van Muziekvereniging Soli. Onze repetities vinden plaats op woensdagen op oneven weken van 11.00 tot 14.00 uur, met een gezellige lunchpauze tussendoor. Sinds 2024 worden we daarbij begeleid door dirigent Paul Martens. Het draait niet alleen om de muziek, maar ook om het genieten van het samenspelen en de gezelligheid daarbuiten.', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'De Kennemer Harmoniekapel voor ouderen “Oud Goud” werd op 28 mei 1980 in Driehuis opgericht, door senioren die samen actief wilden blijven musiceren.', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Het orkest telt zo’n 35 leden tussen 60 en 85 jaar jong, uit de wijde omtrek: van Castricum tot Hillegom en Zwanenburg. Van hun leeftijd merk je weinig aan het repertoire: klassieke en populaire werken klinken met evenveel plezier en inzet.', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:separator {"className":"soli-og-divider"} -->
		<hr class="wp-block-separator has-alpha-channel-opacity soli-og-divider"/>
		<!-- /wp:separator -->

		<!-- wp:quote {"className":"is-style-soli-quote"} -->
		<blockquote class="wp-block-quote is-style-soli-quote">
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Een gezellige sfeer, maar we oefenen wel serieus.', 'soli-gutenberg-theme' ); ?></p>
			<!-- /wp:paragraph -->
			<cite><?php esc_html_e( 'Kennemer Harmoniekapel Oud Goud', 'soli-gutenberg-theme' ); ?></cite>
		</blockquote>
		<!-- /wp:quote -->

		<!-- wp:heading {"fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Waarom Oud Goud?', 'soli-gutenberg-theme' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
		<div class="wp-block-group">
			<!-- wp:group {"className":"soli-reason","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group soli-reason">
				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"var:preset|font-size|x-large"}}} -->
				<h3 class="wp-block-heading" style="font-size:var(--wp--preset--font-size--x-large)"><?php esc_html_e( 'Samen met leeftijdgenoten', 'soli-gutenberg-theme' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php esc_html_e( 'U beoefent uw hobby met gelijkgestemden, in een ontspannen en muzikale omgeving.', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"soli-reason","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group soli-reason">
				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"var:preset|font-size|x-large"}}} -->
				<h3 class="wp-block-heading" style="font-size:var(--wp--preset--font-size--x-large)"><?php esc_html_e( 'Je bent nooit te oud om te leren', 'soli-gutenberg-theme' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php esc_html_e( 'Oud Goud heeft (zeer) goede muzikanten, en daar steken we graag wat van op.', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"soli-reason","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group soli-reason">
				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"var:preset|font-size|x-large"}}} -->
				<h3 class="wp-block-heading" style="font-size:var(--wp--preset--font-size--x-large)"><?php esc_html_e( 'Wisselend repertoire', 'soli-gutenberg-theme' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php esc_html_e( 'Niet te vaak, maar wel regelmatig: zo blijft er altijd iets nieuws op de lessenaar.', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"soli-reason","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group soli-reason">
				<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"var:preset|font-size|x-large"}}} -->
				<h3 class="wp-block-heading" style="font-size:var(--wp--preset--font-size--x-large)"><?php esc_html_e( 'Een gezamenlijke lunch', 'soli-gutenberg-theme' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php esc_html_e( 'We repeteren op woensdag van 11.00 tot 14.00 uur en lunchen halverwege samen. Naast de muziek draait het om betrokkenheid bij elkaar en bij de vereniging.', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:image {<?php echo Placeholder_Image::id_attr(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"sizeSlug":"large","className":"soli-card-media","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
		<figure class="wp-block-image size-large soli-card-media" style="margin-top:var(--wp--preset--spacing--50)"><img src="<?php echo esc_url( Placeholder_Image::src() ); ?>" alt="<?php esc_attr_e( 'Seniorenorkest Oud Goud tijdens een optreden', 'soli-gutenberg-theme' ); ?>"<?php echo Placeholder_Image::class_attr(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>/><figcaption class="wp-element-caption"><?php esc_html_e( 'Oud Goud: samen muziek maken sinds 1980.', 'soli-gutenberg-theme' ); ?></figcaption></figure>
		<!-- /wp:image -->

		<!-- wp:separator {"className":"soli-og-divider"} -->
		<hr class="wp-block-separator has-alpha-channel-opacity soli-og-divider"/>
		<!-- /wp:separator -->

		<!-- wp:heading {"className":"soli-fact-label","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
		<h2 class="wp-block-heading soli-fact-label" style="margin-top:var(--wp--preset--spacing--40)"><?php esc_html_e( 'Hier speelden we', 'soli-gutenberg-theme' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php esc_html_e( 'Door het jaar heen treden we op bij bijzondere gelegenheden, zoals het Soli Voorjaarsconcert, het V.G.-concert en sfeervolle kerstoptredens.', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:list {"className":"soli-tag-list"} -->
		<ul class="wp-block-list soli-tag-list">
			<!-- wp:list-item -->
			<li><?php esc_html_e( 'Corso Steken Noordwijkerhout', 'soli-gutenberg-theme' ); ?></li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li><?php esc_html_e( 'Voorjaarsconcert Soli', 'soli-gutenberg-theme' ); ?></li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li><?php esc_html_e( 'V.G.-concert', 'soli-gutenberg-theme' ); ?></li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li><?php esc_html_e( 'KBO Hillegom', 'soli-gutenberg-theme' ); ?></li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li><?php esc_html_e( 'De Zonnebloem', 'soli-gutenberg-theme' ); ?></li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li><?php esc_html_e( 'Koffieconcert in de Naaldkerk', 'soli-gutenberg-theme' ); ?></li>
			<!-- /wp:list-item -->
		</ul>
		<!-- /wp:list -->

		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php esc_html_e( 'Oud Goud speelt bij het opsteken van de corsowagens in Noordwijkerhout op 15 april 2026. Paul Martens, de dirigent, steekt zelf ook met leden van zijn orkest St. Cecilia Noordwijkerhout.', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:separator {"className":"soli-og-divider"} -->
		<hr class="wp-block-separator has-alpha-channel-opacity soli-og-divider"/>
		<!-- /wp:separator -->

		<!-- wp:heading {"fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Oud Goud in beeld', 'soli-gutenberg-theme' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:embed {"url":"https://www.youtube.com/watch?v=eOCgBOZz8tM","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
		<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://www.youtube.com/watch?v=eOCgBOZz8tM
</div><figcaption class="wp-element-caption"><?php esc_html_e( 'Oud Goud op het Senioren Muziekfestival in Mijdrecht.', 'soli-gutenberg-theme' ); ?></figcaption></figure>
		<!-- /wp:embed -->

		<!-- wp:heading {"className":"soli-fact-label","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
		<h2 class="wp-block-heading soli-fact-label" style="margin-top:var(--wp--preset--spacing--40)"><?php esc_html_e( 'Meer filmpjes', 'soli-gutenberg-theme' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:list {"className":"soli-og-list"} -->
		<ul class="wp-block-list soli-og-list">
<?php foreach ( $soli_og_videos as $soli_og_video ) : ?>
			<!-- wp:list-item -->
			<li><a href="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . $soli_og_video[2] ); ?>"><?php echo esc_html( $soli_og_video[0] ); ?></a><?php if ( '' !== $soli_og_video[1] ) : ?><br><em><?php echo esc_html( $soli_og_video[1] ); ?></em><?php endif; ?></li>
			<!-- /wp:list-item -->
<?php endforeach; ?>
		</ul>
		<!-- /wp:list -->

		<!-- wp:separator {"className":"soli-og-divider"} -->
		<hr class="wp-block-separator has-alpha-channel-opacity soli-og-divider"/>
		<!-- /wp:separator -->

		<!-- wp:heading {"anchor":"repertoire","fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-x-large-font-size" id="repertoire"><?php esc_html_e( 'Repertoire', 'soli-gutenberg-theme' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php esc_html_e( 'Dit ligt er nu op de lessenaars. Klik op een titel om het stuk te beluisteren.', 'soli-gutenberg-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:list {"className":"soli-og-list soli-og-repertoire"} -->
		<ul class="wp-block-list soli-og-list soli-og-repertoire">
<?php
foreach ( $soli_og_repertoire as $soli_og_piece ) :
	$soli_og_credit = trim(
		$soli_og_piece[1] . ( '' !== $soli_og_piece[1] && '' !== $soli_og_piece[2] ? ' · ' : '' ) . ( '' !== $soli_og_piece[2] ? 'arr. ' . $soli_og_piece[2] : '' )
	);
	?>
			<!-- wp:list-item -->
			<li><?php if ( '' !== $soli_og_piece[3] ) : ?><a href="<?php echo esc_url( $soli_og_piece[3] ); ?>"><?php echo esc_html( $soli_og_piece[0] ); ?></a><?php else : ?><?php echo esc_html( $soli_og_piece[0] ); ?><?php endif; ?><br><em><?php echo esc_html( $soli_og_credit ); ?></em></li>
			<!-- /wp:list-item -->
<?php endforeach; ?>
		</ul>
		<!-- /wp:list -->

		<!-- wp:group {"className":"is-style-soli-card","backgroundColor":"paper","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
		<div class="wp-block-group is-style-soli-card has-paper-background-color has-background" style="margin-top:var(--wp--preset--spacing--50)">
			<!-- wp:paragraph {"className":"soli-eyebrow"} -->
			<p class="soli-eyebrow"><?php esc_html_e( 'Meespelen?', 'soli-gutenberg-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php
			printf(
				/* translators: %s: the instruments the orchestra is looking for, rendered in bold. */
				esc_html__( 'Nieuwe leden zijn van harte welkom! Speelt u een blaasinstrument of slagwerk en wilt u op een ontspannen manier muziek blijven maken? We zoeken vooral %s, maar iedereen die graag musiceert, kan zich aansluiten. Kom gerust eens langs bij een repetitie – u bent welkom.', 'soli-gutenberg-theme' ),
				'<strong>' . esc_html__( 'hoornspelers, hoboïsten, bariton- en tenorsaxofonisten, trompettisten en slagwerkers', 'soli-gutenberg-theme' ) . '</strong>'
			);
			?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php esc_html_e( 'Wilt u meer informatie of een keer komen luisteren? Neem contact met ons op via', 'soli-gutenberg-theme' ); ?> <a href="mailto:oudgoud@soli.nl">oudgoud@soli.nl</a></p>
			<!-- /wp:paragraph -->

			<!-- wp:soli/email-cta <?php echo wp_json_encode( $soli_og_join_cta ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_json_encode returns valid, escaped JSON for the block comment. ?> /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"330px","className":"soli-fb-aside"} -->
	<div class="wp-block-column soli-fb-aside" style="flex-basis:330px">
		<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
		<div class="wp-block-group">
			<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-panel">
				<!-- wp:image {"width":"112px","sizeSlug":"full","linkDestination":"none","align":"center","className":"soli-og-logo"} -->
				<figure class="wp-block-image aligncenter size-full is-resized soli-og-logo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/oud-goud-logo.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Logo van Oud Goud', 'soli-gutenberg-theme' ); ?>" style="width:112px"/></figure>
				<!-- /wp:image -->

				<!-- wp:heading {"style":{"typography":{"fontSize":"22px"}}} -->
				<h2 class="wp-block-heading" style="font-size:22px"><?php esc_html_e( 'Praktisch', 'soli-gutenberg-theme' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:group {"className":"soli-fact-list","layout":{"type":"default"},"style":{"spacing":{"blockGap":"1rem"}}} -->
				<div class="wp-block-group soli-fact-list">
					<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
					<div class="wp-block-group soli-fact">
						<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Dirigent', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">Paul Martens</p><!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->

					<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
					<div class="wp-block-group soli-fact">
						<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Repetitie', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><?php esc_html_e( 'woensdag, oneven weken', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"soli-fact-note"} --><p class="soli-fact-note"><?php esc_html_e( '11.00-14.00 uur, met lunch', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->

					<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
					<div class="wp-block-group soli-fact">
						<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Locatie', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><?php esc_html_e( 'Soli-Muziekcentrum, Kerkpad 83, Santpoort-Noord', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->

					<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
					<div class="wp-block-group soli-fact">
						<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Opgericht', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><?php esc_html_e( '28 mei 1980, Driehuis', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"soli-fact-note"} --><p class="soli-fact-note"><?php esc_html_e( 'onderdeel van Soli sinds 2023', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"is-style-soli-panel soli-setlist","layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-soli-panel soli-setlist">
				<!-- wp:heading {"style":{"typography":{"fontSize":"22px"}}} -->
				<h2 class="wp-block-heading" style="font-size:22px"><?php esc_html_e( 'Op de lessenaars', 'soli-gutenberg-theme' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:list {"ordered":true} -->
				<ol class="wp-block-list">
					<!-- wp:list-item -->
					<li>Beguine Festival</li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li>Donkey Serenade</li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li>Sangre de Artista</li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li>Beyond the Sea</li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li>Peter Gunn</li>
					<!-- /wp:list-item -->
				</ol>
				<!-- /wp:list -->

				<!-- wp:paragraph {"className":"soli-fact-note"} -->
				<p class="soli-fact-note"><?php esc_html_e( 'Uit het studiemateriaal: klassiek en populair door elkaar.', 'soli-gutenberg-theme' ); ?> <a href="#repertoire"><?php esc_html_e( 'Hele repertoire ↓', 'soli-gutenberg-theme' ); ?></a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-panel">
				<!-- wp:heading {"style":{"typography":{"fontSize":"22px"}}} -->
				<h2 class="wp-block-heading" style="font-size:22px"><?php esc_html_e( 'Boeken & contact', 'soli-gutenberg-theme' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php esc_html_e( 'Organiseert u een festival, een muzikaal samenzijn of een ander evenement? Voor een bescheiden bijdrage zijn wij graag van de partij.', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label"><?php esc_html_e( 'Contactcommissie', 'soli-gutenberg-theme' ); ?></p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">Ben Molenaar<br><a href="mailto:oudgoud@soli.nl">oudgoud@soli.nl</a></p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:soli/email-cta <?php echo wp_json_encode( $soli_og_book_cta ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_json_encode returns valid, escaped JSON for the block comment. ?> /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-panel">
				<!-- wp:heading {"style":{"typography":{"fontSize":"22px"}}} -->
				<h2 class="wp-block-heading" style="font-size:22px"><?php esc_html_e( 'Onze dirigent', 'soli-gutenberg-theme' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"soli-og-portrait"} -->
				<figure class="wp-block-image size-full soli-og-portrait"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/oud-goud-dirigent.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Dirigent Paul Martens', 'soli-gutenberg-theme' ); ?>"/></figure>
				<!-- /wp:image -->

				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><?php esc_html_e( 'Paul Martens begon als tienjarige trompettist bij Fanfare St. Joseph in het Limburgse Meers. Na jaren in orkesten door heel Zuid-Limburg en later in de Bollenstreek rondde hij in 2018 zijn studie orkestdirectie aan de Bourdon Hogeschool af. Wat hij wil, is samen met een orkest muziek maken: zo goed mogelijk, in een ontspannen sfeer en met het belang van de muzikant en de vereniging voorop.', 'soli-gutenberg-theme' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
