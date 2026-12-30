const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );

test.describe( 'Word lid page', () => {
	test( 'each chooser tile jumps to a section that exists', async ( {
		page,
	} ) => {
		await page.goto( '/word-lid/' );

		const tiles = page.locator( '.soli-join-choice__title a' );
		await expect( tiles ).toHaveCount( 3 );

		for ( const href of await tiles.evaluateAll( ( links ) =>
			links.map( ( link ) => link.getAttribute( 'href' ) )
		) ) {
			await expect( page.locator( href ) ).toHaveCount( 1 );
		}
	} );

	test( 'the whole tile is clickable', async ( { page } ) => {
		await page.goto( '/word-lid/' );

		// A real mouse click on the tile body, away from the title: the title
		// link's overlay must catch it. Centred first, so the sticky header
		// does not cover it.
		const go = page
			.locator( '.soli-join-choice', { hasText: 'Ik zoek een orkest' } )
			.locator( '.soli-join-choice__go' );
		await go.evaluate( ( el ) =>
			el.scrollIntoView( { block: 'center', behavior: 'instant' } )
		);
		const box = await go.boundingBox();
		await page.mouse.click( box.x + 10, box.y + box.height / 2 );

		await expect( page ).toHaveURL( /#orkest$/ );
		await expect(
			page.locator( '#orkest .soli-join-intro h2' )
		).toBeInViewport();
	} );

	test( 'every in-page link has a target', async ( { page } ) => {
		await page.goto( '/word-lid/' );

		for ( const href of await page
			.locator( '.entry-content a[href^="#"], main a[href^="#"]' )
			.evaluateAll( ( links ) =>
				links.map( ( link ) => link.getAttribute( 'href' ) )
			) ) {
			await expect( page.locator( href ) ).toHaveCount( 1 );
		}
	} );

	test( 'lessons, fees, steps and questions are on the page', async ( {
		page,
	} ) => {
		await page.goto( '/word-lid/' );

		await expect(
			page.locator( '#muziekles .soli-join-helps .soli-reason' )
		).toHaveCount( 6 );

		await expect( page.locator( '#kosten .soli-join-price' ) ).toHaveCount(
			3
		);
		await expect(
			page.locator( '#aanmelden .soli-join-step' )
		).toHaveCount( 3 );
		// The questions themselves come from wp-soli-faq-plugin, which the
		// tests environment does not load.
		await expect( page.locator( '#vragen h2' ) ).toContainText(
			'Wat mensen ons vaak vragen'
		);
	} );

	test( 'the header button leads here', async ( { page } ) => {
		await page.goto( '/' );
		await expect(
			page.locator( '.soli-header-cta a', { hasText: 'Word lid' } )
		).toHaveAttribute( 'href', /\/word-lid\/$/ );
	} );
} );
