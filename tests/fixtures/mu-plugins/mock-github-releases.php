<?php
/**
 * Plugin Name: Mock GitHub releases (e2e fixture)
 * Description: Answers the theme updater's GitHub API calls locally, with scenarios that add hostile releases. Only mapped into the wp-env tests environment.
 */

const SOLI_MOCK_REPO = 'JoranOut/wp-soli-gutenberg-theme';

add_action( 'admin_init', function () {
	if ( isset( $_GET['soli_reset_updates'] ) ) {
		delete_site_transient( 'update_themes' );

		// The updater caches GitHub's answers for six hours, keyed by slug.
		delete_site_transient( md5( 'wp-soli-gutenberg-theme' ) . '_releases' );
		delete_site_transient( md5( 'wp-soli-gutenberg-theme' ) . '_github_data' );

		// Every reset picks the scenario, so a test cannot inherit one.
		$scenario = isset( $_GET['soli_mock_scenario'] ) ? sanitize_key( $_GET['soli_mock_scenario'] ) : '';
		update_site_option( 'soli_mock_scenario', $scenario );
	}
} );

add_filter( 'pre_http_request', function ( $pre, $args, $url ) {
	$respond = function ( $body ) {
		return array(
			'headers'  => array(),
			'body'     => wp_json_encode( $body ),
			'response' => array( 'code' => 200, 'message' => 'OK' ),
			'cookies'  => array(),
			'filename' => null,
		);
	};

	// wp_update_themes() gives up without firing
	// pre_set_site_transient_update_themes when wordpress.org fails.
	if ( false !== strpos( $url, 'api.wordpress.org/themes/update-check' ) ) {
		return $respond( array( 'themes' => array(), 'no_update' => array(), 'translations' => array() ) );
	}

	if ( false === strpos( $url, 'api.github.com/repos/' . SOLI_MOCK_REPO ) ) {
		return $pre;
	}

	if ( false === strpos( $url, '/releases' ) ) {
		return $respond( array( 'description' => 'Mocked repository description', 'updated_at' => '2026-09-20T00:00:00Z' ) );
	}

	$release = function ( $tag, $zip_url = null ) {
		return array(
			'tag_name'   => $tag,
			'draft'      => false,
			'prerelease' => false,
			'assets'     => array( array(
				'name'                 => 'wp-soli-gutenberg-theme.zip',
				'browser_download_url' => $zip_url ?? 'https://github.com/' . SOLI_MOCK_REPO . "/releases/download/{$tag}/wp-soli-gutenberg-theme.zip",
			) ),
		);
	};

	$body = array(
		$release( 'v9.0.0-nightly.120' ),
		$release( 'v9.0.0' ),
		$release( 'v8.9.0' ),
	);

	// Each hostile release is newer than v9.0.0.
	switch ( get_site_option( 'soli_mock_scenario', '' ) ) {
		case 'malformed-tag':
			$body[] = $release( 'v10.0.0-beta' );
			$body[] = $release( 'v11.0.0"><b>x' );
			$body[] = $release( 'release-12.0.0' );
			break;

		case 'foreign-asset':
			$body[] = $release( 'v9.9.0', 'https://evil.example/' . SOLI_MOCK_REPO . '/releases/download/v9.9.0/wp-soli-gutenberg-theme.zip' );
			$body[] = $release( 'v9.8.0', 'https://github.com/JoranOut/some-other-repo/releases/download/v9.8.0/wp-soli-gutenberg-theme.zip' );
			$body[] = $release( 'v9.7.0', 'https://github.com/' . SOLI_MOCK_REPO . '-evil/releases/download/v9.7.0/wp-soli-gutenberg-theme.zip' );
			$body[] = $release( 'v9.6.0', 'https://github.com/' . SOLI_MOCK_REPO . '/releases/download/../../../other/repo/releases/download/v9.6.0/x.zip' );
			$body[] = $release( 'v9.5.0', 'http://github.com/' . SOLI_MOCK_REPO . '/releases/download/v9.5.0/wp-soli-gutenberg-theme.zip' );
			break;
	}

	return $respond( $body );
}, 10, 3 );
