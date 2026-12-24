<?php
/**
 * Word lid
 *
 * Wervingspagina voor nieuwe leden. Een keuzeblok bovenaan stuurt drie groepen naar hun eigen sectie (muzikanten die een orkest zoeken, kinderen, volwassen beginners); daarna volgen voor iedereen waarom Soli, kosten, aanmelden en veelgestelde vragen. Elke sectie is een eigen band met veel ruimte, zodat de bezoeker één ding tegelijk leest. Gebruik het paginacanvas-sjabloon.
 *
 * @package Soli_Gutenberg_Theme
 */

use Soli\GutenbergTheme\Dino_Image;
use Soli\GutenbergTheme\Placeholder_Image;

$soli_join_mail = static function ( string $button, string $title, string $subject, string $body ): string {
	return '<!-- wp:soli/email-cta ' . wp_json_encode(
		array(
			'buttonText'  => $button,
			'dialogTitle' => $title,
			'to'          => 'opleidingen@soli.nl',
			'subject'     => $subject,
			'body'        => $body,
		)
	) . ' /-->';
};

$soli_join_scene_open = static function ( string $anchor, string $color, string $extra_class = '', string $text_color = '' ): string {
	$class = trim( 'soli-join-scene ' . $extra_class );
	$attrs = array(
		'tagName'         => 'section',
		'align'           => 'full',
		'className'       => $class,
		'backgroundColor' => $color,
	);
	if ( '' !== $text_color ) {
		$attrs['textColor'] = $text_color;
	}
	$attrs += array(
		'layout'          => array( 'type' => 'constrained' ),
		'style'           => array(
			'spacing' => array(
				'padding' => array(
					'top'    => 'var:preset|spacing|70',
					'bottom' => 'var:preset|spacing|70',
					'left'   => 'var:preset|spacing|30',
					'right'  => 'var:preset|spacing|30',
				),
			),
		),
	);
	if ( '' !== $anchor ) {
		$attrs = array( 'anchor' => $anchor ) + $attrs;
	}

	return sprintf(
		'<!-- wp:group %1$s -->' . "\n" . '<section%2$s class="wp-block-group alignfull %3$s%5$s has-%4$s-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--30)">',
		wp_json_encode( $attrs ),
		'' !== $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '',
		esc_attr( $class ),
		esc_attr( $color ),
		'' !== $text_color ? ' has-' . esc_attr( $text_color ) . '-color has-text-color' : ''
	);
};

$soli_join_scene_close = "</section>\n<!-- /wp:group -->";

$soli_join_intro = static function ( string $eyebrow, string $heading, string $lede, string $eyebrow_class = 'soli-eyebrow', string $heading_color = '' ): string {
	$heading_attrs = array( 'fontSize' => 'xx-large' );
	$heading_class = 'wp-block-heading has-xx-large-font-size';
	if ( '' !== $heading_color ) {
		$heading_attrs = array( 'textColor' => $heading_color ) + $heading_attrs;
		$heading_class = 'wp-block-heading has-' . $heading_color . '-color has-text-color has-xx-large-font-size';
	}

	return '<!-- wp:group {"className":"soli-join-intro","layout":{"type":"constrained","contentSize":"680px","justifyContent":"left"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->'
		. '<div class="wp-block-group soli-join-intro">'
		. '<!-- wp:paragraph {"className":"' . $eyebrow_class . '"} --><p class="' . $eyebrow_class . '">' . $eyebrow . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading ' . wp_json_encode( $heading_attrs ) . ' --><h2 class="' . $heading_class . '">' . $heading . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph {"className":"soli-join-lede"} --><p class="soli-join-lede">' . $lede . '</p><!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->';
};

$soli_join_orchestra = static function ( string $name, string $path, string $about, array $tags ): string {
	$items = '';
	foreach ( $tags as $tag ) {
		$items .= '<!-- wp:list-item --><li>' . $tag . '</li><!-- /wp:list-item -->';
	}

	return '<!-- wp:group {"className":"soli-join-ork","layout":{"type":"default"}} -->'
		. '<div class="wp-block-group soli-join-ork">'
		. '<!-- wp:heading {"level":3,"className":"soli-join-ork__name"} --><h3 class="wp-block-heading soli-join-ork__name"><a href="' . esc_url( home_url( $path ) ) . '">' . $name . '</a></h3><!-- /wp:heading -->'
		. '<!-- wp:paragraph {"className":"soli-join-ork__about"} --><p class="soli-join-ork__about">' . $about . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:list {"className":"soli-tag-list soli-join-ork__tags"} --><ul class="wp-block-list soli-tag-list soli-join-ork__tags">' . $items . '</ul><!-- /wp:list -->'
		. '</div><!-- /wp:group -->';
};

$soli_join_route_step = static function ( string $dino, string $when, string $name, string $path, string $text ): string {
	return '<!-- wp:group {"className":"soli-join-route__step","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.35rem"}}} -->'
		. '<div class="wp-block-group soli-join-route__step">'
		. Dino_Image::block( $dino, '', 'soli-join-route__dino' )
		. '<!-- wp:paragraph {"className":"soli-join-route__when"} --><p class="soli-join-route__when">' . $when . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading {"level":3,"className":"soli-join-route__name"} --><h3 class="wp-block-heading soli-join-route__name"><a href="' . esc_url( home_url( $path ) ) . '">' . $name . '</a></h3><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . $text . '</p><!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->';
};

$soli_join_price = static function ( string $label, string $amount, string $unit, array $lines ): string {
	$items = '';
	foreach ( $lines as $line ) {
		$items .= '<!-- wp:list-item --><li>' . $line . '</li><!-- /wp:list-item -->';
	}

	return '<!-- wp:group {"className":"soli-join-price","layout":{"type":"default"}} -->'
		. '<div class="wp-block-group soli-join-price">'
		. '<!-- wp:paragraph {"className":"soli-eyebrow"} --><p class="soli-eyebrow">' . $label . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph {"className":"soli-join-price__amount"} --><p class="soli-join-price__amount">' . $amount . ' <span>' . $unit . '</span></p><!-- /wp:paragraph -->'
		. '<!-- wp:list {"className":"soli-join-price__list"} --><ul class="wp-block-list soli-join-price__list">' . $items . '</ul><!-- /wp:list -->'
		. '</div><!-- /wp:group -->';
};

$soli_join_step = static function ( string $number, string $title, string $text ): string {
	return '<!-- wp:group {"className":"soli-join-step","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->'
		. '<div class="wp-block-group soli-join-step">'
		. '<!-- wp:paragraph {"className":"soli-join-step__number"} --><p class="soli-join-step__number">' . $number . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading {"level":3,"className":"soli-join-step__title"} --><h3 class="wp-block-heading soli-join-step__title">' . $title . '</h3><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . $text . '</p><!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->';
};

$soli_join_faq = static function ( string $question, string $answer, bool $open = false ): string {
	return '<!-- wp:details' . ( $open ? ' {"showContent":true}' : '' ) . ' -->'
		. '<details class="wp-block-details"' . ( $open ? ' open' : '' ) . '><summary>' . $question . '</summary>'
		. $answer
		. '</details><!-- /wp:details -->';
};

$soli_join_p = static function ( string $html ): string {
	return '<!-- wp:paragraph --><p>' . $html . '</p><!-- /wp:paragraph -->';
};

$soli_join_link = static function ( string $path, string $label ): string {
	return '<a href="' . esc_url( home_url( $path ) ) . '">' . $label . '</a>';
};

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup assembled from literals above.
?>
<?php echo $soli_join_scene_open( '', 'cream', 'soli-join-hero' ); ?>

	<!-- wp:group {"align":"wide","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"soli-eyebrow"} -->
		<p class="soli-eyebrow">Word lid van Soli</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":1,"className":"soli-join-title"} -->
		<h1 class="wp-block-heading soli-join-title">Muziek maak je <em>samen</em></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"soli-join-lede"} -->
		<p class="soli-join-lede">Sinds 1909 maken we in Driehuis muziek met elkaar. Zo&rsquo;n 200 leden, van peuter tot senior, in orkesten, ensembles en klassen. Waar begin jij?</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"wide","className":"soli-join-choices","layout":{"type":"grid","minimumColumnWidth":"16rem"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}}} -->
	<div class="wp-block-group alignwide soli-join-choices" style="margin-top:var(--wp--preset--spacing--60)">
		<!-- wp:group {"className":"soli-join-choice","layout":{"type":"default"}} -->
		<div class="wp-block-group soli-join-choice">
			<!-- wp:paragraph {"className":"soli-join-choice__who"} -->
			<p class="soli-join-choice__who">Ik speel al een instrument</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2,"className":"soli-join-choice__title"} -->
			<h2 class="wp-block-heading soli-join-choice__title"><a href="#orkest">Ik zoek een orkest</a></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>Je hebt je B-diploma, bent net verhuisd of zoekt eens iets anders. Kom een avond meespelen, of gewoon luisteren.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"soli-join-choice__go"} -->
			<p class="soli-join-choice__go" aria-hidden="true">Kies je orkest ↓</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"soli-join-choice soli-join-choice--kids","layout":{"type":"default"}} -->
		<div class="wp-block-group soli-join-choice soli-join-choice--kids">
			<!-- wp:paragraph {"className":"soli-join-choice__who"} -->
			<p class="soli-join-choice__who">Voor mijn kind</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2,"className":"soli-join-choice__title"} -->
			<h2 class="wp-block-heading soli-join-choice__title"><a href="#kinderen">Mijn kind wil muziek maken</a></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>Van Muziek op Schoot voor peuters tot het eerste echte orkest. Instrument en lesboeken krijg je in bruikleen.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"soli-join-choice__go"} -->
			<p class="soli-join-choice__go" aria-hidden="true">Bekijk de route ↓</p>
			<!-- /wp:paragraph -->

			<?php echo Dino_Image::block( 'trompet', '', 'soli-join-choice__dino' ); ?>
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"soli-join-choice","layout":{"type":"default"}} -->
		<div class="wp-block-group soli-join-choice">
			<!-- wp:paragraph {"className":"soli-join-choice__who"} -->
			<p class="soli-join-choice__who">Voor mezelf</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2,"className":"soli-join-choice__title"} -->
			<h2 class="wp-block-heading soli-join-choice__title"><a href="#volwassenen">Ik wil een instrument leren</a></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>Ook als volwassene begin je bij de eerste noot, samen met andere beginners. Leeftijd maakt niet uit.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"soli-join-choice__go"} -->
			<p class="soli-join-choice__go" aria-hidden="true">Zo begin je ↓</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:paragraph {"align":"wide","className":"soli-join-hero__note","fontSize":"small","textColor":"muted"} -->
	<p class="alignwide soli-join-hero__note has-muted-color has-text-color has-small-font-size">Twijfel je nog? Marian Miessen, hoofd opleidingen, denkt met je mee: <a href="mailto:opleidingen@soli.nl">opleidingen@soli.nl</a></p>
	<!-- /wp:paragraph -->

<?php echo $soli_join_scene_close; ?>


<?php echo $soli_join_scene_open( 'orkest', 'white' ); ?>

	<?php
	echo $soli_join_intro(
		'Je speelt al',
		'Er staat een stoel voor je klaar',
		'Al een B-diploma, net verhuisd of toe aan iets anders? Speel eerst een avond mee, of kom gewoon luisteren.'
	);
	?>

	<!-- wp:group {"align":"wide","className":"soli-join-orks","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":"0"}}} -->
	<div class="wp-block-group alignwide soli-join-orks" style="margin-top:var(--wp--preset--spacing--60)">
		<?php
		echo $soli_join_orchestra( 'Harmonie orkest', '/orkesten-en-groepen/harmonie-orkest/', 'Van klassieke concourswerken tot pop- en filmmuziek. Speelt in de 1e divisie, onder leiding van Vincent van den Bijlaard, en gaat om de vijf jaar op concours, met een repetitieweekend.', array( 'B-diploma', 'di 19.30' ) );
		echo $soli_join_orchestra( 'Klein Orkest', '/orkesten-en-groepen/klein-orkest/', 'Zo&rsquo;n veertig muzikanten van 15 tot 65 jaar. Pop, film en musical, ook op braderie&euml;n en in caf&eacute;s.', array( 'B-diploma', 'do 19.45' ) );
		echo $soli_join_orchestra( 'Bigband', '/orkesten-en-groepen/bigband/', 'Swing, jazz en filmmuziek, van Skyfall tot Feeling Good. Te horen op het Havenfestival en de Summer Park Sessions.', array( 'wo 20.00, even weken' ) );
		echo $soli_join_orchestra( 'Slagwerkgroep', '/orkesten-en-groepen/slagwerkgroep/', 'Latin grooves, pop en traditioneel slagwerk, op alles van snaredrum tot marimba en soms op cajons of serviesgoed. Iedereen mag een paar keer meedoen, ook zonder ervaring.', array( 'ma 20.00' ) );
		echo $soli_join_orchestra( 'Marsorkest', '/orkesten-en-groepen/marsorkest/', 'Brengt de muziek de straat op: de intocht van de Avondvierdaagse en de aubade op Koningsdag. Muzikanten uit verschillende orkesten lopen mee.', array( 'wo, 1&times; per maand' ) );
		echo $soli_join_orchestra( 'Opleidingsorkest', '/orkesten-en-groepen/opleidingsorkest/', 'Jongeren van 12 tot 18 naast 50-plussers die later begonnen. Jazz, filmmuziek, mars en folk, en vrij in de schoolvakanties.', array( 'A-diploma', 'do 18.30' ) );
		echo $soli_join_orchestra( 'Oud Goud', '/orkesten-en-groepen/oud-goud/', 'Ontspannen musiceren voor senioren in de Kennemer Harmoniekapel, al sinds 1980.', array( 'wo 11.00, oneven weken' ) );
		echo $soli_join_orchestra( 'Funband', '/orkesten-en-groepen/funband/', 'Gezelligheid voorop, van Amsterdamse medley tot happy hardcore.', array( '1&times; per 3 weken' ) );
		?>
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--60)">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-soli-card","backgroundColor":"paper","layout":{"type":"default"},"style":{"dimensions":{"minHeight":"100%"},"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-card has-paper-background-color has-background" style="min-height:100%">
				<!-- wp:paragraph {"className":"soli-eyebrow"} -->
				<p class="soli-eyebrow">Gezocht</p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">We zoeken altijd enthousiaste muzikanten</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p>Kies dus vooral het orkest dat jij leuk vindt. Toch benieuwd waar ze om jouw instrument staan te springen?</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><?php echo $soli_join_link( '/orkesten-en-groepen/vacatures/', 'Bekijk de vacatures →' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-soli-card","backgroundColor":"paper","layout":{"type":"default"},"style":{"dimensions":{"minHeight":"100%"},"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-card has-paper-background-color has-background" style="min-height:100%">
				<!-- wp:paragraph {"className":"soli-eyebrow"} -->
				<p class="soli-eyebrow">Meespelen of luisteren</p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Wanneer kun je langskomen?</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p>Alle repetities staan in de agenda. Zet daar <strong>Alleen concerten</strong> uit en kies je orkest onder <strong>Alle orkesten</strong>. Liever eerst horen hoe het klinkt? Kom naar een repetitie of een concert.</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><?php echo $soli_join_link( '/agenda/', 'Naar de agenda →' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"align":"wide","className":"soli-join-actions","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}}} -->
	<div class="wp-block-group alignwide soli-join-actions" style="margin-top:var(--wp--preset--spacing--50)">
		<?php echo $soli_join_mail( 'Ik wil een keer meespelen →', 'Een keer meespelen bij Soli', 'Ik wil een keer meespelen', "Beste Marian,\n\nIk speel al en kom graag een keer meespelen bij Soli.\n\nNaam:\nInstrument:\nDiploma of niveau:\nOrkest dat me leuk lijkt:\n\nMet vriendelijke groet," ); ?>

		<!-- wp:paragraph {"className":"soli-join-skip","fontSize":"small"} -->
		<p class="soli-join-skip has-small-font-size"><a href="#kosten">Eerst weten wat het kost ↓</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

<?php echo $soli_join_scene_close; ?>


<?php echo $soli_join_scene_open( 'kinderen', 'paper' ); ?>

	<?php
	echo $soli_join_intro(
		'Voor kinderen en hun ouders',
		'Van eerste liedje tot eigen orkest',
		'Bij Soli speelt je kind vanaf de eerste maanden samen met andere kinderen. Elk jaar zet het een stap, tot het meespeelt in de grote orkesten.'
	);
	?>

	<!-- wp:group {"align":"wide","className":"soli-join-route","layout":{"type":"grid","minimumColumnWidth":"12rem"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}}} -->
	<div class="wp-block-group alignwide soli-join-route" style="margin-top:var(--wp--preset--spacing--60)">
		<?php
		echo $soli_join_route_step( 'trom', '1 tot 4 jaar', 'Muziek op Schoot', '/vereniging/muziek-op-schoot/', 'Zingen, bewegen en spelen, met je kleintje op schoot.' );
		echo $soli_join_route_step( 'dwarsfluit', 'Eerste kennismaking', 'Blokfluitklas', '/orkesten-en-groepen/blokfluitklas/', 'Blokfluit spelen, noten lezen en alle instrumenten van Soli leren kennen.' );
		echo $soli_join_route_step( 'klarinet', 'Vanaf 9 jaar', 'Muziekles en opstapklas', '/orkesten-en-groepen/opstapklas/', 'Les op een blaas- of slaginstrument. Na zo&rsquo;n drie maanden speelt je kind al mee.' );
		echo $soli_join_route_step( 'saxofoon-geel', 'Na een jaar', 'Samenspelklas', '/orkesten-en-groepen/samenspelklas/', 'Op weg naar het HaFaBra A-diploma, met echte concerten.' );
		echo $soli_join_route_step( 'trombone', 'Met A-diploma', 'Opleidingsorkest', '/orkesten-en-groepen/opleidingsorkest/', 'Samen met volwassenen op weg naar het B-diploma en de grote orkesten.' );
		?>
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--60)">
		<!-- wp:column {"width":"45%"} -->
		<div class="wp-block-column" style="flex-basis:45%">
			<!-- wp:group {"className":"is-style-soli-panel","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
			<div class="wp-block-group is-style-soli-panel">
				<!-- wp:heading -->
				<h2 class="wp-block-heading">Goed om te weten</h2>
				<!-- /wp:heading -->

				<!-- wp:list {"className":"soli-join-checks"} -->
				<ul class="wp-block-list soli-join-checks">
					<!-- wp:list-item --><li>We verbinden je kind met een docent. De les is gewoon bij ons in het muziekcentrum.</li><!-- /wp:list-item -->
					<!-- wp:list-item --><li>Je kind leent een instrument en lesboeken van Soli, dus je hoeft niets duurs te kopen.</li><!-- /wp:list-item -->
					<!-- wp:list-item --><li>Soli betaalt de theorielessen en de examens.</li><!-- /wp:list-item -->
					<!-- wp:list-item --><li>Je kind werkt toe naar landelijk erkende HaFaBra-diploma&rsquo;s.</li><!-- /wp:list-item -->
					<!-- wp:list-item --><li>Woon je in Velsen? Dan krijg je tot &euro; 150 lesgeld terug via de subsidie die Soli aanvraagt.</li><!-- /wp:list-item -->
					<!-- wp:list-item --><li><?php echo $soli_join_link( '/vereniging/in-veilige-handen/', 'Wie met kinderen werkt, heeft een VOG en houdt zich aan een gedragscode. Er zijn vertrouwenspersonen en een meldprotocol.' ); ?></li><!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"55%"} -->
		<div class="wp-block-column" style="flex-basis:55%">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading">Liever trommelen of dansen?</h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>In de <?php echo $soli_join_link( '/orkesten-en-groepen/slagwerkklas/', 'slagwerkklas' ); ?> leer je trommelen op maandagavond, met les in eigen huis. Bij het <?php echo $soli_join_link( '/orkesten-en-groepen/twirlteam/', 'TwirlTeam' ); ?> combineer je dans, gymnastiek en de baton, vanaf 7 jaar. De eerste vier twirllessen zijn gratis.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"align":"wide","className":"soli-join-actions","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}}} -->
	<div class="wp-block-group alignwide soli-join-actions" style="margin-top:var(--wp--preset--spacing--50)">
		<?php echo $soli_join_mail( 'Meld je kind aan →', 'Mijn kind wil muziek maken', 'Aanmelding kind', "Beste Marian,\n\nMijn kind wil graag muziek maken bij Soli.\n\nNaam kind:\nLeeftijd:\nInstrument (of nog geen idee):\n\nMet vriendelijke groet," ); ?>

		<!-- wp:paragraph {"className":"soli-join-skip","fontSize":"small"} -->
		<p class="soli-join-skip has-small-font-size"><a href="#muziekles">Hoe werkt muziekles en wat kost het? ↓</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

<?php echo $soli_join_scene_close; ?>


<?php echo $soli_join_scene_open( 'volwassenen', 'white' ); ?>

	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60","top":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
			<?php
			echo $soli_join_intro(
				'Voor volwassenen',
				'Nooit te oud voor je eerste noot',
				'In de volwassenen opstapklas speel je vanaf je eerste lessen samen met andere volwassen beginners. Een uur per week, op donderdagavond, onder leiding van Jeroen Huijbens.'
			);
			?>

			<!-- wp:paragraph -->
			<p>Daarnaast neem je les bij een docent. Wij verbinden je met een docent, en de les is gewoon in ons muziekcentrum. Met je A-diploma op zak schuif je door naar het opleidingsorkest, waar 50-plussers die later begonnen naast jongeren van 12 zitten.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p>Speelde je vroeger al? Dan kun je vaak meteen in een orkest instromen. <a href="#orkest">Bekijk de orkesten ↑</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
			<!-- wp:image {<?php echo Placeholder_Image::id_attr(); ?>"sizeSlug":"large","aspectRatio":"4/3","scale":"cover","className":"soli-card-media"} -->
			<figure class="wp-block-image size-large soli-card-media"><img src="<?php echo esc_url( Placeholder_Image::src() ); ?>" alt="Volwassen beginners van Soli tijdens een repetitie"<?php echo Placeholder_Image::class_attr(); ?> style="aspect-ratio:4/3;object-fit:cover"/></figure>
			<!-- /wp:image -->

			<!-- wp:group {"className":"soli-fact-list soli-join-facts","layout":{"type":"grid","columnCount":2},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}}} -->
			<div class="wp-block-group soli-fact-list soli-join-facts" style="margin-top:var(--wp--preset--spacing--40)">
				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label">Samenspelen</p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">donderdag 19.45 uur</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label">Muziekles</p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">meestal 30 minuten per week</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label">Instrument</p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value">in bruikleen</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"soli-fact","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
				<div class="wp-block-group soli-fact">
					<!-- wp:paragraph {"className":"soli-fact-label"} --><p class="soli-fact-label">Waar</p><!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"soli-fact-value"} --><p class="soli-fact-value"><?php echo $soli_join_link( '/vereniging/muziekcentrum/', 'Kerkpad 83, naast station Driehuis' ); ?></p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"align":"wide","className":"soli-join-actions","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}}} -->
	<div class="wp-block-group alignwide soli-join-actions" style="margin-top:var(--wp--preset--spacing--50)">
		<?php echo $soli_join_mail( 'Ik wil beginnen →', 'Een instrument leren bij Soli', 'Ik wil een instrument leren', "Beste Marian,\n\nIk wil graag een instrument leren spelen bij Soli.\n\nNaam:\nInstrument (of nog geen idee):\nErvaring:\n\nMet vriendelijke groet," ); ?>

		<!-- wp:paragraph {"className":"soli-join-skip","fontSize":"small"} -->
		<p class="soli-join-skip has-small-font-size"><a href="#muziekles">Hoe werkt muziekles en wat kost het? ↓</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

<?php echo $soli_join_scene_close; ?>


<?php echo $soli_join_scene_open( 'waarom', 'maroon', 'soli-join-why', 'white' ); ?>

	<?php echo $soli_join_intro( 'Waarom Soli', 'Meer dan een uurtje muziek per week', 'Naast je wekelijkse repetitie krijg je er dit bij.', 'soli-eyebrow-gold', 'white' ); ?>

	<!-- wp:group {"align":"wide","className":"soli-join-stats","layout":{"type":"grid","minimumColumnWidth":"11rem"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}}} -->
	<div class="wp-block-group alignwide soli-join-stats" style="margin-top:var(--wp--preset--spacing--60)">
		<!-- wp:paragraph {"className":"soli-join-stat"} --><p class="soli-join-stat"><strong>1909</strong> opgericht in Driehuis</p><!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"soli-join-stat"} --><p class="soli-join-stat"><strong>&plusmn;200</strong> leden, van peuter tot senior</p><!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"soli-join-stat"} --><p class="soli-join-stat"><strong>13</strong> orkesten, ensembles en groepen</p><!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"soli-join-stat"} --><p class="soli-join-stat"><strong>&euro; 0</strong> voor je instrument</p><!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"wide","className":"soli-join-reasons","layout":{"type":"grid","minimumColumnWidth":"18rem"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}}} -->
	<div class="wp-block-group alignwide soli-join-reasons" style="margin-top:var(--wp--preset--spacing--60)">
		<!-- wp:group {"className":"soli-reason","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group soli-reason">
			<!-- wp:heading {"level":3,"textColor":"white"} --><h3 class="wp-block-heading has-white-color has-text-color">Samen leer je sneller</h3><!-- /wp:heading -->
			<!-- wp:paragraph --><p>Wat je in de les leert, pas je dezelfde week toe in een orkest. Je hoort elkaar, je let op de dirigent, en je speelt beter dan je in je eentje zou doen.</p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"soli-reason","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group soli-reason">
			<!-- wp:heading {"level":3,"textColor":"white"} --><h3 class="wp-block-heading has-white-color has-text-color">Geen dure aankoop vooraf</h3><!-- /wp:heading -->
			<!-- wp:paragraph --><p>Een klarinet of trompet kost honderden euro&rsquo;s. Bij Soli leen je hem, zolang je lid bent. Zo ontdek je eerst of het instrument bij je past.</p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"soli-reason","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group soli-reason">
			<!-- wp:heading {"level":3,"textColor":"white"} --><h3 class="wp-block-heading has-white-color has-text-color">Erkende diploma&rsquo;s</h3><!-- /wp:heading -->
			<!-- wp:paragraph --><p>Je docent leidt je op voor de HaFaBra-diploma&rsquo;s A, B en verder. Soli betaalt je theorieles en examens.</p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"soli-reason","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group soli-reason">
			<!-- wp:heading {"level":3,"textColor":"white"} --><h3 class="wp-block-heading has-white-color has-text-color">Een club om bij te horen</h3><!-- /wp:heading -->
			<!-- wp:paragraph --><p>Het voorjaarsconcert, het kerstconcert op tweede kerstdag, marsoptredens en klusdagen in ons eigen muziekcentrum. Ben je nieuw in de buurt, dan leer je hier snel mensen kennen.</p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"soli-reason","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
		<div class="wp-block-group soli-reason">
			<!-- wp:heading {"level":3,"textColor":"white"} --><h3 class="wp-block-heading has-white-color has-text-color">Gezamenlijke activiteiten</h3><!-- /wp:heading -->
			<!-- wp:paragraph --><p>Soli is meer dan repeteren. De feestcommissie organiseert barbecues, feestavonden en gezellige uitjes. Voor de jeugd is er het <?php echo $soli_join_link( '/vereniging/jat/', 'JAT' ); ?>, met disco, speurtochten en zwemuitjes.</p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

<?php echo $soli_join_scene_close; ?>


<?php echo $soli_join_scene_open( 'muziekles', 'paper' ); ?>

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60","top":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"42%"} -->
		<div class="wp-block-column" style="flex-basis:42%">
			<?php echo $soli_join_intro( 'Zo werkt muziekles', 'Les krijg je van een docent. De rest regelt Soli.', 'Soli geeft zelf geen les. Je neemt les bij een docent, en die bepaalt ook wat het kost. We begeleiden je wel gedurende je opleidingstraject.' ); ?>

			<!-- wp:group {"className":"soli-join-lesson-price","layout":{"type":"default"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"0.5rem"}}} -->
			<div class="wp-block-group soli-join-lesson-price" style="margin-top:var(--wp--preset--spacing--50)">
				<!-- wp:paragraph {"className":"soli-eyebrow"} --><p class="soli-eyebrow">Meestal</p><!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"soli-join-price__amount"} --><p class="soli-join-price__amount">30 min <span>per week</span></p><!-- /wp:paragraph -->
				<!-- wp:paragraph --><p>Een docent rekent meestal zo&rsquo;n &euro; 50 per uur, dus ongeveer &euro; 25 per les. Je betaalt de docent rechtstreeks.</p><!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"58%"} -->
		<div class="wp-block-column" style="flex-basis:58%">
			<!-- wp:group {"className":"soli-join-helps","layout":{"type":"grid","minimumColumnWidth":"15rem"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
			<div class="wp-block-group soli-join-helps">
				<?php
				$soli_join_helps = array(
					array( 'We verbinden je met een docent', 'Vertel wat je wilt spelen, dan brengen we je in contact met een docent die bij je past.' ),
					array( 'Les in ons gebouw', 'Docenten geven les in het Soli Muziekcentrum, naast station Driehuis.' ),
					array( 'Een groep voor elk niveau', 'Van opstapklas tot harmonie: je speelt vanaf het begin samen met anderen.' ),
					array( 'We begeleiden je', 'Marian Miessen, hoofd opleidingen, helpt je van de eerste les tot je diploma.' ),
					array( 'Wij betalen je examens', 'Theorieles en examens voor je HaFaBra-diploma kosten je niets.' ),
					array( 'Een instrument te leen', 'Je krijgt een instrument in bruikleen, zolang je lid bent.' ),
				);
				foreach ( $soli_join_helps as $soli_join_help ) {
					echo '<!-- wp:group {"className":"soli-reason","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.35rem"}}} -->'
						. '<div class="wp-block-group soli-reason">'
						. '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . $soli_join_help[0] . '</h3><!-- /wp:heading -->'
						. '<!-- wp:paragraph --><p>' . $soli_join_help[1] . '</p><!-- /wp:paragraph -->'
						. '</div><!-- /wp:group -->';
				}
				?>
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:paragraph {"align":"wide","fontSize":"small","textColor":"muted","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
	<p class="alignwide has-muted-color has-text-color has-small-font-size" style="margin-top:var(--wp--preset--spacing--50)">Woon je in Velsen? Soli vraagt elk jaar subsidie aan bij de gemeente, waarmee je tot &euro; 150 lesgeld terugkrijgt. <?php echo $soli_join_link( '/vereniging/muzieklessen/', 'Meer over muzieklessen →' ); ?></p>
	<!-- /wp:paragraph -->

<?php echo $soli_join_scene_close; ?>


<?php echo $soli_join_scene_open( 'kosten', 'white' ); ?>

	<?php echo $soli_join_intro( 'Kosten', 'Wat kost het?', 'De contributie betaal je aan Soli. Muziekles betaal je aan je docent, die het tarief zelf bepaalt. Wij verbinden je met een docent.' ); ?>

	<!-- wp:group {"align":"wide","className":"soli-join-prices","layout":{"type":"grid","minimumColumnWidth":"17rem"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}}} -->
	<div class="wp-block-group alignwide soli-join-prices" style="margin-top:var(--wp--preset--spacing--60)">
		<?php
		echo $soli_join_price(
			'Contributie',
			'&euro; 15',
			'per maand',
			array(
				'&euro; 12,50 tot 18 jaar en vanaf 65 jaar',
				'&euro; 30 per gezin met drie of meer leden',
				'&euro; 7,50 voor Stil Orkest, Funband en Oud Goud',
			)
		);
		echo $soli_join_price(
			'Muziekles, bij je docent',
			'&plusmn; &euro; 25',
			'per les',
			array(
				'Wij verbinden je met een docent die bij je past',
				'Je docent bepaalt het tarief, meestal rond &euro; 50 per uur',
				'Een les duurt meestal 30 minuten',
				'Leden uit Velsen krijgen tot &euro; 150 subsidie terug',
			)
		);
		echo $soli_join_price(
			'Gratis voor leden',
			'&euro; 0',
			'extra',
			array(
				'Instrument en lesboeken in bruikleen, zolang de voorraad strekt',
				'Theorieles en examens, die betaalt Soli',
				'Meespelen in alle orkesten en samenspelgroepen',
			)
		);
		?>
	</div>
	<!-- /wp:group -->

	<!-- wp:paragraph {"align":"wide","fontSize":"small","textColor":"muted","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
	<p class="alignwide has-muted-color has-text-color has-small-font-size" style="margin-top:var(--wp--preset--spacing--40)">Onderhoudsmiddelen, rieten en schade aan je instrument zijn voor eigen rekening. Betalen kan per maand of met automatische incasso. <?php echo $soli_join_link( '/vereniging/lidmaatschap/', 'Alles over het lidmaatschap →' ); ?></p>
	<!-- /wp:paragraph -->

<?php echo $soli_join_scene_close; ?>


<?php echo $soli_join_scene_open( 'aanmelden', 'paper' ); ?>

	<?php echo $soli_join_intro( 'Aanmelden', 'Zo word je lid', 'Je hoeft niets te beslissen voordat je bent komen kijken.' ); ?>

	<!-- wp:group {"align":"wide","className":"soli-join-steps","layout":{"type":"grid","minimumColumnWidth":"16rem"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}}} -->
	<div class="wp-block-group alignwide soli-join-steps" style="margin-top:var(--wp--preset--spacing--60)">
		<?php
		echo $soli_join_step( '1', 'Stuur ons een mailtje', 'Mail naar <a href="mailto:opleidingen@soli.nl">opleidingen@soli.nl</a> wie je bent en wat je speelt of wilt leren. Marian Miessen of iemand van het orkest mailt je terug.' );
		echo $soli_join_step( '2', 'Kom luisteren of meespelen', 'Je komt naar een repetitie in het Soli Muziekcentrum, om te luisteren of om mee te spelen. Bevalt het, dan zoeken we een instrument en verbinden we je, als je dat wilt, met een docent.' );
		echo $soli_join_step( '3', 'Vul het aanmeldformulier in', 'Stuur het naar de <a href="mailto:ledenadministratie@soli.nl">ledenadministratie</a>. Zijn je instrument en je plek geregeld, dan krijg je een bevestiging en ben je lid.' );
		?>
	</div>
	<!-- /wp:group -->

	<!-- wp:list {"className":"soli-tag-list soli-join-downloads","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
	<ul style="margin-top:var(--wp--preset--spacing--50)" class="wp-block-list soli-tag-list soli-join-downloads">
		<!-- wp:list-item --><li><a href="https://www.soli.nl/wp-content/uploads/Aanmeldingsformulier-2023-V15.docx">Aanmeldingsformulier (Word)</a></li><!-- /wp:list-item -->
	</ul>
	<!-- /wp:list -->

<?php echo $soli_join_scene_close; ?>


<?php echo $soli_join_scene_open( 'vragen', 'white' ); ?>

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60","top":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"36%"} -->
		<div class="wp-block-column" style="flex-basis:36%">
			<?php echo $soli_join_intro( 'Vragen', 'Wat mensen ons vaak vragen', 'Staat je vraag er niet bij? Mail <a href="mailto:opleidingen@soli.nl">opleidingen@soli.nl</a>.' ); ?>
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"64%"} -->
		<div class="wp-block-column" style="flex-basis:64%">
			<!-- wp:group {"className":"soli-details soli-join-faq","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
			<div class="wp-block-group soli-details soli-join-faq">
				<?php
				echo $soli_join_faq(
					'Moet ik al een instrument kunnen spelen?',
					$soli_join_p( 'Nee, dat hoeft niet. Kinderen vanaf 9 jaar en volwassenen beginnen bij de eerste noot: je krijgt les en speelt vanaf het begin mee in een opstapklas. Speel je al, dan zoeken we samen een orkest dat bij je niveau past.' ),
					true
				);
				echo $soli_join_faq(
					'Mag ik eerst komen kijken?',
					$soli_join_p( 'Natuurlijk. Speel een avond mee, of kom luisteren bij een repetitie of een concert. Wil je twirlen? Dan zijn de eerste vier lessen bij het TwirlTeam gratis.' )
					. $soli_join_p( $soli_join_link( '/agenda/', 'Bekijk de agenda →' ) )
				);
				echo $soli_join_faq(
					'Geeft Soli zelf muziekles?',
					$soli_join_p( 'Nee, de les krijg je van een docent. Die bepaalt ook het tarief: meestal is het een half uur per week, voor zo&rsquo;n &euro; 50 per uur. Je betaalt de docent zelf.' )
					. $soli_join_p( 'Soli verbindt je met een docent, en de lessen zijn gewoon in ons muziekcentrum. Je theorielessen en examens betaalt Soli.' )
				);
				echo $soli_join_faq(
					'Moet ik een instrument kopen?',
					$soli_join_p( 'Nee. Zolang er een op voorraad is, leen je bij Soli een instrument en je lesboeken. Onderhoudsmiddelen, rieten en eventuele schade betaal je zelf. Heb je al een instrument, dan neem je dat mee.' )
					. $soli_join_p( $soli_join_link( '/vereniging/instrumenten/', 'Meer over instrumenten →' ) )
				);
				echo $soli_join_faq(
					'Welke instrumenten kan ik bij Soli spelen?',
					$soli_join_p( 'Vooral blaasinstrumenten en slagwerk: dwarsfluit, hobo, fagot, klarinet, saxofoon, trompet, hoorn, trombone, bariton en euphonium, en slagwerk van snaredrum tot marimba.' )
					. $soli_join_p( 'Er kan ook meer. In de Bigband spelen bijvoorbeeld piano en gitaar mee. Speel jij iets anders? Mail ons, dan kijken we samen waar je past.' )
				);
				echo $soli_join_faq(
					'Vanaf welke leeftijd kan mijn kind meedoen?',
					$soli_join_p( 'Al heel jong. Muziek op Schoot is voor kinderen van 1 tot 4 jaar, samen met een ouder of grootouder. Twirlen kan vanaf 7 jaar, en vanaf 9 jaar kan je kind les nemen op een blaas- of slaginstrument.' )
				);
				echo $soli_join_faq(
					'Ben ik niet te oud om te beginnen?',
					$soli_join_p( 'Nee hoor. In de volwassenen opstapklas en het opleidingsorkest zitten 50-plussers die pas later een instrument zijn gaan spelen. En voor senioren is er Oud Goud.' )
				);
				echo $soli_join_faq(
					'Hoeveel tijd kost het?',
					$soli_join_p( 'Reken op &eacute;&eacute;n repetitie per week, een les van meestal een half uur en wat oefenen thuis. Daar komen een paar keer per jaar concerten en optredens bij.' )
				);
				echo $soli_join_faq(
					'Wat verwacht Soli van leden?',
					$soli_join_p( 'Soli draait op vrijwilligers, dus we rekenen ook op jou. Je komt naar de repetities, helpt bij acties zoals de hyacintenverkoop en de Anjercollecte, steekt een handje toe op een klusdag en gaat zuinig om met je instrument, uniform en bladmuziek.' )
				);
				echo $soli_join_faq(
					'Kan ik weer stoppen?',
					$soli_join_p( 'Ja. Stuur een mail of brief naar de ledenadministratie, dan stopt je lidmaatschap op de eerste van de volgende maand. Leerlingen schrijven zich wel in voor een heel schooljaar.' )
				);
				echo $soli_join_faq(
					'Waar repeteren jullie?',
					$soli_join_p( 'In het Soli Muziekcentrum aan het Kerkpad 83 in Santpoort-Noord, pal naast station Driehuis.' )
					. $soli_join_p( $soli_join_link( '/vereniging/muziekcentrum/', 'Route naar het Muziekcentrum →' ) )
				);
				?>
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

<?php echo $soli_join_scene_close; ?>


<!-- wp:group {"tagName":"section","align":"full","className":"soli-join-scene","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|70","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}}} -->
<section class="wp-block-group alignfull soli-join-scene" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--30)">
	<!-- wp:group {"align":"wide","className":"is-style-soli-card soli-card-ink","backgroundColor":"ink","textColor":"cream","layout":{"type":"constrained","contentSize":"640px"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}}} -->
	<div class="wp-block-group alignwide is-style-soli-card soli-card-ink has-cream-color has-ink-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)">
		<!-- wp:paragraph {"align":"center","className":"soli-eyebrow-gold"} -->
		<p class="has-text-align-center soli-eyebrow-gold">Elke week repetities in Driehuis</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"textAlign":"center","textColor":"white","fontSize":"xx-large"} -->
		<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color has-xx-large-font-size">Kom een keer langs</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
		<p class="has-text-align-center has-large-font-size">E&eacute;n mailtje is genoeg. We spreken een avond met je af en zorgen dat er iemand op je wacht.</p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-group">
			<?php echo $soli_join_mail( 'Ik kom een keer langs →', 'Kennismaken met Soli', 'Ik wil kennismaken met Soli', "Beste Marian,\n\nIk wil graag een keer langskomen bij Soli.\n\nNaam:\nLeeftijd:\nIk speel al / ik wil leren spelen:\nInstrument:\n\nMet vriendelijke groet," ); ?>
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"align":"center","fontSize":"small"} -->
		<p class="has-text-align-center has-small-font-size">Of mail zelf: <a href="mailto:opleidingen@soli.nl">opleidingen@soli.nl</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
<?php
// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
