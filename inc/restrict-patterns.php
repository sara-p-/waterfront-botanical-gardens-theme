<?php
/**
 * Hide core, remote, and plugin patterns for ALL users.
 * Theme patterns and user-created patterns still work.
 */

// Change this to your theme's pattern prefix.
const MYTHEME_PATTERN_PREFIX = 'waterfront-botanical-gardens-theme/';

// 1. Stop core's bundled patterns from loading.
add_action( 'after_setup_theme', function () {
	remove_theme_support( 'core-block-patterns' );
} );

// 2. Stop remote patterns from the WordPress.org Pattern Directory.
add_filter( 'should_load_remote_block_patterns', '__return_false' );

// 3. Unregister every pattern that isn't from your theme.
add_action( 'init', function () {
	$registry = WP_Block_Patterns_Registry::get_instance();
	foreach ( $registry->get_all_registered() as $pattern ) {
		if ( strpos( $pattern['name'], MYTHEME_PATTERN_PREFIX ) !== 0 ) {
			unregister_block_pattern( $pattern['name'] );
		}
	}
}, 999 );


// 4. Remove the Openverse tab from the inserter's Media panel.
add_filter( 'block_editor_settings_all', function ( $settings ) {
	$settings['enableOpenverseMediaCategory'] = false;
	return $settings;
} );