<?php
/**
 * Plugin Name: Updater probe (e2e fixture)
 * Description: Lets a test run the theme updater's hooks in an admin request and read the result as JSON. Only mapped into the wp-env tests environment.
 */

add_action( 'admin_init', function () {
	if ( empty( $_GET['soli_updater_probe'] ) || ! current_user_can( 'update_themes' ) ) {
		return;
	}

	// The theme keeps no reference to its updater, so find it on a hook.
	$updater = null;
	foreach ( $GLOBALS['wp_filter']['pre_set_site_transient_update_themes']->callbacks as $callbacks ) {
		foreach ( $callbacks as $callback ) {
			$target = is_array( $callback['function'] ) ? $callback['function'][0] : null;
			if ( is_object( $target ) && 'WP_GitHub_Theme_Updater' === substr( strrchr( '\\' . get_class( $target ), '\\' ), 1 ) ) {
				$updater = $target;
			}
		}
	}

	if ( null === $updater ) {
		wp_send_json( array( 'error' => 'updater not found' ), 500 );
	}

	switch ( $_GET['soli_updater_probe'] ) {
		case 'check':
			delete_site_transient( 'update_themes' );
			wp_update_themes();
			$transient = get_site_transient( 'update_themes' );
			$slug      = $updater->config['slug'];
			wp_send_json( array(
				'update' => isset( $transient->response[ $slug ] ) ? $transient->response[ $slug ] : null,
			) );

		case 'timeout':
			$api = $updater->config['api_url'];
			wp_send_json( array(
				'github'    => apply_filters( 'http_request_timeout', 5, $api ),
				'releases'  => apply_filters( 'http_request_timeout', 5, trailingslashit( $api ) . 'releases' ),
				'lookalike' => apply_filters( 'http_request_timeout', 5, $api . '-evil/releases' ),
				'other'     => apply_filters( 'http_request_timeout', 5, 'https://example.org/feed' ),
				'default'   => apply_filters( 'http_request_timeout', 5 ),
			) );
	}
} );
