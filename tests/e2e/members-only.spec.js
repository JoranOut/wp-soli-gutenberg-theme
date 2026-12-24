const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );

/**
 * Mijn Soli carries `members_only` in the content manifest; the initializer
 * stores it as `_soli_members_only` and Members_Only keeps the page away from
 * logged-out visitors.
 */
test.describe( 'Members-only page, logged out', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	test( 'redirects to the login with a way back', async ( { request } ) => {
		const response = await request.get( '/mijn-pagina/', {
			maxRedirects: 0,
		} );

		expect( response.status() ).toBe( 302 );

		const location = response.headers().location;
		expect( location ).toContain( 'wp-login.php' );
		expect(
			new URL( location ).searchParams.get( 'redirect_to' )
		).toMatch( /\/mijn-pagina\/$/ );
		expect( await response.text() ).not.toContain( 'Vertrouwenspersonen' );
	} );

	test( 'REST exposes no content', async ( { request } ) => {
		const pages = await request
			.get( '/?rest_route=/wp/v2/pages&slug=mijn-pagina' )
			.then( ( r ) => r.json() );

		expect( pages ).toHaveLength( 1 );
		expect( pages[ 0 ].content.rendered ).toBe( '' );
		expect( pages[ 0 ].excerpt.rendered ).toBe( '' );
	} );

	test( 'an ordinary page stays public', async ( { request } ) => {
		const response = await request.get( '/contact/', { maxRedirects: 0 } );

		expect( response.status() ).toBe( 200 );
	} );
} );

test.describe( 'Members-only page, logged in', () => {
	test( 'renders for a member', async ( { page } ) => {
		const response = await page.goto( '/mijn-pagina/' );

		expect( response.status() ).toBe( 200 );
		await expect(
			page.getByRole( 'heading', { name: 'Welkom op Mijn Soli' } )
		).toBeVisible();
		await expect( page.getByText( 'Rian Schelvis' ) ).toBeVisible();
	} );
} );
