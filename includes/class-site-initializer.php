<?php
/**
 * Creates the Soli site structure from the content manifest.
 *
 * Idempotent throughout: every page and post is matched by slug first, so
 * re-running only fills gaps and never duplicates or overwrites edited content.
 * Overwriting is a separate, explicit run (see init_pages()): it rewrites the
 * existing post in place, so IDs, children and menu links survive and the
 * replaced content stays behind as a revision.
 *
 * Capability checks live in the caller (Setup_Screen), not here, so the same
 * code path is reusable from WP-CLI where there is no current user.
 *
 * @package Soli_Gutenberg_Theme
 * @since 0.1.0
 */

namespace Soli\GutenbergTheme;

defined( 'ABSPATH' ) || exit;

/**
 * Site structure installer.
 *
 * @since 0.1.0
 */
final class Site_Initializer {

	/**
	 * Keys to overwrite in the current run, true for every changed item.
	 *
	 * @var bool|string[]
	 */
	private static $overwrite = array();

	/**
	 * Whether the current run only compares and writes nothing.
	 *
	 * @var bool
	 */
	private static $dry_run = false;

	/**
	 * Items whose stored version differs from the theme, key => post ID.
	 *
	 * @var array<string, int>
	 */
	private static $changed = array();

	/**
	 * Items overwritten in the current run.
	 *
	 * @var string[]
	 */
	private static $overwritten = array();

	/**
	 * Create the page structure: pages, hierarchy, templates, front/posts/privacy
	 * page, plus the real news posts from Content_Manifest::posts().
	 *
	 * Deliberately excludes demo photos and demo news: this runs on real sites.
	 *
	 * @param bool|string[] $overwrite Keys (as changed_items() returns them) whose
	 *                                 existing page or post gets the theme version,
	 *                                 true for every changed one.
	 * @return array{created: string[], skipped: string[], overwritten: string[]} Report.
	 */
	public static function init_pages( $overwrite = array() ): array {
		self::$overwrite   = $overwrite;
		self::$overwritten = array();

		try {
			$report = self::run();
		} finally {
			self::$overwrite = array();
		}

		$report['overwritten'] = self::$overwritten;

		return $report;
	}

	/**
	 * Pages and posts whose content, title, parent or template differs from
	 * what the theme would create now. Writes nothing.
	 *
	 * @return array<string, int> Key => post ID.
	 */
	public static function changed_items(): array {
		self::$dry_run = true;
		self::$changed = array();

		try {
			self::run();
		} finally {
			self::$dry_run = false;
		}

		return self::$changed;
	}

	/**
	 * One pass over the manifest, shared by init_pages() and changed_items().
	 *
	 * @return array{created: string[], skipped: string[]} Report.
	 */
	private static function run(): array {
		$report = array(
			'created' => array(),
			'skipped' => array(),
		);

		// First, because the content files below embed its attachment ID.
		$imported    = false;
		$placeholder = self::$dry_run ? Placeholder_Image::id() : Placeholder_Image::ensure( $imported );
		if ( $imported ) {
			$report['created'][] = 'tijdelijke afbeelding';
		}

		$ids      = array();
		$deferred = array();

		foreach ( Content_Manifest::pages() as $page ) {
			$key    = $page['key'] ?? $page['slug'];
			$parent = ( '' !== $page['parent'] && isset( $ids[ $page['parent'] ] ) )
				? $ids[ $page['parent'] ]
				: 0;

			$defer   = ! empty( $page['after_groups'] );
			$content = static function () use ( $page ): string {
				return isset( $page['file'] )
					? Block_Content::render_file( $page['file'] )
					: $page['content'];
			};

			$result = self::ensure_page(
				$key,
				$page['slug'],
				$page['title'],
				$defer ? static fn(): string => '' : $content,
				$parent,
				$page['template'],
				$ids,
				! $defer
			);

			if ( $defer && $result['id'] > 0 ) {
				$deferred[ $key ] = array(
					'id'       => $result['id'],
					'created'  => $result['created'],
					'content'  => $content,
					'title'    => $page['title'],
					'parent'   => $parent,
					'template' => $page['template'],
				);
			}

			// Also applied to existing pages, so a site set up earlier gets the gate.
			if ( ! empty( $page['members_only'] ) && $result['id'] > 0 && ! self::$dry_run ) {
				update_post_meta( $result['id'], Members_Only::META_KEY, '1' );
			}

			$ids[ $key ] = $result['id'];
			$report[ $result['created'] ? 'created' : 'skipped' ][] = $page['slug'];
		}

		// Group pages hang under the orchestras overview.
		$orkesten  = $ids['orkesten-en-groepen'] ?? 0;
		$group_ids = array();

		foreach ( Content_Manifest::groups() as $group ) {
			$result = self::ensure_page(
				$group['slug'],
				$group['slug'],
				$group['title'],
				static fn(): string => Block_Content::render_file( 'page-group-' . $group['slug'] ),
				$orkesten,
				$group['template'] ?? 'page-group',
				$ids + $group_ids
			);

			$group_ids[ $group['slug'] ] = $result['id'];
			$report[ $result['created'] ? 'created' : 'skipped' ][] = $group['slug'];

			// Without a manual excerpt the overview card summarises the page itself,
			// breadcrumb and fact labels included. An excerpt set on the site wins.
			if ( ! empty( $group['excerpt'] ) && $result['id'] > 0 && ! self::$dry_run && '' === get_post_field( 'post_excerpt', $result['id'] ) ) {
				wp_update_post(
					array(
						'ID'           => $result['id'],
						'post_excerpt' => wp_slash( $group['excerpt'] ),
					)
				);
			}
		}

		foreach ( $deferred as $key => $page ) {
			if ( ! $page['created'] ) {
				self::replace( $key, $page['id'], $page['content'], $page['title'], $page['parent'], $page['template'] );
			} elseif ( ! self::$dry_run ) {
				wp_update_post(
					array(
						'ID'           => $page['id'],
						'post_content' => wp_slash( Block_Content::expand_patterns( ( $page['content'] )() ) ),
					)
				);
			}
		}

		// Home last: the slider bakes in the group page IDs resolved above.
		$home = self::ensure_page(
			'home',
			'home',
			'Home',
			static fn(): string => Content_Manifest::home_content( $group_ids ),
			0,
			''
		);
		$report[ $home['created'] ? 'created' : 'skipped' ][] = 'home';

		$post_ids = array();
		foreach ( Content_Manifest::posts() as $post ) {
			$result = self::ensure_post( $post );
			$report[ $result['created'] ? 'created' : 'skipped' ][] = $post['slug'];

			$post_ids[ $post['slug'] ] = $result['id'];
		}

		if ( self::$dry_run ) {
			return $report;
		}

		// Last, so a healed overview page finds the group pages it links to.
		foreach ( array_merge( $ids, $group_ids, array( 'home' => $home['id'] ) ) as $slug => $page_id ) {
			if ( $page_id > 0 && self::expand_existing( $page_id ) ) {
				$report['created'][] = $slug . ' (patroonverwijzing uitgeklapt)';
			}
		}

		if ( $home['id'] > 0 ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home['id'] );
		}
		if ( ! empty( $ids['nieuws'] ) ) {
			update_option( 'page_for_posts', $ids['nieuws'] );
		}
		if ( ! empty( $ids['privacy'] ) ) {
			update_option( 'wp_page_for_privacy_policy', $ids['privacy'] );
		}

		// Group pages feed the hero and the group cards, posts the single
		// template and the news cards; the other pages never show a thumbnail.
		foreach ( array_merge( $group_ids, $post_ids ) as $slug => $post_id ) {
			if ( self::set_placeholder_thumbnail( $post_id, $placeholder ) ) {
				$report['created'][] = $slug . ' (tijdelijke afbeelding)';
			}
		}

		return $report;
	}

	/**
	 * Seed the demo content: group photos and the news archive.
	 *
	 * Local/demo only: this puts mockup news and stock photography on the site.
	 *
	 * @return array{created: string[], skipped: string[]} Report.
	 */
	public static function seed_demo_content(): array {
		$report = array(
			'created' => array(),
			'skipped' => array(),
		);

		foreach ( Content_Manifest::groups() as $group ) {
			// Slug lookup, not get_page_by_path(): group pages are children of
			// orkesten-en-groepen, so their path is never the bare slug.
			$page_id = self::find_by_slug( $group['slug'], 'page' );
			if ( 0 === $page_id ) {
				$report['skipped'][] = $group['slug'] . ' (pagina bestaat nog niet)';
				continue;
			}

			$page = get_post( $page_id );

			if ( self::set_featured( $page->ID, $group['image'] ) ) {
				$report['created'][] = $group['slug'] . ' (afbeelding)';
			} else {
				$report['skipped'][] = $group['slug'] . ' (afbeelding)';
			}
		}

		foreach ( Content_Manifest::news_posts() as $post ) {
			$result = self::ensure_post( $post );
			$report[ $result['created'] ? 'created' : 'skipped' ][] = $post['slug'];

			if ( $result['id'] > 0 && ! empty( $post['image'] ) ) {
				self::set_featured( $result['id'], $post['image'] );
			}
		}

		// Retire the WordPress sample post so the news index shows only Soli items.
		$hello = self::find_by_slug( 'hello-world', 'post' );
		if ( $hello > 0 ) {
			wp_delete_post( $hello, true );
			$report['created'][] = 'hello-world verwijderd';
		}

		return $report;
	}

	/**
	 * Create a page once, matched by slug (see find_page()).
	 *
	 * The content is a callable so files are only rendered for pages that are
	 * actually created. Pattern references are expanded before saving, so the
	 * page owns its blocks and later theme changes to a pattern leave it alone.
	 *
	 * @param string   $key      Manifest key, unique where slugs are not.
	 * @param string   $slug     Page slug.
	 * @param string   $title    Page title.
	 * @param callable $content  Returns block markup.
	 * @param int      $parent   Parent page ID, 0 for top level.
	 * @param string   $template Block template slug from theme.json customTemplates.
	 * @param int[]    $claimed  Pages already matched to other manifest entries.
	 * @param bool     $replace  Compare and overwrite an existing page here; false
	 *                           when the caller does that later.
	 * @return array{id: int, created: bool} The page ID and whether it was just created.
	 */
	private static function ensure_page( string $key, string $slug, string $title, callable $content, int $parent, string $template, array $claimed = array(), bool $replace = true ): array {
		$existing = self::find_page( $slug, $parent, $claimed );

		if ( $existing > 0 ) {
			if ( $replace ) {
				self::replace( $key, $existing, $content, $title, $parent, $template );
			}

			return array(
				'id'      => $existing,
				'created' => false,
			);
		}

		if ( self::$dry_run ) {
			return array(
				'id'      => 0,
				'created' => true,
			);
		}

		// wp_insert_post() expects slashed data and unslashes it internally.
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $title,
				'post_parent'  => $parent,
				'post_content' => wp_slash( Block_Content::expand_patterns( $content() ) ),
			),
			true
		);

		if ( is_wp_error( $id ) ) {
			return array(
				'id'      => 0,
				'created' => false,
			);
		}

		if ( '' !== $template ) {
			update_post_meta( $id, '_wp_page_template', $template );
		}

		return array(
			'id'      => (int) $id,
			'created' => true,
		);
	}

	/**
	 * Create a news post once, matched by slug.
	 *
	 * @param array<string, string> $post Post definition from the manifest.
	 * @return array{id: int, created: bool} The post ID and whether it was just created.
	 */
	private static function ensure_post( array $post ): array {
		$existing = self::find_by_slug( $post['slug'], 'post' );
		$content  = static function () use ( $post ): string {
			return isset( $post['file'] ) ? Block_Content::render_file( $post['file'] ) : $post['content'];
		};

		if ( $existing > 0 ) {
			self::replace( $post['slug'], $existing, $content, $post['title'], 0, $post['template'] ?? '' );

			return array(
				'id'      => $existing,
				'created' => false,
			);
		}

		if ( self::$dry_run ) {
			return array(
				'id'      => 0,
				'created' => true,
			);
		}

		$id = wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_name'    => $post['slug'],
				'post_title'   => $post['title'],
				'post_date'    => $post['date'],
				'post_excerpt' => wp_slash( $post['excerpt'] ),
				'post_content' => wp_slash( Block_Content::expand_patterns( $content() ) ),
			),
			true
		);

		if ( is_wp_error( $id ) ) {
			return array(
				'id'      => 0,
				'created' => false,
			);
		}

		if ( ! empty( $post['template'] ) ) {
			update_post_meta( $id, '_wp_page_template', $post['template'] );
		}

		return array(
			'id'      => (int) $id,
			'created' => true,
		);
	}

	/**
	 * Compare an existing page or post with the theme version and, when asked
	 * for, overwrite it. wp_update_post() keeps the old version as a revision.
	 *
	 * Posts pass parent 0, which is also what they store.
	 *
	 * @param string   $key      Manifest key.
	 * @param int      $id       Existing post ID.
	 * @param callable $content  Returns block markup.
	 * @param string   $title    Title from the manifest.
	 * @param int      $parent   Parent page ID from the manifest.
	 * @param string   $template Template slug, '' for the default.
	 * @return void
	 */
	private static function replace( string $key, int $id, callable $content, string $title, int $parent, string $template ): void {
		$wanted = true === self::$overwrite || in_array( $key, (array) self::$overwrite, true );
		if ( ! self::$dry_run && ! $wanted ) {
			return;
		}

		$post   = get_post( $id );
		$markup = Block_Content::expand_patterns( $content() );

		$same = self::normalize( $post->post_content ) === self::normalize( $markup )
			&& $post->post_title === $title
			&& (int) $post->post_parent === $parent
			&& get_page_template_slug( $id ) === $template;

		if ( $same ) {
			return;
		}

		if ( self::$dry_run ) {
			self::$changed[ $key ] = $id;
			return;
		}

		$updated = wp_update_post(
			array(
				'ID'           => $id,
				'post_title'   => wp_slash( $title ),
				'post_parent'  => $parent,
				'post_content' => wp_slash( $markup ),
			),
			true
		);

		if ( is_wp_error( $updated ) ) {
			return;
		}

		if ( '' === $template ) {
			delete_post_meta( $id, '_wp_page_template' );
		} else {
			update_post_meta( $id, '_wp_page_template', $template );
		}

		self::$overwritten[] = $key;
	}

	/**
	 * Content as compared by replace(). The editor and the REST API re-save
	 * without the indentation of the content files, swap entities (&rsquo; for ’)
	 * and re-encode block attributes (\u2192 for →), so none of that counts.
	 *
	 * @param string $content Block markup.
	 * @return string Normalized markup.
	 */
	private static function normalize( string $content ): string {
		$content = serialize_blocks( parse_blocks( $content ) );
		$content = html_entity_decode( $content, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$content = preg_replace( '/\s+/u', ' ', $content );

		return trim( preg_replace( '/>\s+</', '><', $content ) );
	}

	/**
	 * Expand pattern references left in a page by an earlier version of the
	 * initializer, which stored references instead of blocks. Once those
	 * patterns left patterns/ such a page would render empty.
	 *
	 * @param int $page_id Page ID.
	 * @return bool True when the page was rewritten.
	 */
	private static function expand_existing( int $page_id ): bool {
		$content = (string) get_post_field( 'post_content', $page_id, 'raw' );
		if ( ! Block_Content::has_pattern_reference( $content ) ) {
			return false;
		}

		$expanded = Block_Content::expand_patterns( $content );
		if ( $expanded === $content ) {
			return false;
		}

		$updated = wp_update_post(
			array(
				'ID'           => $page_id,
				'post_content' => wp_slash( $expanded ),
			),
			true
		);

		return ! is_wp_error( $updated );
	}

	/**
	 * Find a page by slug, preferring one under the given parent.
	 *
	 * Two pages may share a slug under different parents (both
	 * /orkesten-en-groepen/overig/ and /vereniging/overig/ exist). A same-parent match wins;
	 * otherwise any page with the slug that no other entry claimed, so pages
	 * that live elsewhere on an existing site are still adopted.
	 *
	 * @param string $slug    Page slug.
	 * @param int    $parent  Expected parent ID.
	 * @param int[]  $claimed Pages already matched to other manifest entries.
	 * @return int Page ID, or 0 when not found.
	 */
	private static function find_page( string $slug, int $parent, array $claimed ): int {
		$found = get_posts(
			array(
				'post_type'        => 'page',
				'name'             => $slug,
				'post_status'      => 'any',
				'numberposts'      => -1,
				'fields'           => 'ids',
				'suppress_filters' => false,
			)
		);

		foreach ( $found as $id ) {
			if ( wp_get_post_parent_id( $id ) === $parent ) {
				return (int) $id;
			}
		}

		foreach ( $found as $id ) {
			if ( ! in_array( (int) $id, $claimed, true ) ) {
				return (int) $id;
			}
		}

		return 0;
	}

	/**
	 * Find a post of any status by its exact slug.
	 *
	 * Slug lookup rather than get_page_by_path(), which matches the full
	 * hierarchical path and therefore misses every child page.
	 *
	 * @param string $slug      Post slug.
	 * @param string $post_type Post type.
	 * @return int Post ID, or 0 when not found.
	 */
	private static function find_by_slug( string $slug, string $post_type ): int {
		$found = get_posts(
			array(
				'post_type'        => $post_type,
				'name'             => $slug,
				'post_status'      => 'any',
				'numberposts'      => 1,
				'fields'           => 'ids',
				'suppress_filters' => false,
			)
		);

		return empty( $found ) ? 0 : (int) $found[0];
	}

	/**
	 * Give a post the placeholder as thumbnail when it has none.
	 *
	 * @param int $post_id     Post or page ID.
	 * @param int $placeholder Placeholder attachment ID.
	 * @return bool True when the thumbnail was set.
	 */
	private static function set_placeholder_thumbnail( int $post_id, int $placeholder ): bool {
		if ( $post_id <= 0 || $placeholder <= 0 || has_post_thumbnail( $post_id ) ) {
			return false;
		}

		return (bool) set_post_thumbnail( $post_id, $placeholder );
	}

	/**
	 * Attach a demo photo from the theme as the featured image, once.
	 *
	 * @param int    $post_id Target post or page.
	 * @param string $image   Path relative to assets/images/demo/.
	 * @return bool True when an image was imported, false when skipped or missing.
	 */
	private static function set_featured( int $post_id, string $image ): bool {
		$existing = (int) get_post_thumbnail_id( $post_id );

		// The placeholder only stands in until a real photo arrives.
		if ( $existing && Placeholder_Image::is_thumbnail_of( $post_id ) ) {
			$existing = 0;
		}

		if ( $existing ) {
			$file = get_attached_file( $existing );

			if ( $file && file_exists( $file ) ) {
				return false;
			}

			/*
			 * Dangling thumbnail: the attachment row outlived its file, which is
			 * what happens when wp-content/uploads is wiped while the database
			 * volume survives. Without this the seeder reports "overgeslagen"
			 * forever and every featured image keeps 404ing.
			 */
			wp_delete_attachment( $existing, true );
			delete_post_thumbnail( $post_id );
		}

		$source = get_theme_file_path( 'assets/images/demo/' . $image );
		if ( ! file_exists( $source ) ) {
			return false;
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$tmp = wp_tempnam( basename( $source ) );
		if ( ! $tmp || ! copy( $source, $tmp ) ) {
			return false;
		}

		$attachment_id = media_handle_sideload(
			array(
				'name'     => basename( $source ),
				'tmp_name' => $tmp,
			),
			$post_id
		);

		if ( is_wp_error( $attachment_id ) ) {
			// media_handle_sideload() only removes the temp file on success.
			if ( file_exists( $tmp ) ) {
				wp_delete_file( $tmp );
			}
			return false;
		}

		set_post_thumbnail( $post_id, $attachment_id );

		return true;
	}
}
