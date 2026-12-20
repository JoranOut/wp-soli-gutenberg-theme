const { test, expect } = require( './fixtures' );

/**
 * The top bar starts below the admin bar and the menu bar below the top bar.
 * Both bars scroll away with the page; the menu bar sticks flush to the top.
 */

const measure = ( page ) =>
	page.evaluate( () => {
		const header = document.querySelector( '.soli-header' );
		const topbar = document.querySelector( '.soli-topbar' ).getBoundingClientRect();
		const bar = document.getElementById( 'wpadminbar' );
		return {
			header: Math.round( header.getBoundingClientRect().top ),
			topbarTop: Math.round( topbar.top ),
			topbarBottom: Math.round( topbar.bottom ),
			barBottom: bar
				? Math.round( bar.getBoundingClientRect().bottom )
				: null,
		};
	} );

const scrollDown = async ( page ) => {
	await page.evaluate( () => window.scrollTo( 0, 600 ) );
	await expect
		.poll( () => page.evaluate( () => window.scrollY ) )
		.toBeGreaterThan( 0 );
};

test.describe( 'Sticky header, logged in', () => {
	for ( const [ width, barHeight ] of [
		[ 1280, 32 ],
		[ 700, 46 ],
		[ 390, 46 ],
	] ) {
		test( `starts below the admin bar and sticks at the top at ${ width }px wide`, async ( {
			page,
		} ) => {
			await page.setViewportSize( { width, height: 800 } );
			await page.goto( '/' );

			const top = await measure( page );
			expect( top.barBottom ).toBe( barHeight );
			expect( top.topbarTop ).toBe( barHeight );
			expect( top.header ).toBe( top.topbarBottom );

			await scrollDown( page );

			const scrolled = await measure( page );
			expect( scrolled.header ).toBe( 0 );
			expect( scrolled.topbarBottom ).toBeLessThanOrEqual( 0 );
			expect( scrolled.barBottom ).toBeLessThanOrEqual( 0 );
		} );
	}
} );

test.describe( 'Sticky header, logged out', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	test( 'sticks flush at the top', async ( { page } ) => {
		await page.setViewportSize( { width: 1280, height: 800 } );
		await page.goto( '/' );
		await scrollDown( page );

		const { header, topbarBottom, barBottom } = await measure( page );
		expect( barBottom ).toBeNull();
		expect( topbarBottom ).toBeLessThanOrEqual( 0 );
		expect( header ).toBe( 0 );
	} );
} );
