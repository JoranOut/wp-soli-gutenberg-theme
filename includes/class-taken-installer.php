<?php
/**
 * Creates the volunteer taken (soli_taak, wp-soli-taken-plugin) from
 * content/taken/taken.json. They live outside patterns/, so they never show in
 * the inserter; Soli setup and `wp soli init-taken` create them once, published.
 *
 * @package Soli_Gutenberg_Theme
 */

namespace Soli\GutenbergTheme;

defined( 'ABSPATH' ) || exit;

final class Taken_Installer {

	private const POST_TYPE = 'soli_taak';
	private const TAXONOMY  = 'soli_taak_categorie';

	/**
	 * @return array<int, array{slug: string, title: string, categories: string[], when: string, time: string, contact: string, text: string[]}>
	 */
	public static function taken(): array {
		$data = json_decode( (string) file_get_contents( get_template_directory() . '/content/taken/taken.json' ), true );
		return is_array( $data ) ? $data : array();
	}

	/**
	 * Create every taak that does not exist yet. Never overwrites.
	 *
	 * @return array{created: string[], skipped: string[], warnings: string[]} Run report.
	 */
	public static function install(): array {
		$report = array(
			'created'  => array(),
			'skipped'  => array(),
			'warnings' => array(),
		);

		if ( ! post_type_exists( self::POST_TYPE ) ) {
			$report['warnings'][] = __( 'Geen taken aangemaakt: activeer eerst de plugin wp-soli-taken-plugin.', 'soli-gutenberg-theme' );
			return $report;
		}

		foreach ( self::taken() as $taak ) {
			$existing = self::existing( $taak['slug'], $taak['title'] );
			if ( $existing ) {
				$report['skipped'][] = self::add_missing_categories( $existing, $taak )
					? $taak['title'] . ' ' . __( '(categorieën toegevoegd)', 'soli-gutenberg-theme' )
					: $taak['title'];
				continue;
			}

			$id = wp_insert_post(
				array(
					'post_type'    => self::POST_TYPE,
					'post_status'  => 'publish',
					'post_name'    => $taak['slug'],
					'post_title'   => $taak['title'],
					'post_content' => wp_slash( self::markup( $taak ) ),
				),
				true
			);

			if ( is_wp_error( $id ) ) {
				$report['warnings'][] = $taak['title'] . ': ' . $id->get_error_message();
			} else {
				self::set_categories( $id, $taak );
				$report['created'][] = $taak['title'];
			}
		}

		return $report;
	}

	/**
	 * The paragraphs, then the taken plugin's details group. Its A–Z index
	 * reads the when/time/contact lines back by these class names.
	 *
	 * @param array{when: string, time: string, contact: string, text: string[]} $taak
	 */
	public static function markup( array $taak ): string {
		$paragraph = static fn( string $html, string $class = '' ): string => $class
			? sprintf( "<!-- wp:paragraph {\"className\":\"%1\$s\"} -->\n<p class=\"%1\$s\">%2\$s</p>\n<!-- /wp:paragraph -->", $class, $html )
			: sprintf( "<!-- wp:paragraph -->\n<p>%s</p>\n<!-- /wp:paragraph -->", $html );

		$blocks = array_map( static fn( string $text ): string => $paragraph( esc_html( $text ) ), $taak['text'] );

		$blocks[] = '<!-- wp:group {"className":"soli-taak-details","layout":{"type":"flex","flexWrap":"wrap"}} -->'
			. "\n" . '<div class="wp-block-group soli-taak-details">'
			. $paragraph( '<strong>Wanneer:</strong> ' . esc_html( $taak['when'] ), 'soli-taak-details__when' )
			. "\n\n"
			. $paragraph( '<strong>Tijd:</strong> ' . esc_html( $taak['time'] ), 'soli-taak-details__time' )
			. "\n\n"
			. $paragraph( '<strong>Contact:</strong> ' . esc_html( $taak['contact'] ), 'soli-taak-details__contact' )
			. '</div>' . "\n" . '<!-- /wp:group -->';

		return implode( "\n\n", $blocks );
	}

	/**
	 * Names that do not exist yet become new categories. Older versions of
	 * the taken plugin have no taxonomy; then this does nothing.
	 */
	private static function set_categories( int $id, array $taak ): void {
		if ( taxonomy_exists( self::TAXONOMY ) && ! empty( $taak['categories'] ) ) {
			wp_set_object_terms( $id, $taak['categories'], self::TAXONOMY );
		}
	}

	/**
	 * Gives a taak created before categories existed its categories. A taak
	 * that already has any is left alone, so hand-picked ones survive.
	 */
	private static function add_missing_categories( int $id, array $taak ): bool {
		if ( ! taxonomy_exists( self::TAXONOMY ) || empty( $taak['categories'] ) || wp_get_object_terms( $id, self::TAXONOMY, array( 'fields' => 'ids' ) ) ) {
			return false;
		}
		self::set_categories( $id, $taak );
		return true;
	}

	/**
	 * Reads the table directly: the taken plugin hides every taak from queries
	 * by logged-out users, and WP-CLI runs logged out. A taak with the same
	 * title counts too, so one made by hand is not doubled.
	 */
	private static function existing( string $slug, string $title ): int {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts} WHERE post_type = %s AND post_status NOT IN ( 'trash', 'auto-draft' ) AND ( post_name = %s OR post_title = %s ) LIMIT 1",
				self::POST_TYPE,
				$slug,
				$title
			)
		);
	}
}
