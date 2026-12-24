const { test, expect } = require( './fixtures' );

const SECRET = 'soli-e2e-geheim@example.org';
const GUEST_LINE = 'Log in om de e-mailadressen te zien';

const MARKUP =
	`<!-- wp:paragraph --><p>Openbare tekst</p><!-- /wp:paragraph -->` +
	`<!-- wp:soli/members-only -->` +
	`<!-- wp:paragraph {"className":"soli-e2e-members"} --><p class="soli-e2e-members"><a href="mailto:${ SECRET }">${ SECRET }</a></p><!-- /wp:paragraph -->` +
	`<!-- /wp:soli/members-only -->` +
	`<!-- wp:soli/members-only {"mode":"guests"} -->` +
	`<!-- wp:paragraph {"className":"soli-e2e-guests"} --><p class="soli-e2e-guests"><a href="{login_url}">${ GUEST_LINE }</a></p><!-- /wp:paragraph -->` +
	`<!-- /wp:soli/members-only -->`;

async function testPage( content ) {
	const record = await content.page( {
		title: 'Members-only block E2E',
		content: MARKUP,
	} );

	return { id: record.id, link: record.link, path: new URL( record.link ).pathname };
}

test.describe( 'Members-only block', () => {
	test( 'logged out: members content stays out of the HTML and REST, guest line links to the login', async ( {
		content,
		browser,
	} ) => {
		const { id, link, path } = await testPage( content );

		const context = await browser.newContext( {
			storageState: { cookies: [], origins: [] },
		} );
		const page = await context.newPage();

		const response = await page.goto( path );
		const html = await response.text();
		expect( html ).not.toContain( SECRET );
		expect( html ).not.toContain( '{login_url}' );
		expect( html ).toContain( 'Openbare tekst' );

		await expect( page.locator( '.soli-e2e-members' ) ).toHaveCount( 0 );
		const login = page.locator( '.soli-e2e-guests a' );
		await expect( login ).toHaveText( GUEST_LINE );

		const href = new URL( await login.getAttribute( 'href' ) );
		expect( href.pathname ).toMatch( /wp-login\.php$/ );
		expect( href.searchParams.get( 'redirect_to' ) ).toBe( link );

		const rest = await page.request
			.get( `/?rest_route=/wp/v2/pages/${ id }` )
			.then( ( r ) => r.json() );
		expect( rest.content.rendered ).not.toContain( SECRET );
		expect( rest.content.raw ).toBeUndefined();

		await context.close();
	} );

	test( 'logged in: members content shows and the guest line does not', async ( {
		content,
		page,
	} ) => {
		const { path } = await testPage( content );

		const response = await page.goto( path );
		const html = await response.text();
		expect( html ).not.toContain( GUEST_LINE );

		await expect( page.locator( '.soli-e2e-members a' ) ).toHaveText( SECRET );
		await expect(
			page.locator( '.wp-block-soli-members-only > .soli-e2e-members' )
		).toHaveCount( 1 );
		await expect( page.locator( '.soli-e2e-guests' ) ).toHaveCount( 0 );
	} );
} );
