<?php
/**
 * The main menu: a wp_navigation post with the soli.nl items and mega panels.
 *
 * Unlike the pages, installing the menu overwrites: the menu is rebuilt from
 * the structure below every run, and a customized header is repointed to it.
 * The mega panels need wp-soli-menu-blocks-plugin (soli/menu-link,
 * soli/random-descendant-card and the is-soli-mega-panel stylesheet).
 *
 * @package Soli_Gutenberg_Theme
 */

namespace Soli\GutenbergTheme;

defined( 'ABSPATH' ) || exit;

final class Main_Menu {

	/**
	 * post_name of the wp_navigation post.
	 */
	public const SLUG = 'soli-hoofdmenu';

	/**
	 * Top-level items. A page item is a path below the site root; items with
	 * `panel` become a mega panel whose label links to that page.
	 *
	 * @return array<int, array<string, mixed>> Menu structure.
	 */
	public static function structure(): array {
		$footer_links = array(
			array( 'custom' => '/vereniging/#lid-worden', 'label' => 'Lid worden?' ),
			array( 'path' => 'contact' ),
			array( 'custom' => '/?s=', 'label' => 'Zoeken' ),
		);

		return array(
			array( 'path' => 'nieuws', 'label' => 'Nieuws' ),
			array(
				'path'  => 'orkesten-en-groepen',
				'label' => 'Orkesten en groepen',
				'panel' => array(
					'card'    => 'orkesten-en-groepen',
					'columns' => array(
						array( 'Orkesten' => array( 'harmonie-orkest', 'klein-orkest', 'slagwerkgroep', 'bigband', 'oud-goud' ) ),
						array( 'Ensembles & shows' => array( 'kerstensembles', 'pietenband', 'marsorkest', 'funband', 'twirlteam', 'stil-orkest' ) ),
						array( 'Jeugd & opleiding' => array( 'blokfluitklas', 'slagwerkklas', 'opstapklas', 'volwassenen-opstapklas', 'samenspelklas', 'opleidingsorkest', 'overig/young-soli' ) ),
					),
					'links'   => array_merge(
						array( array( 'path' => 'orkesten-en-groepen/vacatures' ) ),
						$footer_links
					),
				),
			),
			array(
				'path'  => 'vereniging',
				'label' => 'Vereniging',
				'panel' => array(
					'card'    => 'vereniging',
					'columns' => array(
						array( 'Leden & lessen' => array( 'muzieklessen', 'muziek-op-schoot', 'lidmaatschap', 'instrumenten', 'jat' ) ),
						array( 'Vereniging' => array( 'bestuur', 'muziekcentrum', 'eregalerij', 'vrienden-van-soli', 'pr-en-boekingen', 'overig/project-meer-muziek-in-de-klas' ) ),
						array( 'In veilige handen' => array( 'in-veilige-handen/algemeen', 'in-veilige-handen/omgangsregels', 'in-veilige-handen/informatie', 'in-veilige-handen/meldprotocol', '/privacy' ) ),
					),
					'links'   => $footer_links,
				),
			),
			array( 'path' => 'agenda', 'label' => 'Agenda' ),
			array( 'path' => 'mijn-pagina', 'label' => 'Mijn Soli' ),
		);
	}

	/**
	 * ID of the installed menu.
	 *
	 * @return int Post ID, or 0 when the menu was never installed.
	 */
	public static function id(): int {
		$found = get_posts(
			array(
				'post_type'        => 'wp_navigation',
				'name'             => self::SLUG,
				'post_status'      => 'publish',
				'numberposts'      => 1,
				'fields'           => 'ids',
				'suppress_filters' => false,
			)
		);

		return empty( $found ) ? 0 : (int) $found[0];
	}

	/**
	 * Create or overwrite the menu and point the header at it.
	 *
	 * @return array{created: string[], skipped: string[], warnings: string[]} Report.
	 */
	public static function install(): array {
		$report = array(
			'created'  => array(),
			'skipped'  => array(),
			'warnings' => array(),
		);

		$registry = \WP_Block_Type_Registry::get_instance();
		if ( ! $registry->is_registered( 'soli/menu-link' ) || ! $registry->is_registered( 'soli/random-descendant-card' ) ) {
			$report['warnings'][] = 'De plugin wp-soli-menu-blocks-plugin is niet actief; het menu is niet aangepast.';
			return $report;
		}

		$missing = array();
		$content = self::content( $missing );

		foreach ( $missing as $path ) {
			$report['warnings'][] = 'Pagina ontbreekt, overgeslagen: ' . $path;
		}

		$menu_id = self::id();
		$postarr = array(
			'post_type'    => 'wp_navigation',
			'post_status'  => 'publish',
			'post_name'    => self::SLUG,
			'post_title'   => 'Hoofdmenu',
			'post_content' => wp_slash( $content ),
		);

		if ( $menu_id ) {
			$postarr['ID'] = $menu_id;
			$result        = wp_update_post( $postarr, true );
			$label         = 'hoofdmenu (overschreven)';
		} else {
			$result = wp_insert_post( $postarr, true );
			$label  = 'hoofdmenu';
		}

		if ( is_wp_error( $result ) ) {
			$report['warnings'][] = 'Menu opslaan mislukt: ' . $result->get_error_message();
			return $report;
		}

		$report['created'][] = $label;

		if ( self::repoint_custom_header( (int) $result ) ) {
			$report['created'][] = 'aangepaste header (navigatie en topbalk bijgewerkt)';
		}

		return $report;
	}

	/**
	 * Serialized wp_navigation content.
	 *
	 * @param string[] $missing Receives paths that resolved to no page.
	 * @return string Block markup.
	 */
	public static function content( array &$missing = array() ): string {
		$markup = '';

		foreach ( self::structure() as $item ) {
			$page = self::find( $item['path'] );

			if ( ! $page ) {
				$missing[] = $item['path'];
				continue;
			}

			if ( empty( $item['panel'] ) ) {
				$markup .= self::nav_link( $item['label'], $page );
				continue;
			}

			$attrs   = self::page_attrs( $item['label'], $page ) + array( 'className' => 'is-soli-mega-panel' );
			$markup .= '<!-- wp:navigation-submenu ' . self::json( $attrs ) . ' -->'
				. self::panel( $item['panel'], $missing )
				. '<!-- /wp:navigation-submenu -->';
		}

		// Hidden on desktop by soli.css; stands in for the header button in the mobile overlay.
		$markup .= '<!-- wp:navigation-link ' . self::json(
			array(
				'label'     => 'Word lid',
				'url'       => home_url( '/vereniging/#lid-worden' ),
				'kind'      => 'custom',
				'className' => 'soli-mobile-cta',
			)
		) . ' /-->';

		return $markup;
	}

	/**
	 * A mega panel body: heading + link columns, then a random card and loose links.
	 *
	 * @param array<string, mixed> $panel   Panel definition.
	 * @param string[]             $missing Receives unresolved paths.
	 * @return string Block markup.
	 */
	private static function panel( array $panel, array &$missing ): string {
		$columns = '';

		foreach ( $panel['columns'] as $sections ) {
			$column = '';
			foreach ( $sections as $heading => $paths ) {
				$column .= '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html( $heading ) . '</h3><!-- /wp:heading -->';
				foreach ( $paths as $path ) {
					$column .= self::menu_link( array( 'path' => self::under( $panel['card'], $path ) ), $missing );
				}
			}
			$columns .= self::column( $column );
		}

		$card   = self::find( $panel['card'] );
		$column = $card ? '<!-- wp:soli/random-descendant-card {"parentId":' . $card->ID . '} /-->' : '';
		foreach ( $panel['links'] as $link ) {
			$column .= self::menu_link( $link, $missing );
		}
		$columns .= self::column( $column );

		return '<!-- wp:group {"className":"soli-mega-panel__content","layout":{"type":"constrained"}} -->'
			. '<div class="wp-block-group soli-mega-panel__content">'
			. '<!-- wp:columns --><div class="wp-block-columns">' . $columns . '</div><!-- /wp:columns -->'
			. '<!-- wp:spacer --><div style="height:100px" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->'
			. '</div><!-- /wp:group -->';
	}

	/**
	 * Panel paths are relative to the panel's page; a leading slash means site root.
	 *
	 * @param string $base Panel page path.
	 * @param string $path Item path.
	 * @return string Path from the site root.
	 */
	private static function under( string $base, string $path ): string {
		return str_starts_with( $path, '/' ) ? ltrim( $path, '/' ) : $base . '/' . $path;
	}

	/**
	 * One column wrapper.
	 *
	 * @param string $inner Block markup.
	 * @return string Block markup.
	 */
	private static function column( string $inner ): string {
		return '<!-- wp:column --><div class="wp-block-column">' . $inner . '</div><!-- /wp:column -->';
	}

	/**
	 * A soli/menu-link. Page links carry no label so they follow the page title.
	 *
	 * @param array<string, string> $link    Either `path`, or `custom` + `label`.
	 * @param string[]              $missing Receives unresolved paths.
	 * @return string Block markup.
	 */
	private static function menu_link( array $link, array &$missing ): string {
		if ( isset( $link['custom'] ) ) {
			$url   = home_url( $link['custom'] );
			$attrs = array(
				'linkType' => 'custom',
				'url'      => $url,
				'label'    => $link['label'],
			);
		} else {
			$page = self::find( $link['path'] );
			if ( ! $page ) {
				$missing[] = $link['path'];
				return '';
			}
			$attrs = array( 'postId' => $page->ID );
		}

		// Dynamic block without a registered save(), so it serializes self-closing.
		return '<!-- wp:soli/menu-link ' . self::json( $attrs ) . ' /-->';
	}

	/**
	 * A core/navigation-link to a page.
	 *
	 * @param string   $label Label.
	 * @param \WP_Post $page  Target page.
	 * @return string Block markup.
	 */
	private static function nav_link( string $label, \WP_Post $page ): string {
		return '<!-- wp:navigation-link ' . self::json( self::page_attrs( $label, $page ) ) . ' /-->';
	}

	/**
	 * Navigation attributes for a page target; core resolves the URL from the id at render.
	 *
	 * @param string   $label Label.
	 * @param \WP_Post $page  Target page.
	 * @return array<string, mixed> Attributes.
	 */
	private static function page_attrs( string $label, \WP_Post $page ): array {
		return array(
			'label' => $label,
			'type'  => 'page',
			'id'    => $page->ID,
			'url'   => get_permalink( $page ),
			'kind'  => 'post-type',
		);
	}

	/**
	 * Find a page by its path, falling back to the last slug when the page was
	 * moved elsewhere on an existing site.
	 *
	 * @param string $path Path below the site root.
	 * @return \WP_Post|null Page.
	 */
	private static function find( string $path ): ?\WP_Post {
		$page = get_page_by_path( $path );
		if ( $page instanceof \WP_Post && 'trash' !== $page->post_status ) {
			return $page;
		}

		$slug = basename( $path );

		// "overig" exists under two parents; a bare slug would pick either.
		if ( 'overig' === $slug ) {
			return null;
		}

		$found = get_posts(
			array(
				'post_type'        => 'page',
				'name'             => $slug,
				'post_status'      => array( 'publish', 'private', 'draft' ),
				'numberposts'      => 1,
				'suppress_filters' => false,
			)
		);

		return $found[0] ?? null;
	}

	/**
	 * Point every navigation block in a DB-customized header at the menu, and
	 * give it the top bar when it has none.
	 *
	 * Without a customization the theme file is used, and hidden-header.php
	 * already looks the menu up.
	 *
	 * @param int $menu_id wp_navigation ID.
	 * @return bool True when the customized header was changed.
	 */
	private static function repoint_custom_header( int $menu_id ): bool {
		$template = get_block_template( get_stylesheet() . '//header', 'wp_template_part' );
		if ( ! $template || empty( $template->wp_id ) ) {
			return false;
		}

		$blocks  = parse_blocks( $template->content );
		$changed = self::repoint( $blocks, $menu_id );

		// Saved before the top bar existed; the theme file would have it.
		if ( ! str_contains( $template->content, 'soli-topbar' ) && ! str_contains( $template->content, 'hidden-topbar' ) ) {
			array_unshift( $blocks, parse_blocks( '<!-- wp:pattern {"slug":"soli-gutenberg-theme/hidden-topbar"} /-->' )[0] );
			$changed = true;
		}

		if ( ! $changed ) {
			return false;
		}

		$result = wp_update_post(
			array(
				'ID'           => $template->wp_id,
				'post_content' => wp_slash( serialize_blocks( $blocks ) ),
			),
			true
		);

		return ! is_wp_error( $result );
	}

	/**
	 * Recursively set `ref` on core/navigation blocks and drop their inline items.
	 *
	 * @param array<int, array<string, mixed>> $blocks  Parsed blocks, changed in place.
	 * @param int                              $menu_id wp_navigation ID.
	 * @return bool True when anything changed.
	 */
	private static function repoint( array &$blocks, int $menu_id ): bool {
		$changed = false;

		foreach ( $blocks as &$block ) {
			if ( 'core/navigation' === $block['blockName'] ) {
				if ( ( $block['attrs']['ref'] ?? 0 ) !== $menu_id || ! empty( $block['innerBlocks'] ) ) {
					$block['attrs']['ref'] = $menu_id;
					$block['innerBlocks']  = array();
					$block['innerHTML']    = '';
					$block['innerContent'] = array();
					$changed               = true;
				}
				continue;
			}

			if ( ! empty( $block['innerBlocks'] ) && self::repoint( $block['innerBlocks'], $menu_id ) ) {
				$changed = true;
			}
		}

		return $changed;
	}

	/**
	 * Block-comment JSON, encoded the way serialize_block_attributes() does.
	 *
	 * @param array<string, mixed> $attrs Attributes.
	 * @return string JSON.
	 */
	private static function json( array $attrs ): string {
		return serialize_block_attributes( $attrs );
	}
}
