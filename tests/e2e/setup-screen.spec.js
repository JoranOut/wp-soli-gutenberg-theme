const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );

/**
 * Weergave → Soli setup: the wp-admin entry point to Site_Initializer.
 *
 * The seeded site already has every page from the manifest, so running the
 * initializer here doubles as the idempotency check: it must report zero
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

		// 36 manifest pages + 17 groups + home.
		await expect( page.getByText( '54 van de 54' ) ).toBeVisible();

		// Pages init-pages just created must compare equal to their files,
		// or every site would list its whole structure as changed.
		await expect( page.locator( '.soli-setup-overwrite' ) ).toContainText(
			'komen overeen met de themaversie'
		);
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
				params: {
					per_page: 100,
					status: 'publish',
					_fields: 'id,slug',
				},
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
		expect( pages.length ).toBeGreaterThanOrEqual( 51 );

		const withReference = pages
			.filter( ( item ) =>
				item.content.raw.includes( '<!-- wp:pattern ' )
			)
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

	test( 'gives a group page without a photo the placeholder, imported once', async ( {
		admin,
		page,
		requestUtils,
	} ) => {
		const [ group ] = await requestUtils.rest( {
			path: '/wp/v2/pages',
			params: { slug: 'klein-orkest', _fields: 'id,link,featured_media' },
		} );
		const original = group.featured_media;

		await requestUtils.rest( {
			method: 'POST',
			path: `/wp/v2/pages/${ group.id }`,
			data: { featured_media: 0 },
		} );

		const placeholders = async () =>
			(
				await requestUtils.rest( {
					path: '/wp/v2/media',
					params: {
						search: 'Tijdelijke afbeelding',
						per_page: 100,
						_fields: 'id,source_url',
					},
				} )
			).filter( ( item ) =>
				item.source_url.includes( 'soli-tijdelijke-afbeelding' )
			);

		try {
			await visit( admin );
			await page
				.getByRole( 'button', { name: 'Paginastructuur aanmaken' } )
				.click();
			await expect( page.locator( '.notice-success' ) ).toContainText(
				'klein-orkest (tijdelijke afbeelding)'
			);

			// setup.sh and the specs above already ran init-pages, so a
			// second copy would show up here.
			const media = await placeholders();
			expect( media ).toHaveLength( 1 );

			const [ after ] = await requestUtils.rest( {
				path: '/wp/v2/pages',
				params: { slug: 'klein-orkest', _fields: 'featured_media' },
			} );
			expect( after.featured_media ).toBe( media[ 0 ].id );

			// seed-demo leaves the real news post alone, so it keeps the placeholder.
			const [ concours ] = await requestUtils.rest( {
				path: '/wp/v2/posts',
				params: {
					slug: 'op-weg-naar-het-concours-2020',
					_fields: 'featured_media',
				},
			} );
			expect( concours.featured_media ).toBe( media[ 0 ].id );

			await page.goto( group.link );
			await expect(
				page.locator(
					'.soli-group-hero img.wp-block-cover__image-background'
				)
			).toHaveAttribute( 'src', /soli-tijdelijke-afbeelding/ );
		} finally {
			await requestUtils.rest( {
				method: 'POST',
				path: `/wp/v2/pages/${ group.id }`,
				data: { featured_media: original },
			} );
		}
	} );

	test( 'puts an edited page back to the theme version and keeps a revision', async ( {
		admin,
		page,
		requestUtils,
	} ) => {
		const contact = ( await sitePagesRaw( requestUtils ) ).find(
			( item ) => item.slug === 'contact'
		);
		const original = contact.content.raw;
		const marker = 'soli-e2e-bewerkt-in-de-editor';

		await requestUtils.rest( {
			method: 'POST',
			path: `/wp/v2/pages/${ contact.id }`,
			data: {
				content: `${ original }\n<!-- wp:paragraph --><p>${ marker }</p><!-- /wp:paragraph -->`,
			},
		} );

		try {
			await visit( admin );
			const card = page.locator( '.soli-setup-overwrite' );
			const box = card.locator(
				'input[name="soli_overwrite[]"][value="contact"]'
			);
			await expect( box ).not.toBeChecked();

			await box.check();
			await card
				.locator( 'input[name="soli_overwrite_confirm"]' )
				.check();
			await card
				.getByRole( 'button', { name: 'Aangevinkte items vervangen' } )
				.click();

			await expect( page.locator( '.notice-success' ) ).toContainText(
				'Vervangen door de themaversie: contact'
			);
			await expect(
				page.locator(
					'input[name="soli_overwrite[]"][value="contact"]'
				)
			).toHaveCount( 0 );

			const restored = ( await sitePagesRaw( requestUtils ) ).find(
				( item ) => item.slug === 'contact'
			);
			expect( restored.id ).toBe( contact.id );
			expect( restored.content.raw ).not.toContain( marker );

			const revisions = await requestUtils.rest( {
				path: `/wp/v2/pages/${ contact.id }/revisions`,
				params: { context: 'edit', per_page: 100, _fields: 'content' },
			} );
			expect(
				revisions.some( ( revision ) =>
					revision.content.raw.includes( marker )
				)
			).toBe( true );
		} finally {
			await requestUtils.rest( {
				method: 'POST',
				path: `/wp/v2/pages/${ contact.id }`,
				data: { content: original },
			} );
		}
	} );

	test( 'overwrites nothing without the confirmation', async ( {
		admin,
		page,
		requestUtils,
	} ) => {
		const contact = ( await sitePagesRaw( requestUtils ) ).find(
			( item ) => item.slug === 'contact'
		);
		const original = contact.content.raw;
		const edited = `${ original }\n<!-- wp:paragraph --><p>soli-e2e-blijft-staan</p><!-- /wp:paragraph -->`;

		await requestUtils.rest( {
			method: 'POST',
			path: `/wp/v2/pages/${ contact.id }`,
			data: { content: edited },
		} );

		try {
			await visit( admin );
			const card = page.locator( '.soli-setup-overwrite' );
			await card
				.locator( 'input[name="soli_overwrite[]"][value="contact"]' )
				.check();

			// The browser blocks the submit through `required`; the server must too.
			await card
				.locator( 'input[name="soli_overwrite_confirm"]' )
				.evaluate( ( input ) => input.removeAttribute( 'required' ) );
			await card
				.getByRole( 'button', { name: 'Aangevinkte items vervangen' } )
				.click();

			await expect(
				page.locator( '.notice-warning', {
					hasText: 'Niets vervangen',
				} )
			).toContainText( 'Niets vervangen' );
			const after = ( await sitePagesRaw( requestUtils ) ).find(
				( item ) => item.slug === 'contact'
			);
			expect( after.content.raw ).toContain( 'soli-e2e-blijft-staan' );
		} finally {
			await requestUtils.rest( {
				method: 'POST',
				path: `/wp/v2/pages/${ contact.id }`,
				data: { content: original },
			} );
		}
	} );

	test( 'creates no taken without the taken plugin', async ( {
		admin,
		page,
	} ) => {
		// The tests env has no plugins, so soli_taak is not registered.
		await visit( admin );
		await page.getByRole( 'button', { name: 'Taken aanmaken' } ).click();

		// Filtered: the floor leg also shows the core update nag as a warning.
		await expect(
			page.locator( '.notice-warning', {
				hasText: 'Geen taken aangemaakt',
			} )
		).toContainText( 'activeer eerst de plugin wp-soli-taken-plugin' );
	} );

	test( 'creates no FAQs without the FAQ plugin', async ( {
		admin,
		page,
	} ) => {
		await visit( admin );
		await page
			.getByRole( 'button', { name: 'Veelgestelde vragen aanmaken' } )
			.click();

		await expect(
			page.locator( '.notice-warning', {
				hasText: 'Geen veelgestelde vragen aangemaakt',
			} )
		).toContainText( 'activeer eerst de plugin wp-soli-faq-plugin' );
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
		await expect( page.locator( 'body' ) ).toContainText(
			/link.*verlopen|link you followed has expired/i
		);
	} );
} );
