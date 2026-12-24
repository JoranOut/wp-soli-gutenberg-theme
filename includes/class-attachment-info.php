<?php
/**
 * Facts about a media-library file for soli/attachment and the inline file chip.
 *
 * @package Soli_Gutenberg_Theme
 */

namespace Soli\GutenbergTheme;

defined( 'ABSPATH' ) || exit;

/**
 * Reads type, size, page count, dimensions and duration of an attachment.
 * Everything is resolved at render time, so a replaced file shows its new facts.
 */
class Attachment_Info {

	private const PAGE_COUNT_META = '_soli_page_count';

	/** PDFs larger than this are not scanned for a page count. */
	private const PAGE_SCAN_LIMIT = 30 * MB_IN_BYTES;

	public static function register(): void {
		add_filter( 'wp_generate_attachment_metadata', array( self::class, 'store_page_count' ), 10, 2 );
		add_filter( 'render_block', array( self::class, 'refresh_chips' ), 10, 1 );
	}

	/**
	 * @return array{id:int,url:string,title:string,ext:string,kind:string,label:string,meta:string[],size:string,thumb:string}|null
	 */
	public static function get( int $id ): ?array {
		$post = $id ? get_post( $id ) : null;
		if ( ! $post || 'attachment' !== $post->post_type ) {
			return null;
		}

		$url  = (string) wp_get_attachment_url( $id );
		$file = (string) get_attached_file( $id );
		$mime = (string) get_post_mime_type( $id );
		$ext  = strtolower( pathinfo( $file ? $file : $url, PATHINFO_EXTENSION ) );
		$kind = self::kind( $mime, $ext );
		$data = wp_get_attachment_metadata( $id );
		$data = is_array( $data ) ? $data : array();

		$bytes = (int) ( $data['filesize'] ?? 0 );
		if ( ! $bytes && $file && file_exists( $file ) ) {
			$bytes = (int) filesize( $file );
		}
		$size = $bytes ? self::format_size( $bytes ) : '';

		$meta = array( strtoupper( $ext ) );
		if ( 'pdf' === $ext ) {
			$pages = self::page_count( $id, $file );
			if ( $pages ) {
				/* translators: %d: number of pages. */
				$meta[] = sprintf( _n( '%d pagina', "%d pagina's", $pages, 'soli-gutenberg-theme' ), $pages );
			}
		}
		if ( ! empty( $data['width'] ) && ! empty( $data['height'] ) ) {
			$meta[] = sprintf( '%d × %d', $data['width'], $data['height'] );
		}
		if ( ! empty( $data['length_formatted'] ) ) {
			$meta[] = $data['length_formatted'];
		}
		if ( $size ) {
			$meta[] = $size;
		}
		/* translators: %s: month and year. */
		$meta[] = sprintf( __( 'bijgewerkt %s', 'soli-gutenberg-theme' ), get_the_modified_date( 'F Y', $post ) );

		$thumb = '';
		if ( 'image' === $kind ) {
			$thumb = (string) wp_get_attachment_image_url( $id, 'thumbnail' );
		} elseif ( 'pdf' === $ext && ! empty( $data['sizes']['thumbnail'] ) ) {
			// WordPress renders a first-page preview when Imagick can read PDFs.
			$thumb = (string) wp_get_attachment_image_url( $id, 'thumbnail' );
		}

		return array(
			'id'    => $id,
			'url'   => $url,
			'title' => get_the_title( $post ),
			'ext'   => $ext,
			'kind'  => $kind,
			'label' => self::label( $kind ),
			'meta'  => $meta,
			'size'  => $size,
			'thumb' => $thumb,
		);
	}

	/**
	 * A link to a file outside the media library (an old soli.nl upload, say)
	 * still gets a card: type from the extension, no size.
	 *
	 * @return array{id:int,url:string,title:string,ext:string,kind:string,label:string,meta:string[],size:string,thumb:string}|null
	 */
	public static function from_url( string $url, string $title = '' ): ?array {
		if ( '' === $url ) {
			return null;
		}
		$id = attachment_url_to_postid( $url );
		if ( $id ) {
			return self::get( $id );
		}

		$path = (string) wp_parse_url( $url, PHP_URL_PATH );
		$ext  = strtolower( pathinfo( $path, PATHINFO_EXTENSION ) );
		$type = wp_check_filetype( $path );
		$kind = self::kind( (string) $type['type'], $ext );

		return array(
			'id'    => 0,
			'url'   => $url,
			'title' => '' !== $title ? $title : ucfirst( str_replace( array( '-', '_' ), ' ', pathinfo( $path, PATHINFO_FILENAME ) ) ),
			'ext'   => $ext,
			'kind'  => $kind,
			'label' => self::label( $kind ),
			'meta'  => array( strtoupper( $ext ) ),
			'size'  => '',
			'thumb' => '',
		);
	}

	private static function kind( string $mime, string $ext ): string {
		$type = strtok( $mime, '/' );
		if ( in_array( $type, array( 'image', 'audio', 'video' ), true ) ) {
			return $type;
		}
		$groups = array(
			'spreadsheet'  => array( 'xls', 'xlsx', 'ods', 'csv', 'numbers' ),
			'presentation' => array( 'ppt', 'pptx', 'odp', 'key' ),
			'archive'      => array( 'zip', 'rar', '7z', 'gz', 'tar' ),
		);
		foreach ( $groups as $kind => $exts ) {
			if ( in_array( $ext, $exts, true ) ) {
				return $kind;
			}
		}
		return 'document';
	}

	private static function label( string $kind ): string {
		$labels = array(
			'image'        => __( 'Afbeelding', 'soli-gutenberg-theme' ),
			'audio'        => __( 'Audio', 'soli-gutenberg-theme' ),
			'video'        => __( 'Video', 'soli-gutenberg-theme' ),
			'spreadsheet'  => __( 'Rekenblad', 'soli-gutenberg-theme' ),
			'presentation' => __( 'Presentatie', 'soli-gutenberg-theme' ),
			'archive'      => __( 'Archief', 'soli-gutenberg-theme' ),
		);
		return $labels[ $kind ] ?? __( 'Document', 'soli-gutenberg-theme' );
	}

	public static function format_size( int $bytes ): string {
		return size_format( $bytes, $bytes >= MB_IN_BYTES ? 1 : 0 );
	}

	/**
	 * Uploads get their page count once; files uploaded before this theme get it on first render.
	 */
	public static function store_page_count( $metadata, $id ) {
		$file = (string) get_attached_file( (int) $id );
		if ( 'pdf' === strtolower( pathinfo( $file, PATHINFO_EXTENSION ) ) ) {
			delete_post_meta( (int) $id, self::PAGE_COUNT_META );
			self::page_count( (int) $id, $file );
		}
		return $metadata;
	}

	/**
	 * Stores 0 when the count cannot be read (compressed object streams without
	 * Imagick), so the file is not scanned on every render.
	 */
	private static function page_count( int $id, string $file ): int {
		$stored = get_post_meta( $id, self::PAGE_COUNT_META, true );
		if ( '' !== $stored ) {
			return (int) $stored;
		}

		$count = 0;
		if ( $file && is_readable( $file ) && filesize( $file ) <= self::PAGE_SCAN_LIMIT ) {
			$pdf = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.
			if ( preg_match_all( '#/Type\s*/Pages\b[^>]*?/Count\s+(\d+)|/Count\s+(\d+)[^>]*?/Type\s*/Pages\b#s', $pdf, $m ) ) {
				$count = max( array_map( 'intval', array_merge( $m[1], $m[2] ) ) );
			}
			if ( ! $count && class_exists( 'Imagick' ) ) {
				try {
					$im = new \Imagick();
					$im->pingImage( $file );
					$count = $im->getNumberImages();
				} catch ( \Exception $e ) {
					$count = 0;
				}
			}
		}

		update_post_meta( $id, self::PAGE_COUNT_META, $count );
		return $count;
	}

	/**
	 * Inline file chips (format soli/file-chip) store the facts known when they
	 * were made; this brings link, type and size up to date with the media library.
	 */
	public static function refresh_chips( string $html ): string {
		if ( ! str_contains( $html, 'soli-file-chip' ) ) {
			return $html;
		}

		$tags = new \WP_HTML_Tag_Processor( $html );
		while ( $tags->next_tag( array( 'tag_name' => 'A', 'class_name' => 'soli-file-chip' ) ) ) {
			$id   = (int) $tags->get_attribute( 'data-id' );
			$info = $id ? self::get( $id ) : self::from_url( (string) $tags->get_attribute( 'href' ) );
			if ( ! $info ) {
				continue;
			}
			$tags->set_attribute( 'href', $info['url'] );
			$tags->set_attribute( 'data-type', strtoupper( $info['ext'] ) );
			if ( '' !== $info['size'] ) {
				$tags->set_attribute( 'data-size', $info['size'] );
			}
		}
		return $tags->get_updated_html();
	}
}
