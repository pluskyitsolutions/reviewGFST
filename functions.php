<?php
/**
 * Functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package genforward-surveys
 * @since 1.0.0
 */

/**
 * Enqueue the CSS files.
 *
 * @since 1.0.0
 *
 * @return void
 */
function genforward_surveys_styles() {
	wp_enqueue_style(
		'genforward-surveys-style',
		get_stylesheet_uri(),
		[],
		wp_get_theme()->get( 'Version' )
	);
}

add_action( 'wp_enqueue_scripts', function() {
    add_editor_style('style.css');
});

add_action('init', function () {
    $blocks_dir = get_template_directory() . '/blocks/';
    $block_folders = array_filter(glob($blocks_dir . '*'), 'is_dir');

    foreach ($block_folders as $block_folder) {
        register_block_type($block_folder);
    }
});
