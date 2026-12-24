<?php
/**
 * Members-only pages.
 *
 * @package Soli_Gutenberg_Theme
 */

namespace Soli\GutenbergTheme;

/**
 * Keeps pages flagged with `_soli_members_only` away from logged-out visitors.
 *
 * The flag comes from `members_only` in the content manifest. Visitors are sent
 * to wp_login_url(), which the OIDC plugin turns into the admin.soli.nl login.
 */
class Members_Only {

	const META_KEY = '_soli_members_only';

	/**
	 * Register the hooks.
	 */
	public static function register(): void {
		add_action( 'template_redirect', array( self::class, 'redirect_to_login' ) );
		add_filter( 'rest_prepare_page', array( self::class, 'hide_from_rest' ), 10, 2 );
		add_action( 'pre_get_posts', array( self::class, 'hide_from_search' ) );
	}

	/**
	 * Whether a page is members-only.
	 *
	 * @param int $post_id Post ID.
	 */
	public static function is_members_only( int $post_id ): bool {
		return '1' === get_post_meta( $post_id, self::META_KEY, true );
	}

	/**
	 * Send logged-out visitors of a members-only page to the login.
	 */
	public static function redirect_to_login(): void {
		if ( is_user_logged_in() || ! is_singular() ) {
			return;
		}

		$post_id = get_queried_object_id();

		if ( ! $post_id || ! self::is_members_only( $post_id ) ) {
			return;
		}

		nocache_headers();
		wp_safe_redirect( wp_login_url( get_permalink( $post_id ) ) );
		exit;
	}

	/**
	 * Strip the body of a members-only page from anonymous REST responses.
	 *
	 * @param \WP_REST_Response $response Response.
	 * @param \WP_Post          $post     Page.
	 * @return \WP_REST_Response
	 */
	public static function hide_from_rest( $response, $post ) {
		if ( is_user_logged_in() || ! self::is_members_only( $post->ID ) ) {
			return $response;
		}

		$data = $response->get_data();

		foreach ( array( 'content', 'excerpt' ) as $field ) {
			if ( isset( $data[ $field ] ) && is_array( $data[ $field ] ) ) {
				$data[ $field ]['rendered']  = '';
				$data[ $field ]['protected'] = true;
			}
		}

		$response->set_data( $data );

		return $response;
	}

	/**
	 * Leave members-only pages out of site search for logged-out visitors.
	 *
	 * @param \WP_Query $query Query.
	 */
	public static function hide_from_search( \WP_Query $query ): void {
		if ( is_user_logged_in() || ! $query->is_main_query() || ! $query->is_search() ) {
			return;
		}

		$hidden = get_posts(
			array(
				'post_type'      => 'page',
				'fields'         => 'ids',
				'posts_per_page' => -1,
				'meta_key'       => self::META_KEY, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- A handful of pages.
				'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- See above.
			)
		);

		if ( $hidden ) {
			$query->set( 'post__not_in', array_merge( (array) $query->get( 'post__not_in' ), $hidden ) );
		}
	}
}
