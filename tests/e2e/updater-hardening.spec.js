/**
 * What the GitHub theme updater refuses to do: install from an untrusted
 * release, or slow down HTTP requests that are not its own.
 *
 * GitHub is mocked by tests/fixtures/mu-plugins/mock-github-releases.php,
 * whose scenarios add hostile releases. tests/fixtures/mu-plugins/updater-probe.php
 * runs the updater's hooks in an admin request and returns the result.
 */

const { test, expect } = require( '@playwright/test' );

const REPO = 'https://github.com/JoranOut/wp-soli-gutenberg-theme';
const PACKAGE = `${ REPO }/releases/download/v9.0.0/wp-soli-gutenberg-theme.zip`;

// Each test logs in itself, so the shared admin storage state is not used.
test.use( { storageState: { cookies: [], origins: [] } } );

/**
 * Logs in over HTTP. Under heavy load the form-filling helper sometimes never
 * submits, and this spec logs in once per test.
 */
async function loginAsAdmin( page ) {
	await page.request.get( '/wp-login.php' );
	const response = await page.request.post( '/wp-login.php', {
		form: { log: 'admin', pwd: 'password', testcookie: '1' },
		maxRedirects: 0,
	} );
	expect( response.status() ).toBe( 302 );
}

async function resetUpdates( page, scenario = '' ) {
	const response = await page.request.get(
		`/wp-admin/index.php?soli_reset_updates=1&soli_mock_scenario=${ scenario }`
	);
	expect( response.status() ).toBe( 200 );
}

async function probe( page, name ) {
	const response = await page.request.get(
		`/wp-admin/index.php?soli_updater_probe=${ name }`
	);
	expect( response.status(), await response.text() ).toBe( 200 );
	return response.json();
}

test.describe( 'Theme updater hardening', () => {
	test.describe.configure( { mode: 'serial' } );

	test.beforeEach( async ( { page } ) => {
		await loginAsAdmin( page );
		await resetUpdates( page );
	} );

	test.afterEach( async ( { page } ) => {
		await resetUpdates( page );
	} );

	test( 'offers the newest valid release from this repository', async ( { page } ) => {
		const { update } = await probe( page, 'check' );

		expect( update.new_version ).toBe( '9.0.0' );
		expect( update.package ).toBe( PACKAGE );
		expect( update.url ).toBe( REPO );
	} );

	test( 'skips a release whose tag is not a version', async ( { page } ) => {
		await resetUpdates( page, 'malformed-tag' );
		const { update } = await probe( page, 'check' );

		expect( update.new_version ).toBe( '9.0.0' );
		expect( update.package ).toBe( PACKAGE );
	} );

	test( 'does not offer a zip from another host or repository', async ( { page } ) => {
		await resetUpdates( page, 'foreign-asset' );
		const { update } = await probe( page, 'check' );

		expect( update.new_version ).toBe( '9.0.0' );
		expect( update.package ).toBe( PACKAGE );
	} );

	test( 'shortens the HTTP timeout for its own GitHub requests only', async ( { page } ) => {
		const timeouts = await probe( page, 'timeout' );

		expect( timeouts.github ).toBe( 2 );
		expect( timeouts.releases ).toBe( 2 );
		expect( timeouts.lookalike ).toBe( 5 );
		expect( timeouts.other ).toBe( 5 );
		expect( timeouts.default ).toBe( 5 );
	} );
} );
