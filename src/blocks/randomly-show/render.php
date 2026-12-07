<?php
/**
 * Render callback for soli/randomly-show.
 *
 * Outputs the inner blocks for roughly 1 in `odds` posts and nothing otherwise,
 * so hidden images are never sent to the browser. The choice is a hash of the
 * post ID: the same post gets the same outcome on every page and every visit.
 *
 * @package Soli_Gutenberg_Theme
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Rendered inner blocks.
 * @var WP_Block $block      Block instance.
 */

$soli_odds    = max( 1, absint( $attributes['odds'] ?? 6 ) );
$soli_post_id = (int) ( $block->context['postId'] ?? get_the_ID() );

// Outside any post there is nothing to key on, so fall back to a real coin toss.
$soli_roll = $soli_post_id > 0
	? hexdec( substr( md5( 'soli-randomly-show:' . $soli_post_id ), 0, 8 ) ) % $soli_odds
	: wp_rand( 0, $soli_odds - 1 );

if ( 0 === $soli_roll ) {
	echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks.
}
