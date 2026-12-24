<?php
/**
 * The one temporary image used wherever a page or post still needs a photo.
 *
 * @package Soli_Gutenberg_Theme
 * @since 0.1.0
 */

namespace Soli\GutenbergTheme;

defined( 'ABSPATH' ) || exit;

/**
 * Imports assets/images/placeholder.jpg into the media library once and
 * hands content files its attachment ID and URL. Replacing that file in the
 * media library swaps the photo on every page that still uses it.
 *
 * @since 0.1.0
 */
final class Placeholder_Image {

	public const OPTION   = 'soli_placeholder_image_id';
	public const META_KEY = '_soli_placeholder_image';
	public const FILE     = 'assets/images/placeholder.jpg';

	/**
	 * Attachment ID of the placeholder, importing it when it is missing.
	 *
	 * @param bool|null $imported Set to true when this call imported the file.
	 * @return int Attachment ID, or 0 when the import failed.
	 */
	public static function ensure( ?bool &$imported = null ): int {
		$imported = false;
		$id       = self::id();
		if ( $id > 0 ) {
			return $id;
		}

		// The option can be lost (or point at a deleted row) while the
		// attachment itself survives; find it by its marker before importing.
		$found = get_posts(
			array(
				'post_type'        => 'attachment',
				'post_status'      => 'inherit',
				'meta_key'         => self::META_KEY, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'numberposts'      => 1,
				'fields'           => 'ids',
				'suppress_filters' => false,
			)
		);
		if ( ! empty( $found ) && self::file_exists( (int) $found[0] ) ) {
			update_option( self::OPTION, (int) $found[0], false );
			return (int) $found[0];
		}

		$id = self::import();
		if ( $id > 0 ) {
			update_option( self::OPTION, $id, false );
			$imported = true;
		}

		return $id;
	}

	/**
	 * Attachment ID of the imported placeholder, without importing.
	 *
	 * @return int Attachment ID, or 0 when it is not (or no longer) in the library.
	 */
	public static function id(): int {
		$id = (int) get_option( self::OPTION, 0 );

		return ( $id > 0 && 'attachment' === get_post_type( $id ) ) ? $id : 0;
	}

	/**
	 * Whether a post's thumbnail is the placeholder.
	 *
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	public static function is_thumbnail_of( int $post_id ): bool {
		$id = self::id();
		return $id > 0 && (int) get_post_thumbnail_id( $post_id ) === $id;
	}

	/**
	 * Image URL for block markup.
	 *
	 * Falls back to the copy in the theme, so a pattern opened in the inserter
	 * before init-pages ran still shows the image.
	 *
	 * @param string $size Image size.
	 * @return string URL.
	 */
	public static function src( string $size = 'large' ): string {
		$id  = self::id();
		$url = $id > 0 ? wp_get_attachment_image_url( $id, $size ) : false;

		return $url ? $url : get_theme_file_uri( self::FILE );
	}

	/**
	 * The `"id":N,` fragment for an image or cover block comment, or ''.
	 *
	 * @return string
	 */
	public static function id_attr(): string {
		$id = self::id();
		return $id > 0 ? '"id":' . $id . ',' : '';
	}

	/**
	 * The `wp-image-N` class core/image and core/cover save for a library image, or ''.
	 *
	 * @return string
	 */
	public static function image_class(): string {
		$id = self::id();
		return $id > 0 ? 'wp-image-' . $id : '';
	}

	/**
	 * The ` class="wp-image-N"` attribute for a core/image img, or ''.
	 *
	 * An empty class attribute would not match what core/image saves, so the
	 * attribute is left out entirely when there is no attachment.
	 *
	 * @return string
	 */
	public static function class_attr(): string {
		$class = self::image_class();
		return '' !== $class ? ' class="' . $class . '"' : '';
	}

	/**
	 * Whether the attachment's file is still on disk.
	 *
	 * @param int $id Attachment ID.
	 * @return bool
	 */
	private static function file_exists( int $id ): bool {
		$file = get_attached_file( $id );
		return $file && file_exists( $file );
	}

	/**
	 * Copy the theme file into the media library.
	 *
	 * @return int Attachment ID, or 0 on failure.
	 */
	private static function import(): int {
		$source = get_theme_file_path( self::FILE );
		if ( ! file_exists( $source ) ) {
			return 0;
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$tmp = wp_tempnam( 'soli-placeholder.jpg' );
		if ( ! $tmp || ! copy( $source, $tmp ) ) {
			return 0;
		}

		$id = media_handle_sideload(
			array(
				'name'     => 'soli-tijdelijke-afbeelding.jpg',
				'tmp_name' => $tmp,
			),
			0,
			'Tijdelijke afbeelding',
			array(
				'post_content' => 'Tijdelijke afbeelding van het Soli-thema. Vervang het bestand in de mediabibliotheek, of kies per pagina een eigen foto.',
			)
		);

		if ( is_wp_error( $id ) ) {
			// media_handle_sideload() only removes the temp file on success.
			if ( file_exists( $tmp ) ) {
				wp_delete_file( $tmp );
			}
			return 0;
		}

		update_post_meta( $id, self::META_KEY, '1' );
		update_post_meta( $id, '_wp_attachment_image_alt', 'Tijdelijke afbeelding van Muziekvereniging Soli' );

		return (int) $id;
	}
}
