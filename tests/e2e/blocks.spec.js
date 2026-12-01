const { test, expect } = require( './fixtures' );

// Narrow viewport → 1 tile per view → 2 pages for a 2-tile slider.
test.use( { viewport: { width: 480, height: 900 } } );

test.describe( 'Soli blocks', () => {
	/**
	 * A slider page over two group pages, all created per test by the `content`
	 * fixture — which also gives them explicit slugs, so two parallel workers
	 * cannot be handed the same URL (see tests/e2e/fixtures.js).
	 *
	 * @param {Object} content The content fixture.
	 * @return {Promise<{path: string, nameA: string, slugA: string}>} Page path
	 *         plus the first group's title and slug, for the card assertions.
	 */
	async function sliderPage( content ) {
		const nameA = `${ content.uniqueSlug( 'testgroep' ) } A`;
		const groupA = await content.page( { title: nameA } );
		const groupB = await content.page( {
			title: `${ content.uniqueSlug( 'testgroep' ) } B`,
		} );

		const markup =
			`<!-- wp:soli/group-slider {"autoplay":0} -->` +
			`<!-- wp:soli/group-card {"pageId":${ groupA.id },"rehearsal":"ma · 20:00"} /-->` +
			`<!-- wp:soli/group-card {"pageId":${ groupB.id },"rehearsal":"di · 20:00"} /-->` +
			`<!-- /wp:soli/group-slider -->` +
			`<!-- wp:soli/group-card {"pageId":${ groupA.id },"rehearsal":"ma · 20:00"} /-->`;

		const holder = await content.page( {
			title: 'Blocks E2E',
			content: markup,
		} );

		return {
			path: new URL( holder.link ).pathname,
			nameA,
			slugA: groupA.slug,
		};
	}

	test( 'group card renders title, pill and link', async ( {
		page,
		content,
	} ) => {
		const { path, nameA, slugA } = await sliderPage( content );
		await page.goto( path );

		const card = page.locator( '.wp-block-soli-group-card.soli-og-card' );
		await expect( card ).toHaveCount( 1 );
		await expect( card.locator( '.soli-og-card-name' ) ).toHaveText( nameA );
		await expect( card.locator( '.soli-og-card-meta' ) ).toContainText(
			'ma · 20:00'
		);
		await expect( card ).toHaveAttribute( 'href', new RegExp( slugA ) );
	} );

	test( 'group slider renders tiles and chips and advances on next', async ( {
		page,
		content,
	} ) => {
		const { path } = await sliderPage( content );
		await page.goto( path );

		const slider = page.locator( '.wp-block-soli-group-slider' );
		await expect( slider.locator( '.soli-tile' ) ).toHaveCount( 2 );
		await expect( slider.locator( '.soli-slider-chip' ) ).toHaveCount( 2 );

		// 1 tile per view at 480px → 2 pages.
		await expect( slider.locator( '.soli-slider-total' ) ).toHaveText( '2' );
		await expect( slider.locator( '.soli-slider-current' ) ).toHaveText( '1' );

		await slider.locator( '.soli-slider-btn.next' ).click();

		// Shutter closes, track shifts under cover, counter updates.
		await expect( slider.locator( '.soli-slider-current' ) ).toHaveText( '2' );
		await expect( slider.locator( '.soli-slider-chip' ).nth( 1 ) ).toHaveClass(
			/is-active/
		);
	} );

	test( 'group card is insertable in the editor', async ( {
		admin,
		editor,
		page,
	} ) => {
		await admin.createNewPost( { postType: 'page' } );
		await editor.insertBlock( { name: 'soli/group-card' } );

		const block = editor.canvas.locator( '[data-type="soli/group-card"]' );
		await expect( block ).toBeVisible();
		// Placeholder with page picker (label is locale-dependent).
		await expect(
			block.locator( '.components-placeholder input[role="combobox"]' )
		).toBeVisible();
	} );
} );

test.describe( 'Soli group cards only show public pages', () => {
	// Visitors: no admin cookies, so the editor stand-in stays hidden too.
	test.use( { storageState: { cookies: [], origins: [] } } );

	/**
	 * A holder page with one card and a two-card slider over `target`
	 * and a valid group page.
	 *
	 * @param {Object} content The content fixture.
	 * @param {Object} target  The post the cards point at.
	 * @return {Promise<{path: string, validName: string}>} Holder path and the valid page's title.
	 */
	async function holderFor( content, target ) {
		const validName = `${ content.uniqueSlug( 'testgroep' ) } geldig`;
		const valid = await content.page( { title: validName } );

		const holder = await content.page( {
			title: 'Visibility E2E',
			content:
				`<!-- wp:soli/group-card {"pageId":${ target.id }} /-->` +
				`<!-- wp:soli/group-slider {"autoplay":0} -->` +
				`<!-- wp:soli/group-card {"pageId":${ valid.id }} /-->` +
				`<!-- wp:soli/group-card {"pageId":${ target.id }} /-->` +
				`<!-- /wp:soli/group-slider -->`,
		} );

		return { path: new URL( holder.link ).pathname, validName };
	}

	async function expectHidden( page, path, validName, secret ) {
		await page.goto( path );

		// The valid page still renders, so the page itself is not broken.
		await expect(
			page.locator( '.soli-tile-name', { hasText: validName } )
		).toHaveCount( 1 );
		// Core's page list in the navigation shows any page title, so the
		// title check is scoped to the blocks; the body text must not leak anywhere.
		await expect(
			page.locator( '.wp-block-soli-group-slider' )
		).not.toContainText( secret );
		await expect( page.locator( 'body' ) ).not.toContainText(
			`Tekst ${ secret }`
		);
		await expect( page.locator( '.soli-og-card' ) ).toHaveCount( 0 );
		await expect( page.locator( '.soli-tile' ) ).toHaveCount( 1 );
		// One valid card left: no slider, no chips.
		await expect( page.locator( '.soli-slider-chip' ) ).toHaveCount( 0 );
	}

	test( 'a card pointing at a post renders nothing', async ( {
		page,
		content,
	} ) => {
		const secret = content.uniqueSlug( 'geheime-mededeling' );
		const post = await content.post( {
			title: `Titel ${ secret }`,
			content: `<!-- wp:paragraph --><p>Tekst ${ secret }</p><!-- /wp:paragraph -->`,
		} );
		const { path, validName } = await holderFor( content, post );

		await expectHidden( page, path, validName, secret );
	} );

	test( 'a card pointing at a password-protected page renders nothing', async ( {
		page,
		content,
	} ) => {
		const secret = content.uniqueSlug( 'besloten-pagina' );
		const locked = await content.page( {
			title: `Titel ${ secret }`,
			content: `<!-- wp:paragraph --><p>Tekst ${ secret }</p><!-- /wp:paragraph -->`,
			password: 'geheim',
		} );
		const { path, validName } = await holderFor( content, locked );

		await expectHidden( page, path, validName, secret );
	} );
} );
