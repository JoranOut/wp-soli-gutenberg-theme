const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );

test.describe( 'Soli patterns', () => {
	test( 'front page renders the home patterns', async ( { page } ) => {
		await page.goto( '/' );

		// Hero.
		await expect(
			page.locator( 'h1', { hasText: 'Samen muziek' } )
		).toBeVisible();

		// Welcome section.
		await expect(
			page.locator( 'h2', { hasText: 'Welkom bij Soli.' } )
		).toBeVisible();

		// Agenda teaser: soli/event-view-list from wp-soli-event-plugin. Without
		// the plugin the block renders nothing and the band hides itself.
		await expect( page.getByText( 'Voorbeeldweergave' ) ).toHaveCount( 0 );
		const teaser = page.locator( '.soli-event-section', {
			hasText: 'Binnenkort in de agenda',
		} );
		if ( await teaser.locator( '[data-events_per_page]' ).count() ) {
			await expect( teaser ).toBeVisible();
		} else {
			await expect( teaser ).toBeHidden();
		}

		// Group slider with the seeded groups. The seed fills it with every
		// orchestra/ensemble, so assert a working carousel with several tiles
		// rather than an exact count that changes when the group list does.
		const slider = page.locator( '.wp-block-soli-group-slider' );
		await expect( slider.locator( '.soli-tile' ).first() ).toBeVisible();
		expect(
			await slider.locator( '.soli-tile' ).count()
		).toBeGreaterThanOrEqual( 4 );

		// News section with seeded posts.
		await expect(
			page.locator( 'h2', { hasText: 'Vers van de repetitie' } )
		).toBeVisible();
	} );

	test( 'orkesten overview and group detail pages render', async ( {
		page,
	} ) => {
		await page.goto( '/orkesten-en-groepen/' );
		await expect(
			page.locator( 'h1', { hasText: 'Orkesten en groepen' } )
		).toBeVisible();

		// The pattern resolves the seeded group pages by slug, so the overview
		// must show real linked cards; an empty catalogue is a regression.
		await expect( page.locator( 'a.soli-og-card' ).first() ).toBeVisible();
		expect(
			await page.locator( 'a.soli-og-card' ).count()
		).toBeGreaterThanOrEqual( 10 );

		await page.goto( '/orkesten-en-groepen/funband/' );
		await expect(
			page.locator( 'h1', { hasText: 'Funband' } )
		).toBeVisible();
		await expect(
			page.locator( 'h2', { hasText: 'Praktisch' } )
		).toBeVisible();
	} );

	test( 'bigband page leads with the video stage', async ( { page } ) => {
		await page.goto( '/orkesten-en-groepen/bigband/' );

		const stage = page.locator( '.soli-video-stage' );
		await expect(
			stage.locator( 'h1', { hasText: 'Bigband' } )
		).toBeVisible();
		await expect(
			stage.locator( '.wp-block-embed-youtube' )
		).toBeVisible();

		// The canvas template renders no title of its own, so a second h1
		// means the page fell back to the Groepspagina hero.
		await expect( page.locator( 'h1' ) ).toHaveCount( 1 );

		await expect(
			page.locator( '.soli-video-ticket .soli-fact' )
		).toHaveCount( 4 );
		await expect( page.locator( '.soli-setlist li' ) ).toHaveCount( 5 );

		// Both promo buttons point at anchors that exist on the page.
		const promo = page.locator( '.soli-promo-band' );
		for ( const href of [ '#bigband-meespelen', '#bigband-video' ] ) {
			await expect(
				promo.locator( `a[href="${ href }"]` )
			).toBeVisible();
			await expect( page.locator( href ) ).toHaveCount( 1 );
		}
	} );

	test( 'every video embed gets the framed screen', async ( { page } ) => {
		// Harmonie uses a plain core/embed with no theme class, so the frame
		// must come from the global video styling.
		await page.goto( '/orkesten-en-groepen/harmonie-orkest/' );
		const wrapper = page.locator(
			'.wp-block-embed.is-type-video .wp-block-embed__wrapper'
		);
		await expect( wrapper ).toHaveCSS( 'border-top-left-radius', '10px' );
		await expect( wrapper ).toHaveCSS( 'overflow', 'hidden' );
		await expect(
			page.locator( '.wp-block-embed.is-type-video .wp-element-caption' )
		).toHaveCSS( 'text-align', 'left' );
	} );

	test( 'YouTube embeds load from youtube-nocookie.com', async ( {
		page,
	} ) => {
		await page.goto( '/orkesten-en-groepen/harmonie-orkest/' );
		const iframe = page.locator( '.wp-block-embed-youtube iframe' );
		await expect( iframe ).toHaveCount( 1 );

		const src = new URL( await iframe.getAttribute( 'src' ) );
		expect( src.host ).toBe( 'www.youtube-nocookie.com' );
		expect( src.pathname ).toBe( '/embed/5it8rQ8PrdQ' );
		// oEmbed's own query parameters survive the rewrite.
		expect( src.searchParams.get( 'feature' ) ).toBe( 'oembed' );
	} );

	test( 'vereniging sends prospective members to the Word lid page', async ( {
		page,
	} ) => {
		await page.goto( '/vereniging/' );
		await expect( page.locator( '#lid-worden' ) ).toHaveCount( 0 );
		await expect(
			page.locator( 'a', { hasText: 'Waarom lid worden' } )
		).toHaveAttribute( 'href', /\/word-lid\/$/ );
	} );

	test( 'reusable patterns are registered, one-off page content is not', async ( {
		requestUtils,
	} ) => {
		const patterns = await requestUtils.rest( {
			path: '/wp/v2/block-patterns/patterns',
		} );
		const names = patterns.map( ( p ) => p.name );

		for ( const slug of [
			'soli-gutenberg-theme/hero-concert',
			'soli-gutenberg-theme/home-welcome',
			'soli-gutenberg-theme/home-news',
			'soli-gutenberg-theme/group-section',
			'soli-gutenberg-theme/page-group',
			'soli-gutenberg-theme/post-content-announcement',
		] ) {
			expect( names ).toContain( slug );
		}

		// The setup content in content/pages/ must stay out of the inserter
		// and the new-page pattern modal.
		const oneOff = names.filter(
			( name ) =>
				name.startsWith( 'soli-gutenberg-theme/page-' ) &&
				name !== 'soli-gutenberg-theme/page-group'
		);
		expect( oneOff ).toEqual( [] );
	} );
} );
