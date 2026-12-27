const { test, expect } = require( './fixtures' );

/**
 * Data-driven content blocks that render purely from attributes:
 * soli/concert-details, soli/flyer-callout, soli/program-list, plus the
 * adjacency-driven soli/post-nav on the single template.
 *
 * Each test publishes its own holder page through the `content` fixture, which
 * cleans up per test and assigns explicit slugs (see tests/e2e/fixtures.js).
 */
test.describe( 'Soli content blocks', () => {
	const publishPage = async ( content, title, markup ) => {
		const holder = await content.page( { title, content: markup } );

		return new URL( holder.link ).pathname;
	};

	test( 'concert-details renders a facts table and drops empty rows', async ( {
		page,
		content,
	} ) => {
		const markup =
			`<!-- wp:soli/concert-details {"rows":[` +
			`{"label":"Datum","value":"Zaterdag 11 april"},` +
			`{"label":"Locatie","value":"Soli Muziekcentrum"},` +
			`{"label":"","value":""}]} /-->`;
		const path = await publishPage(
			content,
			'Concert details E2E',
			markup
		);
		await page.goto( path );

		const table = page.locator( '.soli-concert-details-table' );
		await expect( table ).toBeVisible();
		// Third row had no label/value → filtered out server-side.
		await expect( table.locator( 'tbody tr' ) ).toHaveCount( 2 );
		await expect( table.locator( 'th' ).first() ).toHaveText( 'Datum' );
		await expect( table.locator( 'td' ).first() ).toContainText(
			'Zaterdag 11 april'
		);
	} );

	test( 'audio names the track after its file and reports a file that will not play', async ( {
		page,
		content,
	} ) => {
		const markup =
			'<!-- wp:soli/audio {"url":"/wp-content/uploads/bestaat-niet/07%20Feeling%20good.mp3","caption":"Live in het Soli Muziekcentrum"} /-->';
		const path = await publishPage( content, 'Audio E2E', markup );
		await page.goto( path );

		const player = page.locator( '.wp-block-soli-audio' );
		// The leading track number is dropped from the file name.
		await expect( player.locator( '.soli-audio__title' ) ).toHaveText( 'Feeling good' );
		await expect( player.locator( '.soli-audio__caption' ) ).toHaveText(
			'Live in het Soli Muziekcentrum'
		);
		await expect( player ).toHaveClass( /is-ready/ );
		await expect( player.locator( 'audio' ) ).toBeHidden();

		await expect( player.locator( '.soli-audio__error' ) ).toBeVisible();
		await expect(
			player.getByRole( 'button', { name: 'Afspelen: Feeling good' } )
		).toBeDisabled();
	} );

	test( 'flyer-callout renders a link card that opens in a new tab', async ( {
		page,
		content,
	} ) => {
		const markup =
			`<!-- wp:soli/flyer-callout {"eyebrow":"Flyer","title":"Najaarsconcert",` +
			`"cta":"Bekijk de flyer","url":"https://example.com/flyer","opensInNewTab":true} /-->`;
		const path = await publishPage( content, 'Flyer callout E2E', markup );
		await page.goto( path );

		const link = page.locator( '.soli-flyer-callout__link' );
		await expect( link ).toHaveAttribute(
			'href',
			'https://example.com/flyer'
		);
		await expect( link ).toHaveAttribute( 'target', '_blank' );
		await expect( link ).toHaveAttribute( 'rel', /noopener/ );
		await expect(
			link.locator( '.soli-flyer-callout__eyebrow' )
		).toHaveText( 'Flyer' );
		await expect( link.locator( '.soli-flyer-callout__title' ) ).toHaveText(
			'Najaarsconcert'
		);
		await expect( link.locator( '.soli-flyer-callout__cta' ) ).toHaveText(
			'Bekijk de flyer'
		);
	} );

	test( 'program-list renders pill items and drops empty entries', async ( {
		page,
		content,
	} ) => {
		const markup =
			`<!-- wp:soli/program-list {"items":["Ouverture 1812","In the Hall of the Mountain King","","Bolero"]} /-->`;
		const path = await publishPage( content, 'Program list E2E', markup );
		await page.goto( path );

		const list = page.locator( '.soli-program-list' );
		await expect( list ).toBeVisible();
		// Empty middle item filtered out → 3 items.
		await expect( list.locator( '.soli-program-list__item' ) ).toHaveCount(
			3
		);
		await expect(
			list.locator( '.soli-program-list__text' ).first()
		).toHaveText( 'Ouverture 1812' );
		await expect(
			list.locator( '.soli-program-list__dot' ).first()
		).toBeAttached();
	} );

	test( 'post-nav shows previous/next adjacent posts on a single post', async ( {
		page,
		content,
	} ) => {
		// Adjacency is date-ordered over every post on the site and cannot be
		// scoped to a category, so the three posts must be consecutive in time
		// with nothing between them, hence a publish window reserved for this
		// test (see uniqueWindow in tests/e2e/fixtures.js).
		const label = content.uniqueSlug( 'postnav' );
		const window = content.uniqueWindow();
		const older = await content.post( {
			title: `${ label } Ouder`,
			date: window.at( 0 ),
		} );
		const middle = await content.post( {
			title: `${ label } Midden`,
			date: window.at( 60 ),
		} );
		const newer = await content.post( {
			title: `${ label } Nieuwer`,
			date: window.at( 120 ),
		} );

		await page.goto( new URL( middle.link ).pathname );

		const nav = page.locator( '.soli-post-nav' );
		await expect( nav ).toBeVisible();

		const prev = nav.locator( '.soli-post-nav__card--prev' );
		const next = nav.locator( '.soli-post-nav__card--next' );

		await expect( prev ).toHaveAttribute(
			'href',
			new RegExp( new URL( older.link ).pathname )
		);
		await expect( prev ).toContainText( `${ label } Ouder` );
		await expect( prev ).toContainText( 'Ouder bericht' );

		await expect( next ).toHaveAttribute(
			'href',
			new RegExp( new URL( newer.link ).pathname )
		);
		await expect( next ).toContainText( `${ label } Nieuwer` );
		await expect( next ).toContainText( 'Nieuwer bericht' );
	} );

	test( 'uploaded videos and other providers get the framed screen', async ( {
		page,
		content,
	} ) => {
		const markup =
			'<!-- wp:video -->' +
			'<figure class="wp-block-video"><video controls src="/wp-content/uploads/soli-e2e.mp4"></video>' +
			'<figcaption class="wp-element-caption">Upload</figcaption></figure>' +
			'<!-- /wp:video -->' +
			'<!-- wp:embed {"url":"https://vimeo.com/76979871","type":"video","providerNameSlug":"vimeo","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->' +
			'<figure class="wp-block-embed is-type-video is-provider-vimeo wp-block-embed-vimeo wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">\nhttps://vimeo.com/76979871\n</div></figure>' +
			'<!-- /wp:embed -->';
		const path = await publishPage( content, 'Video frame E2E', markup );
		await page.goto( path );

		for ( const frame of [
			page.locator( '.wp-block-video video' ),
			page.locator( '.wp-block-embed-vimeo .wp-block-embed__wrapper' ),
		] ) {
			await expect( frame ).toHaveCSS( 'border-top-left-radius', '10px' );
			await expect( frame ).toHaveCSS( 'overflow', 'hidden' );
		}
		await expect(
			page.locator( '.wp-block-video .wp-element-caption' )
		).toHaveCSS( 'text-align', 'left' );
	} );
} );
