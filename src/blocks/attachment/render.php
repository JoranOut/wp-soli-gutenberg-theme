<?php
/**
 * Render callback for soli/attachment: a file card with type, facts and a download button.
 *
 * @package Soli_Gutenberg_Theme
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block default content.
 * @var WP_Block $block      Block instance.
 */

$soli_id   = (int) ( $attributes['id'] ?? 0 );
$soli_file = $soli_id
	? \Soli\GutenbergTheme\Attachment_Info::get( $soli_id )
	: \Soli\GutenbergTheme\Attachment_Info::from_url( (string) ( $attributes['url'] ?? '' ), (string) ( $attributes['title'] ?? '' ) );
if ( ! $soli_file ) {
	return;
}

$soli_title  = trim( (string) ( $attributes['title'] ?? '' ) );
$soli_title  = '' !== $soli_title ? $soli_title : $soli_file['title'];
$soli_label  = trim( (string) ( $attributes['label'] ?? '' ) );
$soli_label  = '' !== $soli_label ? $soli_label : $soli_file['label'];
$soli_button = trim( (string) ( $attributes['buttonText'] ?? '' ) );
$soli_button = '' !== $soli_button ? $soli_button : __( 'Downloaden', 'soli-gutenberg-theme' );

$soli_wrapper = get_block_wrapper_attributes( array( 'class' => 'soli-attachment is-' . $soli_file['kind'] ) );
?>
<div <?php echo $soli_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( $soli_file['thumb'] ) : ?>
		<img class="soli-attachment__thumb" src="<?php echo esc_url( $soli_file['thumb'] ); ?>" alt="" loading="lazy" width="56" height="56">
	<?php else : ?>
		<span class="soli-attachment__icon" aria-hidden="true"><b><?php echo esc_html( strtoupper( $soli_file['ext'] ) ); ?></b></span>
	<?php endif; ?>
	<div class="soli-attachment__body">
		<span class="soli-attachment__label"><?php echo esc_html( $soli_label ); ?></span>
		<span class="soli-attachment__title"><?php echo esc_html( $soli_title ); ?></span>
		<span class="soli-attachment__meta"><?php echo esc_html( implode( ' · ', $soli_file['meta'] ) ); ?></span>
	</div>
	<a class="soli-attachment__button wp-element-button" href="<?php echo esc_url( $soli_file['url'] ); ?>" download>
		<?php echo esc_html( $soli_button ); ?>
		<span aria-hidden="true">↓</span>
		<span class="screen-reader-text"><?php echo esc_html( $soli_title ); ?></span>
	</a>
</div>
