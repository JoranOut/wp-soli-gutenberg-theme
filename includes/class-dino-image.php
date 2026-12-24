<?php
/**
 * Core/image markup for the dino illustrations on the children's pages.
 *
 * @package Soli_Gutenberg_Theme
 * @since 0.1.0
 */

namespace Soli\GutenbergTheme;

defined( 'ABSPATH' ) || exit;

/**
 * Writes a core/image block for a dino from assets/images/dinos/. The dinos
 * are theme design assets, so the block points at the theme file and stays
 * out of the media library.
 *
 * @since 0.1.0
 */
final class Dino_Image {

	/**
	 * Instrument label and alt text per dino.
	 *
	 * @return array<string, array{0: string, 1: string}>
	 */
	public static function instruments(): array {
		return array(
			'dwarsfluit'      => array( __( 'Dwarsfluit', 'soli-gutenberg-theme' ), __( 'Dino met dwarsfluit', 'soli-gutenberg-theme' ) ),
			'klarinet'        => array( __( 'Klarinet', 'soli-gutenberg-theme' ), __( 'Dino met klarinet', 'soli-gutenberg-theme' ) ),
			'saxofoon-geel'   => array( __( 'Saxofoon', 'soli-gutenberg-theme' ), __( 'Dino met saxofoon', 'soli-gutenberg-theme' ) ),
			'saxofoon-oranje' => array( __( 'Saxofoon', 'soli-gutenberg-theme' ), __( 'Dino met saxofoon', 'soli-gutenberg-theme' ) ),
			'trompet'         => array( __( 'Trompet', 'soli-gutenberg-theme' ), __( 'Dino met trompet', 'soli-gutenberg-theme' ) ),
			'trombone'        => array( __( 'Trombone', 'soli-gutenberg-theme' ), __( 'Dino met trombone', 'soli-gutenberg-theme' ) ),
			'euphonium'       => array( __( 'Euphonium', 'soli-gutenberg-theme' ), __( 'Dino met euphonium', 'soli-gutenberg-theme' ) ),
			'trom'            => array( __( 'Slagwerk', 'soli-gutenberg-theme' ), __( 'Dino met trom', 'soli-gutenberg-theme' ) ),
			'twirl'           => array( __( 'Twirlen', 'soli-gutenberg-theme' ), __( 'Dino met twirlstok', 'soli-gutenberg-theme' ) ),
		);
	}

	/**
	 * A flex group of dinos on a gold stage line (soli-dino-band in soli.css).
	 *
	 * @param string[] $dinos    Dino names, in order.
	 * @param bool     $captions True labels each dino with its instrument and
	 *                           gives it a meaningful alt; false is decorative.
	 * @param string   $margin   Spacing preset slug for the top margin.
	 * @param string[] $links    Optional URL per dino name; a linked dino opens
	 *                           it in a new tab and shows a play badge.
	 * @return string Block markup.
	 */
	public static function band( array $dinos, bool $captions, string $margin = '50', array $links = array() ): string {
		$instruments = self::instruments();
		$attrs       = array(
			'className' => 'soli-dino-band',
			'style'     => array( 'spacing' => array( 'margin' => array( 'top' => 'var:preset|spacing|' . $margin ) ) ),
			'layout'    => array(
				'type'              => 'flex',
				'flexWrap'          => 'wrap',
				'justifyContent'    => 'center',
				'verticalAlignment' => 'bottom',
			),
		);

		$inner = '';
		foreach ( $dinos as $dino ) {
			$label = $instruments[ $dino ] ?? array( '', '' );
			$href  = $links[ $dino ] ?? '';
			$alt   = $captions ? $label[1] : '';
			if ( '' !== $href ) {
				/* translators: %s: instrument name. */
				$alt = sprintf( __( 'Filmpje over de %s (YouTube, opent in een nieuw tabblad)', 'soli-gutenberg-theme' ), strtolower( $label[0] ) );
			}
			$inner .= "\n" . self::block( $dino, $alt, '', $captions ? $label[0] : '', '', $href );
		}

		return sprintf(
			'<!-- wp:group %1$s -->' . "\n" . '<div class="wp-block-group soli-dino-band" style="margin-top:var(--wp--preset--spacing--%2$s)">%3$s' . "\n" . '</div>' . "\n" . '<!-- /wp:group -->',
			wp_json_encode( $attrs ),
			esc_attr( $margin ),
			$inner
		);
	}

	/**
	 * Theme URL of a dino.
	 *
	 * @param string $dino A key of instruments().
	 * @return string URL.
	 */
	public static function src( string $dino ): string {
		return get_theme_file_uri( 'assets/images/dinos/dino-' . $dino . '.webp' );
	}

	/**
	 * Core/image block markup.
	 *
	 * @param string $dino    A key of instruments().
	 * @param string $alt     Alt text; empty for a decorative dino.
	 * @param string $class   Extra classes after `soli-dino`.
	 * @param string $caption Optional caption (the instrument label).
	 * @param string $align   Optional block alignment, e.g. 'right'.
	 * @param string $href    Optional link, opened in a new tab.
	 * @return string Block markup.
	 */
	public static function block( string $dino, string $alt = '', string $class = '', string $caption = '', string $align = '', string $href = '' ): string {
		$class_name = trim( 'soli-dino ' . $class );

		$attrs = array();
		if ( '' !== $align ) {
			$attrs['align'] = $align;
		}
		$attrs['sizeSlug']        = 'full';
		$attrs['linkDestination'] = '' !== $href ? 'custom' : 'none';
		if ( '' !== $href ) {
			$attrs['href']       = $href;
			$attrs['linkTarget'] = '_blank';
			$attrs['rel']        = 'noreferrer noopener';
		}
		$attrs['className'] = $class_name;

		$figure_class = 'wp-block-image' . ( '' !== $align ? ' align' . $align : '' ) . ' size-full ' . $class_name;

		$figcaption = '' !== $caption
			? '<figcaption class="wp-element-caption">' . esc_html( $caption ) . '</figcaption>'
			: '';

		$img = sprintf( '<img src="%1$s" alt="%2$s"/>', esc_url( self::src( $dino ) ), esc_attr( $alt ) );
		if ( '' !== $href ) {
			$img = sprintf( '<a href="%1$s" target="_blank" rel="noreferrer noopener">%2$s</a>', esc_url( $href ), $img );
		}

		return sprintf(
			'<!-- wp:image %1$s -->' . "\n" . '<figure class="%2$s">%3$s%4$s</figure>' . "\n" . '<!-- /wp:image -->',
			wp_json_encode( $attrs ),
			esc_attr( $figure_class ),
			$img,
			$figcaption
		);
	}
}
