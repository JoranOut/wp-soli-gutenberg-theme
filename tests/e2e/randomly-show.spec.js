const crypto = require( 'crypto' );
const { test, expect } = require( './fixtures' );

const POSTS = 18;

/**
 * Mirrors render.php: the post is shown when md5("soli-randomly-show:{id}")
 * (first 8 hex digits) is divisible by the odds.
 *
 * @param {number} id   Post ID.
 * @param {number} odds N in "1 in N".
 * @return {boolean} Whether the inner blocks render for this post.
 */
function shown( id, odds ) {
	const hash = crypto
		.createHash( 'md5' )
		.update( `soli-randomly-show:${ id }` )
		.digest( 'hex' );

	return parseInt( hash.slice( 0, 8 ), 16 ) % odds === 0;
}

test.describe( 'Randomly show block', () => {
	async function loopPage( content, odds ) {
		const category = await content.category();
		const posts = [];
		for ( let i = 0; i < POSTS; i++ ) {
			posts.push(
				await content.post( {
					title: `${ content.uniqueSlug( 'willekeurig' ) } ${ i }`,
					categories: [ category.id ],
				} )
			);
		}

		const markup =
			`<!-- wp:query {"queryId":903,"query":{"perPage":${ POSTS },"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false,"taxQuery":{"category":[${ category.id }]}}} -->` +
			`<div class="wp-block-query"><!-- wp:post-template -->` +
			`<!-- wp:post-title /-->` +
			`<!-- wp:soli/randomly-show {"odds":${ odds }} -->` +
			`<!-- wp:paragraph {"className":"soli-e2e-random"} --><p class="soli-e2e-random">getoond</p><!-- /wp:paragraph -->` +
			`<!-- /wp:soli/randomly-show -->` +
			`<!-- /wp:post-template --></div>` +
			`<!-- /wp:query -->`;

		const holder = await content.page( {
			title: 'Randomly show E2E',
			content: markup,
		} );

		return { path: new URL( holder.link ).pathname, posts };
	}

	test( 'renders inner blocks only for the posts the hash selects', async ( {
		page,
		content,
	} ) => {
		const { path, posts } = await loopPage( content, 3 );
		const expected = posts.filter( ( post ) => shown( post.id, 3 ) ).length;

		await page.goto( path );
		await expect( page.locator( '.wp-block-post-template .wp-block-post-title' ) ).toHaveCount(
			POSTS
		);
		await expect( page.locator( '.soli-e2e-random' ) ).toHaveCount(
			expected
		);

		// Same posts on a reload: the choice is fixed per post.
		await page.reload();
		await expect( page.locator( '.soli-e2e-random' ) ).toHaveCount(
			expected
		);
	} );

	test( 'odds of 1 shows the inner blocks for every post', async ( {
		page,
		content,
	} ) => {
		const { path } = await loopPage( content, 1 );

		await page.goto( path );
		await expect( page.locator( '.soli-e2e-random' ) ).toHaveCount( POSTS );
	} );
} );
