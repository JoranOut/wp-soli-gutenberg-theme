<?php
/**
 * Creates the veelgestelde vragen (soli_faq, wp-soli-faq-plugin) and their
 * topics from content/faqs/faqs.json, which bin/build-faqs.mjs generates.
 * Soli setup and `wp soli init-faqs` create and publish them once.
 *
 * @package Soli_Gutenberg_Theme
 */

namespace Soli\GutenbergTheme;

defined( 'ABSPATH' ) || exit;

final class Faq_Installer {

	private const POST_TYPE   = 'soli_faq';
	private const TAXONOMY    = 'soli_faq_topic';
	private const PUBLIC_META = 'soli_faq_public';

	/**
	 * @return array{topics: array<int, array{slug: string, name: string, description: string}>, faqs: array<int, array{slug: string, title: string, content: string, topics: string[], public: bool}>}
	 */
	public static function data(): array {
		$data = json_decode( (string) file_get_contents( get_template_directory() . '/content/faqs/faqs.json' ), true );

		return array(
			'topics' => $data['topics'] ?? array(),
			'faqs'   => $data['faqs'] ?? array(),
		);
	}

	/**
	 * Create every topic and FAQ that does not exist yet. Never overwrites.
	 *
	 * @return array{created: string[], skipped: string[], warnings: string[]} Run report.
	 */
	public static function install(): array {
		$report = array(
			'created'  => array(),
			'skipped'  => array(),
			'warnings' => array(),
		);

		if ( ! post_type_exists( self::POST_TYPE ) || ! taxonomy_exists( self::TAXONOMY ) ) {
			$report['warnings'][] = __( 'Geen veelgestelde vragen aangemaakt: activeer eerst de plugin wp-soli-faq-plugin.', 'soli-gutenberg-theme' );
			return $report;
		}

		$data      = self::data();
		$topic_ids = self::install_topics( $data['topics'], $report );

		foreach ( $data['faqs'] as $order => $faq ) {
			if ( self::exists( $faq['slug'], $faq['title'] ) ) {
				$report['skipped'][] = $faq['title'];
				continue;
			}

			$id = wp_insert_post(
				array(
					'post_type'    => self::POST_TYPE,
					'post_status'  => 'publish',
					'post_name'    => $faq['slug'],
					'post_title'   => $faq['title'],
					'post_content' => wp_slash( $faq['content'] ),
					'menu_order'   => $order,
				),
				true
			);

			if ( is_wp_error( $id ) ) {
				$report['warnings'][] = $faq['title'] . ': ' . $id->get_error_message();
				continue;
			}

			$terms = array_values( array_filter( array_map( static fn( $slug ) => $topic_ids[ $slug ] ?? 0, $faq['topics'] ) ) );
			wp_set_object_terms( $id, $terms, self::TAXONOMY );

			if ( $faq['public'] ) {
				update_post_meta( $id, self::PUBLIC_META, '1' );
			}

			$report['created'][] = $faq['title'];
		}

		return $report;
	}

	/**
	 * An existing topic with the same slug is reused and keeps its name.
	 *
	 * @param array<int, array{slug: string, name: string, description: string}> $topics Topics.
	 * @param array{warnings: string[]}                                         $report Run report.
	 * @return array<string, int> Slug => term id.
	 */
	private static function install_topics( array $topics, array &$report ): array {
		$ids = array();

		foreach ( $topics as $topic ) {
			$term = get_term_by( 'slug', $topic['slug'], self::TAXONOMY );
			if ( $term ) {
				$ids[ $topic['slug'] ] = (int) $term->term_id;
				continue;
			}

			$term = wp_insert_term(
				$topic['name'],
				self::TAXONOMY,
				array(
					'slug'        => $topic['slug'],
					'description' => $topic['description'],
				)
			);

			if ( is_wp_error( $term ) ) {
				$report['warnings'][] = $topic['name'] . ': ' . $term->get_error_message();
			} else {
				$ids[ $topic['slug'] ] = (int) $term['term_id'];
			}
		}

		return $ids;
	}

	/**
	 * Reads the table directly: the FAQ plugin hides members-only FAQs from
	 * logged-out queries, and WP-CLI runs logged out. A FAQ with the same
	 * title counts too, so one made by hand is not doubled.
	 */
	private static function exists( string $slug, string $title ): bool {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return (bool) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts} WHERE post_type = %s AND post_status NOT IN ( 'trash', 'auto-draft' ) AND ( post_name = %s OR post_title = %s ) LIMIT 1",
				self::POST_TYPE,
				$slug,
				$title
			)
		);
	}
}
