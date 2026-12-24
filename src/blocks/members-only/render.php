<?php
/**
 * Render callback for soli/members-only.
 *
 * Decides on the server, so content meant for the other group never reaches the
 * HTML. `{login_url}` in the inner HTML becomes the login link back to this page;
 * the OIDC plugin turns wp_login_url() into the admin.soli.nl login.
 *
 * @package Soli_Gutenberg_Theme
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Rendered inner blocks.
 * @var WP_Block $block      Block instance.
 */

$soli_show_to_guests = 'guests' === ( $attributes['mode'] ?? 'members' );

if ( is_user_logged_in() === $soli_show_to_guests ) {
	return;
}

$soli_post_id   = (int) ( $block->context['postId'] ?? get_the_ID() );
$soli_permalink = $soli_post_id > 0 ? get_permalink( $soli_post_id ) : false;
$soli_login_url = esc_url( wp_login_url( $soli_permalink ? $soli_permalink : home_url( '/' ) ) );

// The link dialog may prefix the placeholder with a scheme or percent-encode the braces.
$soli_content = preg_replace(
	'#(?:https?://)?(?:\{|%7B)login_url(?:\}|%7D)#i',
	$soli_login_url,
	$content
);

printf(
	'<div %1$s>%2$s</div>',
	get_block_wrapper_attributes(), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core-escaped attributes.
	$soli_content // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks.
);
