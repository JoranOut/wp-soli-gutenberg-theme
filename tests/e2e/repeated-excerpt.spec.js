const { test, expect } = require( './fixtures' );

/**
 * A lede (core/post-excerpt) above the post's own content is dropped when it
 * only repeats the opening of that content: Repeated_Excerpt in
 * includes/class-repeated-excerpt.php. Cards in query loops keep their excerpt.
 */

const SHORT = 'Nieuwe poster voor het najaarsconcert!';

const paragraph = ( text ) =>
	`<!-- wp:paragraph --><p>${ text }</p><!-- /wp:paragraph -->`;

// Opens like a Facebook import: the featured-image block renders no text.
const facebookContent = ( text ) =>
	`<!-- wp:soli/featured-image /-->${ paragraph( text ) }`;

const longText = Array.from(
	{ length: 80 },
	( _, i ) => `woord${ i }`
).join( ' ' );

test.describe( 'Repeated excerpt', () => {
	test( 'short post without excerpt: Aankondiging shows no lede', async ( {
		page,
		content,
	} ) => {
		const post = await content.post( {
			title: content.uniqueSlug( 'kort' ),
			content: facebookContent( SHORT ),
			template: 'single-aankondiging',
		} );

		await page.goto( post.link );

		const head = page.locator( '.soli-post-head--poster' );
		await expect( head.locator( '.soli-post-title' ) ).toBeVisible();
		await expect( page.locator( '.soli-post-lede' ) ).toHaveCount( 0 );
		// No empty wrapper left behind: the title closes the head.
		await expect(
			head.locator( ':scope > :last-child' )
		).toHaveClass( /soli-post-title/ );
		await expect(
			page.locator( '.soli-post-content--announcement' )
		).toContainText( SHORT );
	} );

	test( 'long post without excerpt: the trimmed auto excerpt is hidden', async ( {
		page,
		content,
	} ) => {
		const post = await content.post( {
			title: content.uniqueSlug( 'lang' ),
			content: facebookContent( longText ),
			template: 'single-aankondiging',
		} );

		await page.goto( post.link );

		await expect( page.locator( '.soli-post-lede' ) ).toHaveCount( 0 );
		await expect(
			page.locator( '.soli-post-content--announcement' )
		).toContainText( 'woord79' );
	} );

	test( 'hand-written excerpt equal to the opening is hidden', async ( {
		page,
		content,
	} ) => {
		const post = await content.post( {
			title: content.uniqueSlug( 'gelijk' ),
			content: facebookContent( `${ SHORT } Kaarten via de website.` ),
			excerpt: SHORT,
			template: 'single-aankondiging',
		} );

		await page.goto( post.link );

		await expect( page.locator( '.soli-post-lede' ) ).toHaveCount( 0 );
	} );

	test( 'a distinct hand-written excerpt still shows', async ( {
		page,
		content,
	} ) => {
		const lede = 'Het najaarsconcert krijgt een eigen affiche.';
		const post = await content.post( {
			title: content.uniqueSlug( 'anders' ),
			content: facebookContent( SHORT ),
			excerpt: lede,
			template: 'single-aankondiging',
		} );

		await page.goto( post.link );

		await expect( page.locator( '.soli-post-lede' ) ).toHaveText( lede );
		await expect(
			page.locator( '.soli-post-content--announcement' )
		).toContainText( SHORT );
	} );

	test( 'Groepspagina hero drops a lede equal to the opening, keeps a distinct one', async ( {
		page,
		content,
	} ) => {
		const opening = 'Het harmonieorkest repeteert op dinsdag.';
		const same = await content.page( {
			title: content.uniqueSlug( 'groep-gelijk' ),
			content: paragraph( opening ),
			excerpt: opening,
			template: 'page-group',
		} );
		const distinct = await content.page( {
			title: content.uniqueSlug( 'groep-anders' ),
			content: paragraph( opening ),
			excerpt: 'Ons grootste orkest.',
			template: 'page-group',
		} );

		await page.goto( same.link );
		await expect( page.locator( '.soli-group-hero' ) ).toBeVisible();
		await expect( page.locator( '.soli-group-hero-lede' ) ).toHaveCount( 0 );

		await page.goto( distinct.link );
		await expect( page.locator( '.soli-group-hero-lede' ) ).toHaveText(
			'Ons grootste orkest.'
		);
	} );

	test( 'news cards keep the excerpt: the content is not on that page', async ( {
		page,
		content,
	} ) => {
		const category = await content.category();
		await content.post( {
			title: content.uniqueSlug( 'kaart' ),
			content: facebookContent( SHORT ),
			categories: [ category.id ],
			date: '2017-04-01T10:00:00',
		} );

		await page.goto( `/?cat=${ category.id }` );

		await expect(
			page.locator( '.wp-block-post-excerpt', { hasText: SHORT } )
		).toBeVisible();
	} );
} );
