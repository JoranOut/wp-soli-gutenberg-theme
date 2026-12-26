<?php
/**
 * WP-CLI commands for the site initializer.
 *
 * Used by bin/setup.sh for local seeding, and available over SSH on hosts that
 * offer WP-CLI. Wraps the same Site_Initializer the wp-admin screen calls, so
 * the three entry points cannot drift.
 *
 * @package Soli_Gutenberg_Theme
 * @since 0.1.0
 */

namespace Soli\GutenbergTheme;

defined( 'ABSPATH' ) || exit;

/**
 * `wp soli …` commands.
 *
 * @since 0.1.0
 */
final class CLI {

	/**
	 * Register the commands with WP-CLI.
	 *
	 * @return void
	 */
	public static function register(): void {
		\WP_CLI::add_command( 'soli init-pages', array( self::class, 'init_pages' ) );
		\WP_CLI::add_command( 'soli seed-demo', array( self::class, 'seed_demo' ) );
		\WP_CLI::add_command( 'soli init-menu', array( self::class, 'init_menu' ) );
		\WP_CLI::add_command( 'soli init-taken', array( self::class, 'init_taken' ) );
		\WP_CLI::add_command( 'soli init-faqs', array( self::class, 'init_faqs' ) );
	}

	/**
	 * Create the page structure.
	 *
	 * ## OPTIONS
	 *
	 * [--overwrite[=<keys>]]
	 * : Also replace existing pages and posts that differ from the theme, all of
	 * them or the comma-separated keys given. The old version stays as a revision.
	 *
	 * [--dry-run]
	 * : Only list the pages and posts that differ from the theme.
	 *
	 * [--yes]
	 * : Overwrite without asking.
	 *
	 * ## EXAMPLES
	 *
	 *     wp soli init-pages
	 *     wp soli init-pages --dry-run
	 *     wp soli init-pages --overwrite=home,contact
	 *
	 * @param string[]             $args       Positional arguments (unused).
	 * @param array<string, mixed> $assoc_args Flags.
	 * @return void
	 */
	public static function init_pages( array $args = array(), array $assoc_args = array() ): void {
		$dry_run = ! empty( $assoc_args['dry-run'] );

		if ( ! $dry_run && ! isset( $assoc_args['overwrite'] ) ) {
			self::report( Site_Initializer::init_pages(), 'Paginastructuur' );
			return;
		}

		$changed = Site_Initializer::changed_items();
		$keys    = array_keys( $changed );

		if ( isset( $assoc_args['overwrite'] ) && true !== $assoc_args['overwrite'] ) {
			$asked   = array_filter( array_map( 'trim', explode( ',', (string) $assoc_args['overwrite'] ) ) );
			$unknown = array_diff( $asked, $keys );
			if ( $unknown ) {
				\WP_CLI::warning( 'Wijkt niet af van het thema of bestaat niet: ' . implode( ', ', $unknown ) );
			}
			$keys = array_values( array_intersect( $keys, $asked ) );
		}

		foreach ( $keys as $key ) {
			\WP_CLI::log( sprintf( '%s (#%d): %s', $key, $changed[ $key ], get_permalink( $changed[ $key ] ) ) );
		}

		if ( $dry_run ) {
			\WP_CLI::success( sprintf( '%d van de themaversie afwijkend.', count( $keys ) ) );
			return;
		}

		if ( $keys ) {
			\WP_CLI::confirm(
				sprintf( 'De inhoud, titel, bovenliggende pagina en sjabloon van deze %d items vervangen door de themaversie? De huidige versie blijft als revisie bewaard.', count( $keys ) ),
				$assoc_args
			);
		}

		$report = Site_Initializer::init_pages( $keys );
		\WP_CLI::log( sprintf( '%d vervangen.', count( $report['overwritten'] ) ) );
		self::report( $report, 'Paginastructuur' );
	}

	/**
	 * Seed demo photos and news posts. Development environments only.
	 *
	 * ## EXAMPLES
	 *
	 *     wp soli seed-demo
	 *
	 * @return void
	 */
	public static function seed_demo(): void {
		self::report( Site_Initializer::seed_demo_content(), 'Demo-inhoud' );
	}

	/**
	 * Create or overwrite the main menu with its mega panels. Needs
	 * wp-soli-menu-blocks-plugin.
	 *
	 * ## EXAMPLES
	 *
	 *     wp soli init-menu
	 *
	 * @return void
	 */
	public static function init_menu(): void {
		$report = Main_Menu::install();
		foreach ( $report['warnings'] as $warning ) {
			\WP_CLI::warning( $warning );
		}
		if ( empty( $report['created'] ) ) {
			\WP_CLI::error( 'Hoofdmenu niet geïnstalleerd.' );
		}
		self::report( $report, 'Hoofdmenu' );
	}

	/**
	 * Create and publish the volunteer taken. Needs wp-soli-taken-plugin.
	 *
	 * ## EXAMPLES
	 *
	 *     wp soli init-taken
	 *
	 * @return void
	 */
	public static function init_taken(): void {
		$report = Taken_Installer::install();
		foreach ( $report['warnings'] as $warning ) {
			\WP_CLI::warning( $warning );
		}
		self::report( $report, 'Taken' );
	}

	/**
	 * Create and publish the veelgestelde vragen and their topics. Needs wp-soli-faq-plugin.
	 *
	 * ## EXAMPLES
	 *
	 *     wp soli init-faqs
	 *
	 * @return void
	 */
	public static function init_faqs(): void {
		$report = Faq_Installer::install();
		foreach ( $report['warnings'] as $warning ) {
			\WP_CLI::warning( $warning );
		}
		self::report( $report, 'Veelgestelde vragen' );
	}

	/**
	 * Print a run report.
	 *
	 * @param array{created: string[], skipped: string[]} $report Run report.
	 * @param string                                      $label  Human label.
	 * @return void
	 */
	private static function report( array $report, string $label ): void {
		\WP_CLI::success(
			sprintf(
				'%s: %d aangemaakt, %d overgeslagen.',
				$label,
				count( $report['created'] ),
				count( $report['skipped'] )
			)
		);
	}
}
