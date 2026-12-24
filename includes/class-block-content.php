<?php
/**
 * Turns the theme's one-off content files and pattern references into plain
 * block markup that a page can own.
 *
 * @package Soli_Gutenberg_Theme
 * @since 0.1.0
 */

namespace Soli\GutenbergTheme;

defined( 'ABSPATH' ) || exit;

/**
 * Renders content/pages/*.php and expands core/pattern blocks.
 *
 * @since 0.1.0
 */
final class Block_Content {

	private const NAMESPACE_PREFIX = 'soli-gutenberg-theme/';

	/**
	 * Render a one-off content file from content/pages/.
	 *
	 * @param string $name File name without extension, e.g. 'page-bestuur'.
	 * @return string Block markup, or '' when the file does not exist.
	 */
	public static function render_file( string $name ): string {
		$path = self::file_path( $name );
		if ( '' === $path ) {
			return '';
		}

		ob_start();
		include $path;
		return (string) ob_get_clean();
	}

	/**
	 * Replace every core/pattern block with the blocks it points to, recursively.
	 *
	 * A reference to a page-* slug that is no longer a registered pattern falls
	 * back to its file in content/pages/, so pages created before those files
	 * left patterns/ can still be healed. Unknown slugs are left untouched.
	 *
	 * @param string $content Block markup.
	 * @return string Block markup without resolvable pattern references.
	 */
	public static function expand_patterns( string $content ): string {
		if ( ! self::has_pattern_reference( $content ) ) {
			return $content;
		}

		return serialize_blocks( self::expand_blocks( parse_blocks( $content ), array() ) );
	}

	/**
	 * Whether markup still holds a pattern reference.
	 *
	 * @param string $content Block markup.
	 * @return bool
	 */
	public static function has_pattern_reference( string $content ): bool {
		return str_contains( $content, '<!-- wp:pattern ' );
	}

	/**
	 * Expand a parsed block list.
	 *
	 * @param array<int, array<string, mixed>> $blocks Parsed blocks.
	 * @param array<string, true>              $seen   Slugs on the current path, against cycles.
	 * @return array<int, array<string, mixed>> Expanded blocks.
	 */
	private static function expand_blocks( array $blocks, array $seen ): array {
		$out = array();

		foreach ( $blocks as $block ) {
			if ( 'core/pattern' === $block['blockName'] ) {
				$slug   = (string) ( $block['attrs']['slug'] ?? '' );
				$markup = isset( $seen[ $slug ] ) ? null : self::pattern_markup( $slug );

				if ( null !== $markup ) {
					$inner = self::expand_blocks( parse_blocks( $markup ), $seen + array( $slug => true ) );
					array_push( $out, ...$inner );
					continue;
				}
			}

			if ( ! empty( $block['innerBlocks'] ) ) {
				$block['innerBlocks'] = self::expand_blocks( $block['innerBlocks'], $seen );
			}

			$out[] = $block;
		}

		return $out;
	}

	/**
	 * Markup behind a pattern slug.
	 *
	 * @param string $slug Pattern slug.
	 * @return string|null Markup, or null when the slug resolves to nothing.
	 */
	private static function pattern_markup( string $slug ): ?string {
		$registry = \WP_Block_Patterns_Registry::get_instance();
		if ( '' !== $slug && $registry->is_registered( $slug ) ) {
			return (string) $registry->get_registered( $slug )['content'];
		}

		if ( str_starts_with( $slug, self::NAMESPACE_PREFIX ) ) {
			$name = substr( $slug, strlen( self::NAMESPACE_PREFIX ) );
			if ( '' !== self::file_path( $name ) ) {
				return self::render_file( $name );
			}
		}

		return null;
	}

	/**
	 * Absolute path of a content file, or '' when the name is invalid or missing.
	 *
	 * @param string $name File name without extension.
	 * @return string
	 */
	private static function file_path( string $name ): string {
		if ( ! preg_match( '/^[a-z0-9-]+$/', $name ) ) {
			return '';
		}

		$path = get_theme_file_path( 'content/pages/' . $name . '.php' );
		return file_exists( $path ) ? $path : '';
	}
}
