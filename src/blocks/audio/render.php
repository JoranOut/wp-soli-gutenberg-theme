<?php
/**
 * Render callback for soli/audio: one recording with a play button, title, caption, seek bar and time.
 *
 * Without JavaScript the native audio controls stay visible; view.js swaps them for the custom player.
 *
 * @package Soli_Gutenberg_Theme
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block default content.
 * @var WP_Block $block      Block instance.
 */

$soli_id  = (int) ( $attributes['id'] ?? 0 );
$soli_src = $soli_id ? (string) wp_get_attachment_url( $soli_id ) : '';
if ( '' === $soli_src ) {
	$soli_src = trim( (string) ( $attributes['url'] ?? '' ) );
}
if ( '' === $soli_src ) {
	return;
}

$soli_title = trim( (string) ( $attributes['title'] ?? '' ) );
if ( '' === $soli_title && $soli_id ) {
	$soli_title = get_the_title( $soli_id );
}
if ( '' === $soli_title ) {
	// "08%20Skyfall.mp3" becomes "Skyfall": track numbers lead most recording file names.
	$soli_file  = rawurldecode( wp_basename( (string) wp_parse_url( $soli_src, PHP_URL_PATH ) ) );
	$soli_title = trim( preg_replace( '/^\d+[\s._-]+/', '', pathinfo( $soli_file, PATHINFO_FILENAME ) ) );
}
$soli_caption = trim( (string) ( $attributes['caption'] ?? '' ) );
/* translators: %s: recording title. */
$soli_play = sprintf( __( 'Afspelen: %s', 'soli-gutenberg-theme' ), $soli_title );

$soli_wrapper = get_block_wrapper_attributes(
	array(
		'class'            => 'soli-audio',
		'data-soli-audio'  => '',
		'data-label-play'  => $soli_play,
		/* translators: %s: recording title. */
		'data-label-pause' => sprintf( __( 'Pauzeren: %s', 'soli-gutenberg-theme' ), $soli_title ),
		/* translators: 1: elapsed time, 2: total time, both as m:ss. */
		'data-label-time'  => __( '%1$s van %2$s', 'soli-gutenberg-theme' ),
	)
);
?>
<div <?php echo $soli_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by get_block_wrapper_attributes(). ?>>
	<button type="button" class="soli-audio__toggle" aria-label="<?php echo esc_attr( $soli_play ); ?>" hidden>
		<svg class="soli-audio__icon soli-audio__icon--play" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 5.5v13l10.5-6.5z"/></svg>
		<svg class="soli-audio__icon soli-audio__icon--pause" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M7 5h3.5v14H7zm6.5 0H17v14h-3.5z"/></svg>
	</button>
	<div class="soli-audio__body">
		<span class="soli-audio__title"><?php echo esc_html( $soli_title ); ?></span>
		<?php if ( '' !== $soli_caption ) : ?>
			<span class="soli-audio__caption"><?php echo esc_html( $soli_caption ); ?></span>
		<?php endif; ?>
		<div class="soli-audio__bar" hidden>
			<input class="soli-audio__seek" type="range" min="0" max="0" step="1" value="0" disabled aria-label="<?php echo esc_attr( sprintf( /* translators: %s: recording title. */ __( 'Positie in %s', 'soli-gutenberg-theme' ), $soli_title ) ); ?>">
			<span class="soli-audio__time" aria-hidden="true"><span class="soli-audio__elapsed">0:00</span> / <span class="soli-audio__total">-:--</span></span>
		</div>
		<p class="soli-audio__error" role="status" hidden><?php esc_html_e( 'Deze opname kan nu niet worden afgespeeld. Probeer het later nog eens.', 'soli-gutenberg-theme' ); ?></p>
		<audio class="soli-audio__media" src="<?php echo esc_url( $soli_src ); ?>" preload="metadata" controls></audio>
	</div>
</div>
