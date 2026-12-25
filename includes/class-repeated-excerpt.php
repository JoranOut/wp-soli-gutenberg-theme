<?php
/**
 * Repeated excerpt.
 *
 * @package Soli_Gutenberg_Theme
 */

namespace Soli\GutenbergTheme;

/**
 * Drops a post-excerpt block that only repeats the opening of the post's own
 * content on the same page, such as the lede of a one-line post that has no
 * hand-written excerpt.
 */
class Repeated_Excerpt {

	/**
	 * Register the hooks.
	 */
	public static function register(): void {
		add_filter( 'render_block_core/post-excerpt', array( self::class, 'filter' ), 10, 3 );
	}

	/**
	 * Only on a singular view and only for the queried post: that is where
	 * every theme template renders post-content too. Query loops and cards
	 * show other posts, whose content is not on the page.
	 *
	 * @param string         $block_content Rendered block.
	 * @param array          $block         Parsed block.
	 * @param \WP_Block|null $instance      Block instance.
	 */
	public static function filter( string $block_content, array $block, $instance = null ): string {
		if ( '' === $block_content || ! is_singular() ) {
			return $block_content;
		}

		$post_id = (int) ( $instance->context['postId'] ?? 0 );
		if ( ! $post_id || get_queried_object_id() !== $post_id ) {
			return $block_content;
		}

		$post = get_post( $post_id );
		if ( ! $post ) {
			return $block_content;
		}

		return self::repeats_content( self::excerpt_text( $block_content ), $post ) ? '' : $block_content;
	}

	/**
	 * Whether the excerpt matches the start of the content. An empty excerpt
	 * (a post with only an image) counts too, so no empty lede is left behind.
	 *
	 * @param string   $excerpt Excerpt text as rendered.
	 * @param \WP_Post $post    Post.
	 */
	public static function repeats_content( string $excerpt, \WP_Post $post ): bool {
		$excerpt = self::strip_more( self::normalize( $excerpt ) );
		if ( '' === $excerpt ) {
			return true;
		}

		return str_starts_with( self::content_text( $post ), $excerpt );
	}

	/**
	 * The excerpt paragraph without the block's own "read more" link.
	 *
	 * @param string $block_content Rendered block.
	 */
	private static function excerpt_text( string $block_content ): string {
		$html = preg_replace(
			array(
				'#<p class="wp-block-post-excerpt__more-text">.*?</p>#s',
				'#<a class="wp-block-post-excerpt__more-link".*?</a>#s',
			),
			'',
			$block_content
		);

		return (string) $html;
	}

	/**
	 * The content's text the way WordPress builds an automatic excerpt from it:
	 * only text blocks (excerpt_remove_blocks), so a leading soli/featured-image
	 * or image block does not shift the start. Texturized like the excerpt, so
	 * straight quotes in the source match the curly ones in the excerpt.
	 *
	 * @param \WP_Post $post Post.
	 */
	private static function content_text( \WP_Post $post ): string {
		$content = excerpt_remove_blocks( strip_shortcodes( $post->post_content ) );
		if ( function_exists( 'excerpt_remove_footnotes' ) ) {
			$content = excerpt_remove_footnotes( $content );
		}

		// Blocks saved without a line break between them would otherwise run together ("programma.kaarten").
		$content = preg_replace( '#</(p|h[1-6]|li|blockquote|figcaption|pre|td|th)>#i', '$0 ', $content );

		return self::normalize( wptexturize( wp_strip_all_tags( $content ) ) );
	}

	/**
	 * Plain, lower-case text with single spaces and unified quotes and dashes.
	 *
	 * @param string $text HTML or text.
	 */
	private static function normalize( string $text ): string {
		$text = html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$text = strtr(
			$text,
			array(
				"\u{2018}" => "'",
				"\u{2019}" => "'",
				"\u{201A}" => "'",
				"\u{201C}" => '"',
				"\u{201D}" => '"',
				"\u{201E}" => '"',
				"\u{2013}" => '-',
				"\u{2014}" => '-',
				"\u{2026}" => '...',
			)
		);
		$text = preg_replace( '/[\s\x{00A0}]+/u', ' ', $text );

		return mb_strtolower( trim( (string) $text ) );
	}

	/**
	 * Drop the trailing "…", "[…]" or excerpt_more string a trimmed excerpt
	 * ends with; it is not in the content.
	 *
	 * @param string $text Normalized excerpt.
	 */
	private static function strip_more( string $text ): string {
		$more = self::normalize( (string) apply_filters( 'excerpt_more', ' [&hellip;]' ) );

		do {
			$before = $text;
			if ( '' !== $more && str_ends_with( $text, $more ) ) {
				$text = substr( $text, 0, -strlen( $more ) );
			}
			$text = rtrim( (string) preg_replace( '/\s*(\[\.\.\.\]|\.\.\.)$/', '', $text ) );
		} while ( $text !== $before );

		return $text;
	}
}
