const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );

/**
 * Weergave → Soli setup: the wp-admin entry point to Site_Initializer.
 *
 * The seeded site already has every page from the manifest, so running the
 * initializer here doubles as the idempotency check — it must report zero
 * created and never duplicate a page.
 */
test.describe( 'Soli setup screen', () => {
	// The heal test rewrites a manifest page, which the idempotency test
	// would otherwise count as work done.
	test.describe.configure( { mode: 'serial' } );

	const visit = ( admin ) =>
		admin.visitAdminPage( 'themes.php', 'page=soli-setup' );

	const sitePagesRaw = ( requestUtils ) =>
		requestUtils.rest( {
			path: '/wp/v2/pages',
			params: {
				per_page: 100,
				context: 'edit',
				_fields: 'id,slug,content',
			},
		} );

	test( 'renders under Appearance with both actions', async ( {
		admin,
		page,
	} ) => {
		await visit( admin );

		await expect(
			page.getByRole( 'heading', { name: 'Soli setup' } )
		).toBeVisible();
		await expect(
			page.getByRole( 'button', { name: 'Paginastructuur aanmaken' } )
		).toBeVisible();
		await expect(
			page.getByRole( 'button', { name: 'Demo-inhoud toevoegen' } )
		).toBeVisible();
	} );

	test( 'reports the seeded site as complete', async ( { admin, page } ) => {
		await visit( admin );

		// 21 manifest pages + 17 groups + home.
		await expect(
			page.getByText( '39 van de 39' )
		).toBeVisible();
	} );

	test( 'running it again creates nothing and duplicates nothing', async ( {
		admin,
		page,
		requestUtils,
	} ) => {
		// Scratch pages from other specs are excluded: they come and go while
		// this runs, and a raw total would make the comparison depend on the
		// timing of unrelated tests rather than on the initializer.
		const sitePages = async () => {
			const pages = await requestUtils.rest( {
				path: '/wp/v2/pages',
				params: { per_page: 100, status: 'publish', _fields: 'id,slug' },
			} );

			return pages.filter(
				( item ) => ! item.slug.startsWith( 'soli-e2e-' )
			);
		};

		const before = await sitePages();

		await visit( admin );
		await page
			.getByRole( 'button', { name: 'Paginastructuur aanmaken' } )
			.click();

		await expect( page.locator( '.notice-success' ) ).toContainText(
			'0 aangemaakt'
		);

		const after = await sitePages();
		expect( after.length ).toBe( before.length );
	} );

	test( 'every created page owns its blocks instead of a pattern reference', async ( {
		requestUtils,
	} ) => {
		const pages = ( await sitePagesRaw( requestUtils ) ).filter(
			( item ) => ! item.slug.startsWith( 'soli-e2e-' )
		);
		expect( pages.length ).toBeGreaterThanOrEqual( 39 );

		const withReference = pages
			.filter( ( item ) => item.content.raw.includes( '<!-- wp:pattern ' ) )
			.map( ( item ) => item.slug );
		expect( withReference ).toEqual( [] );

		const bestuur = pages.find( ( item ) => item.slug === 'bestuur' );
		expect( bestuur.content.raw ).toContain( 'soli-page-title' );

		// Rendered after the group pages exist, so the cards carry real IDs.
		const overview = pages.find(
			( item ) => item.slug === 'orkesten-en-groepen'
		);
		expect( overview.content.raw ).toMatch(
			/<!-- wp:soli\/group-card \{"pageId":\d+/
		);
	} );

	test( 'expands a pattern reference left by an older setup run', async ( {
		admin,
		page,
		requestUtils,
	} ) => {
		const eregalerij = ( await sitePagesRaw( requestUtils ) ).find(
			( item ) => item.slug === 'eregalerij'
		);
		const original = eregalerij.content.raw;

		// page-eregalerij is no longer a registered pattern, so this is the
		// state that would render an empty page.
		await requestUtils.rest( {
			method: 'POST',
			path: `/wp/v2/pages/${ eregalerij.id }`,
			data: {
				content:
					'<!-- wp:pattern {"slug":"soli-gutenberg-theme/page-eregalerij"} /-->',
			},
		} );

		try {
			await visit( admin );
			await page
				.getByRole( 'button', { name: 'Paginastructuur aanmaken' } )
				.click();

			await expect( page.locator( '.notice-success' ) ).toContainText(
				'eregalerij (patroonverwijzing uitgeklapt)'
			);

			const healed = ( await sitePagesRaw( requestUtils ) ).find(
				( item ) => item.slug === 'eregalerij'
			);
			expect( healed.content.raw ).not.toContain( '<!-- wp:pattern ' );
			expect( healed.content.raw ).toContain( 'Eregalerij' );
		} finally {
			await requestUtils.rest( {
				method: 'POST',
				path: `/wp/v2/pages/${ eregalerij.id }`,
				data: { content: original },
			} );
		}
	} );

	test( 'rejects a submission without a valid nonce', async ( {
		admin,
		page,
	} ) => {
		await visit( admin );

		// Strip the nonce the way a cross-site POST would arrive without one.
		await page.evaluate( () => {
			document
				.querySelectorAll( 'input[name="_wpnonce"]' )
				.forEach( ( input ) => input.remove() );
		} );

		await page
			.getByRole( 'button', { name: 'Paginastructuur aanmaken' } )
			.click();

		// check_admin_referer() halts with WordPress's standard failure screen.
		await expect( page.locator( 'body' ) ).toContainText( /link.*verlopen|link you followed has expired/i );
	} );
} );
