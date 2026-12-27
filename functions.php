<?php
/**
 * Soli Gutenberg Theme functions and definitions.
 *
 * @package Soli_Gutenberg_Theme
 * @since 0.1.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme version constant.
 *
 * @since 0.1.0
 */
define( 'SOLI_GUTENBERG_THEME__VERSION', '0.1.0' );

require_once get_template_directory() . '/includes/class-content-manifest.php';
require_once get_template_directory() . '/includes/class-block-content.php';
require_once get_template_directory() . '/includes/class-placeholder-image.php';
require_once get_template_directory() . '/includes/class-dino-image.php';
require_once get_template_directory() . '/includes/class-site-initializer.php';
require_once get_template_directory() . '/includes/class-main-menu.php';
require_once get_template_directory() . '/includes/class-taken-installer.php';
require_once get_template_directory() . '/includes/class-faq-installer.php';
require_once get_template_directory() . '/includes/class-setup-screen.php';
require_once get_template_directory() . '/includes/class-attachment-info.php';
require_once get_template_directory() . '/includes/class-members-only.php';
require_once get_template_directory() . '/includes/class-repeated-excerpt.php';

\Soli\GutenbergTheme\Setup_Screen::register();
\Soli\GutenbergTheme\Attachment_Info::register();
\Soli\GutenbergTheme\Members_Only::register();
\Soli\GutenbergTheme\Repeated_Excerpt::register();

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once get_template_directory() . '/includes/class-cli.php';
	\Soli\GutenbergTheme\CLI::register();
}

/**
 * Theme setup.
 *
 * @since 0.1.0
 */
function soli_gutenberg_theme_setup(): void {
	load_theme_textdomain( 'soli-gutenberg-theme', get_template_directory() . '/languages' );

	// Editor stylesheet so the editor canvas matches the front end.
	add_editor_style( 'assets/css/soli.css' );
}
add_action( 'after_setup_theme', 'soli_gutenberg_theme_setup' );

/**
 * Give the post (news) block editor a paper writing canvas.
 *
 * Editor-only and scoped to the "post" post-type editor screen, so pages, the
 * Site Editor and the front end are untouched. Registered on current_screen so
 * the extra editor stylesheet is only added for the relevant screen.
 *
 * @since 0.1.0
 *
 * @param WP_Screen $screen Current admin screen.
 */
function soli_gutenberg_theme_post_editor_style( WP_Screen $screen ): void {
	if ( 'post' === $screen->base && 'post' === $screen->post_type ) {
		add_editor_style( 'assets/css/editor-post.css' );
	}
}
add_action( 'current_screen', 'soli_gutenberg_theme_post_editor_style' );

/**
 * Fix Query Loop pagination when the block sets an "offset".
 *
 * Core mis-computes the SQL offset for offset queries on paged requests, so
 * page 2 overlaps page 1 (WordPress core bug). Recompute the absolute offset
 * as (perPage × (page − 1)) + the block's own offset. Scoped to blocks that
 * actually declare an offset so ordinary queries are untouched.
 *
 * @since 0.1.0
 *
 * @param array    $query The compiled WP_Query args.
 * @param WP_Block $block The block instance.
 * @param int      $page  The current page number.
 * @return array The adjusted query args.
 */
function soli_gutenberg_theme_fix_query_offset( array $query, WP_Block $block, int $page ): array {
	$context = $block->context['query'] ?? array();
	$offset  = isset( $context['offset'] ) ? (int) $context['offset'] : 0;

	if ( $offset > 0 ) {
		$per_page         = isset( $context['perPage'] ) ? (int) $context['perPage'] : (int) get_option( 'posts_per_page' );
		$query['offset']  = ( $per_page * ( $page - 1 ) ) + $offset;
	}

	return $query;
}
add_filter( 'query_loop_block_query_vars', 'soli_gutenberg_theme_fix_query_offset', 10, 3 );

/**
 * Let the soli/post-search block filter a Query Loop from the URL.
 *
 * Core's Query Loop reads only `query-{queryId}-page` from the URL; filtering by
 * a search term is still experimental in Gutenberg. This bridges the gap: the
 * search block writes `?q=term` (plus an optional `?q_type=post_type` scope) and
 * this filter injects it into the loop's WP_Query args.
 *
 * Scoping lives entirely in the URL rather than in a registry, because core/query
 * declares `namespace` as an attribute but does not expose it via providesContext
 * (verified against WP 7.0), so PHP cannot otherwise tell two loops apart. With
 * no scope param the term applies to every non-inherited loop on the page, which
 * is the common single-loop case.
 *
 * Loops set to "inherit query from template" are left alone: those render from
 * the main query and never reach this filter.
 *
 * @since 0.1.0
 *
 * @param array    $query The compiled WP_Query args.
 * @param WP_Block $block The block instance.
 * @param int      $page  The current page number.
 * @return array The adjusted query args.
 */
function soli_gutenberg_theme_query_loop_search( array $query, WP_Block $block, int $page ): array {
	/**
	 * Search parameter names honoured by the Query Loop search bridge.
	 *
	 * Add a name here when a page carries more than one soli/post-search block.
	 *
	 * @since 0.1.0
	 *
	 * @param string[] $params URL parameter names.
	 */
	$params = (array) apply_filters( 'soli_post_search_params', array( 'q' ) );

	foreach ( $params as $param ) {
		$param = sanitize_key( $param );

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public, read-only search; no state is changed.
		$term = isset( $_GET[ $param ] ) ? sanitize_text_field( wp_unslash( $_GET[ $param ] ) ) : '';

		if ( '' === $term ) {
			continue;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- See above.
		$scope = isset( $_GET[ $param . '_type' ] ) ? sanitize_key( wp_unslash( $_GET[ $param . '_type' ] ) ) : '';

		if ( '' !== $scope && ! in_array( $scope, (array) ( $query['post_type'] ?? array() ), true ) ) {
			continue;
		}

		$query['s'] = $term;

		// build_query_vars_from_query_block() always writes an explicit orderby
		// (default "date"), so relevance ranking has to be forced back on.
		$query['orderby'] = 'relevance';

		break;
	}

	return $query;
}
add_filter( 'query_loop_block_query_vars', 'soli_gutenberg_theme_query_loop_search', 10, 3 );

/**
 * Enqueue theme styles.
 *
 * @since 0.1.0
 */
function soli_gutenberg_theme_enqueue_styles(): void {
	$version = SOLI_GUTENBERG_THEME__VERSION;

	// In development, cache-bust on every file change.
	if ( 'theme' === wp_get_development_mode() ) {
		$version = (string) filemtime( get_theme_file_path( 'assets/css/soli.css' ) );
	}

	wp_enqueue_style(
		'soli-gutenberg-theme',
		get_theme_file_uri( 'assets/css/soli.css' ),
		array(),
		$version
	);

	// Playful musical-note click burst (see assets/js/soli-notes.js).
	$notes_version = SOLI_GUTENBERG_THEME__VERSION;
	if ( 'theme' === wp_get_development_mode() ) {
		$notes_version = (string) filemtime( get_theme_file_path( 'assets/js/soli-notes.js' ) );
	}

	wp_enqueue_script(
		'soli-notes',
		get_theme_file_uri( 'assets/js/soli-notes.js' ),
		array(),
		$notes_version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'soli_gutenberg_theme_enqueue_styles' );

/**
 * Match the post editor's writing width to the front end.
 *
 * On the front end the single template places post content in a ~736px column
 * beside the 280px sidebar, while the editor canvas otherwise uses the 1100px
 * content size. This injects an editor-only style that caps the writing column
 * to the same width. Scoped to the post editor (via the editor context's post
 * type) so pages and the site/template editor keep their own widths. Added
 * through block_editor_settings_all (rather than the shared editor stylesheet)
 * so it loads after the theme.json global styles and reliably wins the cascade.
 *
 * @param array                    $settings Block editor settings.
 * @param WP_Block_Editor_Context  $context  Current editor context.
 * @return array Filtered settings.
 */
function soli_gutenberg_theme_editor_content_width( array $settings, $context ): array {
	if ( empty( $context->post ) || ! ( $context->post instanceof WP_Post ) || 'post' !== $context->post->post_type ) {
		return $settings;
	}

	$settings['styles'][] = array(
		'css' => '.is-root-container{--wp--style--global--content-size:736px;}'
			. '.is-root-container > :not(.alignfull):not(.alignwide){max-width:736px;margin-left:auto;margin-right:auto;}',
	);

	return $settings;
}
add_filter( 'block_editor_settings_all', 'soli_gutenberg_theme_editor_content_width', 10, 2 );

/**
 * Register theme-bundled blocks from the build manifest (WP 6.8 API).
 *
 * @since 0.1.0
 */
function soli_gutenberg_theme_register_blocks(): void {
	$manifest = get_theme_file_path( 'build/blocks-manifest.php' );

	if ( file_exists( $manifest ) && function_exists( 'wp_register_block_types_from_metadata_collection' ) ) {
		wp_register_block_types_from_metadata_collection(
			get_theme_file_path( 'build/blocks' ),
			$manifest
		);
	}
}
add_action( 'init', 'soli_gutenberg_theme_register_blocks' );

/**
 * Load the inline file-chip format (src/formats/file-chip) in the editor.
 */
function soli_gutenberg_theme_enqueue_formats(): void {
	$asset_file = get_theme_file_path( 'build/formats/file-chip.asset.php' );
	if ( ! file_exists( $asset_file ) ) {
		return;
	}
	$asset = require $asset_file;

	wp_enqueue_script(
		'soli-file-chip',
		get_theme_file_uri( 'build/formats/file-chip.js' ),
		$asset['dependencies'],
		$asset['version'],
		true
	);
	wp_set_script_translations( 'soli-file-chip', 'soli-gutenberg-theme', get_template_directory() . '/languages' );
}
add_action( 'enqueue_block_editor_assets', 'soli_gutenberg_theme_enqueue_formats' );

/**
 * Register block style variations.
 *
 * @since 0.1.0
 */
function soli_gutenberg_theme_register_block_styles(): void {
	// Outline button: transparent with maroon border.
	register_block_style(
		'core/button',
		array(
			'name'       => 'outline-maroon',
			'label'      => __( 'Outline', 'soli-gutenberg-theme' ),
			'style_data' => array(
				'color'  => array(
					'background' => 'transparent',
					'text'       => 'var:preset|color|maroon',
				),
				'border' => array(
					'color' => 'var:preset|color|maroon',
					'width' => '1px',
					'style' => 'solid',
				),
			),
		)
	);

	// Cream call-to-action button for dark grounds (named gold-cta for existing content).
	register_block_style(
		'core/button',
		array(
			'name'       => 'gold-cta',
			'label'      => __( 'Light CTA', 'soli-gutenberg-theme' ),
			'style_data' => array(
				'color' => array(
					'background' => 'var:preset|color|cream',
					'text'       => 'var:preset|color|maroon',
				),
			),
		)
	);

	// Soli card: white surface with the signature asymmetric corner radius.
	register_block_style(
		'core/group',
		array(
			'name'       => 'soli-card',
			'label'      => __( 'Soli card', 'soli-gutenberg-theme' ),
			'style_data' => array(
				'color'   => array(
					'background' => 'var:preset|color|white',
				),
				'border'  => array(
					'color'  => 'var:preset|color|line',
					'width'  => '1px',
					'style'  => 'solid',
					'radius' => 'var(--wp--custom--card-radius)',
				),
				'shadow'  => 'var(--wp--custom--shadow--card)',
				'spacing' => array(
					'padding' => array(
						'top'    => 'var:preset|spacing|40',
						'right'  => 'var:preset|spacing|40',
						'bottom' => 'var:preset|spacing|40',
						'left'   => 'var:preset|spacing|40',
					),
				),
			),
		)
	);

	// Soli panel: like the card, but with a maroon title bar (see .is-style-soli-panel
	// in soli.css). Padding is dropped here so the header band can run full-bleed.
	// Flat (border only, no drop shadow) to match the mockup's index/aside cards.
	register_block_style(
		'core/group',
		array(
			'name'       => 'soli-panel',
			'label'      => __( 'Soli panel', 'soli-gutenberg-theme' ),
			'style_data' => array(
				'color'   => array(
					'background' => 'var:preset|color|white',
				),
				'border'  => array(
					'color'  => 'var:preset|color|line',
					'width'  => '1px',
					'style'  => 'solid',
					'radius' => 'var(--wp--custom--card-radius)',
				),
				'spacing' => array(
					'padding' => array(
						'top'    => '0',
						'right'  => '0',
						'bottom' => '0',
						'left'   => '0',
					),
				),
			),
		)
	);

	// Placeholder card: dashed outline for not-yet-available plugin features.
	register_block_style(
		'core/group',
		array(
			'name'       => 'soli-placeholder',
			'label'      => __( 'Placeholder', 'soli-gutenberg-theme' ),
			'style_data' => array(
				'color'  => array(
					'background' => 'var:preset|color|paper',
					'text'       => 'var:preset|color|muted',
				),
				'border' => array(
					'color'  => 'var:preset|color|sand',
					'width'  => '2px',
					'style'  => 'dashed',
					'radius' => 'var(--wp--custom--card-radius)',
				),
			),
		)
	);

	// Kids card: the warmer, rounder card on children's pages. A dino image
	// with class soli-dino-peek inside stands on its top edge (soli.css).
	register_block_style(
		'core/group',
		array(
			'name'       => 'soli-kids',
			'label'      => __( 'Kinderkaart', 'soli-gutenberg-theme' ),
			'style_data' => array(
				'color'   => array(
					'background' => 'var:preset|color|paper',
				),
				'border'  => array(
					'color'  => 'var:preset|color|sand',
					'width'  => '2px',
					'style'  => 'solid',
					'radius' => '22px 22px 6px 22px',
				),
				'spacing' => array(
					'padding' => array(
						'top'    => 'var:preset|spacing|40',
						'right'  => 'var:preset|spacing|40',
						'bottom' => 'var:preset|spacing|40',
						'left'   => 'var:preset|spacing|40',
					),
				),
			),
		)
	);

	// Soli quote: gold left rule with an italic display pull-quote (styled in
	// soli.css; a left-only border + font change can't be expressed as style_data).
	register_block_style(
		'core/quote',
		array(
			'name'  => 'soli-quote',
			'label' => __( 'Soli citaat', 'soli-gutenberg-theme' ),
		)
	);
}
add_action( 'init', 'soli_gutenberg_theme_register_block_styles' );

/**
 * Register the Soli pattern category.
 *
 * @since 0.1.0
 */
function soli_gutenberg_theme_register_pattern_category(): void {
	register_block_pattern_category(
		'soli',
		array(
			'label'       => __( 'Soli', 'soli-gutenberg-theme' ),
			'description' => __( 'Patterns for the Soli website.', 'soli-gutenberg-theme' ),
		)
	);
}
add_action( 'init', 'soli_gutenberg_theme_register_pattern_category' );

/**
 * Initialize GitHub theme updater.
 *
 * @since 0.1.0
 */
function soli_gutenberg_theme_github_updater(): void {
	include_once get_template_directory() . '/updater.php';

	if ( class_exists( 'Soli\GutenbergTheme\WP_GitHub_Theme_Updater' ) ) {
		$config = array(
			'slug'         => 'wp-soli-gutenberg-theme',
			'api_url'      => 'https://api.github.com/repos/JoranOut/wp-soli-gutenberg-theme',
			'raw_url'      => 'https://raw.githubusercontent.com/JoranOut/wp-soli-gutenberg-theme/main',
			'github_url'   => 'https://github.com/JoranOut/wp-soli-gutenberg-theme',
			'zip_url'      => 'https://github.com/JoranOut/wp-soli-gutenberg-theme/releases/latest/download/wp-soli-gutenberg-theme.zip',
			// Both ends of the supported range are rewritten at packaging time by
			// the nightly and release workflows, from the same two numbers the
			// e2e matrix runs against: 'requires' from package.json's
			// wordpress.requiresAtLeast, 'tested' from wordpress.org's current
			// release. Do not reformat - the workflows match on this shape.
			'requires'     => '6.9',
			'tested'       => '7.0.4',
			'requires_php' => '8.2',
			'readme'       => 'README.md',
		);

		new \Soli\GutenbergTheme\WP_GitHub_Theme_Updater( $config );
	}
}
add_action( 'init', 'soli_gutenberg_theme_github_updater' );

/**
 * The page a soli/group-card may show, or null.
 *
 * pageId is a free integer, so without this check a card could surface the
 * title, image and excerpt of any published post type, including content
 * that other plugins gate elsewhere.
 *
 * @since 0.1.0
 *
 * @param int $page_id Page ID from the block attributes.
 * @return WP_Post|null
 */
function soli_gutenberg_theme_card_page( $page_id ) {
	$page = $page_id ? get_post( absint( $page_id ) ) : null;

	if ( ! $page || 'page' !== $page->post_type || ! is_post_publicly_viewable( $page ) || '' !== $page->post_password ) {
		return null;
	}

	return $page;
}

/**
 * Serve YouTube oEmbeds from youtube-nocookie.com, so no cookies are set
 * before the visitor plays the video.
 *
 * @since 0.1.0
 *
 * @param string|false $html oEmbed HTML.
 * @return string|false
 */
function soli_gutenberg_theme_youtube_nocookie( $html ) {
	if ( ! is_string( $html ) || false === stripos( $html, 'youtube.com' ) ) {
		return $html;
	}

	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag( 'iframe' ) ) {
		$src = $tags->get_attribute( 'src' );
		if ( ! is_string( $src ) ) {
			continue;
		}
		$rewritten = preg_replace( '#^(https?:)?//(www\.)?youtube\.com/#i', 'https://www.youtube-nocookie.com/', $src );
		if ( $rewritten !== $src ) {
			$tags->set_attribute( 'src', $rewritten );
		}
	}

	return $tags->get_updated_html();
}
add_filter( 'embed_oembed_html', 'soli_gutenberg_theme_youtube_nocookie' );

/**
 * The group hero shows the excerpt only when one was written by hand; an
 * automatic excerpt would repeat the opening of the content right below it.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function soli_gutenberg_theme_hero_manual_excerpt( string $block_content, array $block ): string {
	$class = (string) ( $block['attrs']['className'] ?? '' );
	if ( ! str_contains( $class, 'soli-group-hero-lede' ) ) {
		return $block_content;
	}

	return has_excerpt() ? $block_content : '';
}
add_filter( 'render_block_core/post-excerpt', 'soli_gutenberg_theme_hero_manual_excerpt', 10, 2 );
