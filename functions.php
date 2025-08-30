<?php
if (! defined('WP_DEBUG')) {
	die( 'Direct access forbidden.' );
}

// DEPENDENCIES - External libraries and core system initialization
// Load Composer dependencies (Timber, etc.)
require_once __DIR__ . '/vendor/autoload.php';

// Initialize Timber templating system
Timber\Timber::init();

// THEME ASSETS - Parent theme styles and Tailwind CSS
// Enqueue parent theme styles
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
});

// Load Tailwind CSS integration
require_once get_stylesheet_directory() . '/includes/tailwind.php';

// Load Lucide Icons with performance optimizations
require_once get_stylesheet_directory() . '/includes/lucide-loader.php';

// ACF LOCAL JSON CONFIGURATION - Field sync and organization
// Set custom save paths for different ACF components
add_filter( 'acf/settings/save_json', function( $path ) {
	return get_stylesheet_directory() . '/includes/acf/fields';
});

// Set custom load paths for different ACF components
add_filter( 'acf/settings/load_json', function( $paths ) {
	// Remove original path
	unset( $paths[0] );
	
	// Add custom paths for organized structure
	$paths[] = get_stylesheet_directory() . '/includes/acf/fields';
	$paths[] = get_stylesheet_directory() . '/includes/acf/post-types';
	$paths[] = get_stylesheet_directory() . '/includes/acf/taxonomies';
	$paths[] = get_stylesheet_directory() . '/includes/acf/blocks';
	$paths[] = get_stylesheet_directory() . '/includes/acf/options';
	
	return $paths;
});

// Custom save paths for specific ACF Pro components
// Post Types
add_filter( 'acf/settings/save_json/type=acf-post-type', function( $path ) {
	return get_stylesheet_directory() . '/includes/acf/post-types';
});

// Field Groups (keeping in main fields folder for backwards compatibility)
add_filter( 'acf/settings/save_json/type=acf-field-group', function( $path ) {
	return get_stylesheet_directory() . '/includes/acf/fields';
});

// Taxonomies
add_filter( 'acf/settings/save_json/type=acf-taxonomy', function( $path ) {
	return get_stylesheet_directory() . '/includes/acf/taxonomies';
});

// Options Pages
add_filter( 'acf/settings/save_json/type=acf-ui-options-page', function( $path ) {
	return get_stylesheet_directory() . '/includes/acf/options';
});

// LEGACY ACF RENDERING SYSTEM - REMOVED to prevent duplicate rendering
// Previously: includes/acf-render/flexible-content.php and helpers.php

// UTILITY FUNCTIONS - Non-core functionality
// Load Site Asset Downloader for LLM reference - downloads site assets for AI context
require_once get_stylesheet_directory() . '/includes/utils/download.php';

// Load Blocksy Theme Manager - export/import customizer settings to JSON
require_once get_stylesheet_directory() . '/includes/blocksy-theme-manager-loader.php';

// PAGE BUILDER RENDERING SYSTEM - Modern hook-based renderer
// Load Page Builder Rendering System - hooks into blocksy:single:content:top
require_once get_stylesheet_directory() . '/src/render/acfe-filters.php';
require_once get_stylesheet_directory() . '/src/render/page-builder-renderer.php';

// ADMIN ENHANCEMENTS - Backend functionality
// Load Admin Shortcuts - CMD+S save functionality  
require_once get_stylesheet_directory() . '/includes/admin/shortcuts.php';

// Load Dynamic Layout Registration - scans page-builder/ directories and registers layouts from JSON
require_once get_stylesheet_directory() . '/includes/admin/dynamic-layouts.php';

// Register ACF Options Page for Child Settings
if( function_exists('acf_add_options_page') ) {
    acf_add_options_page(array(
        'page_title'    => 'Child Settings',
        'menu_title'    => 'Child Settings',
        'menu_slug'     => 'child-settings',
        'capability'    => 'edit_posts',
        'redirect'      => false,
        'icon_url'      => 'dashicons-admin-tools',
        'position'      => 80
    ));
}

// HELPER FUNCTIONS - Utility functions for templates
// Load Media Helper Functions - handles flexible media fields (Media Select/Relative Path/External URL)
require_once get_stylesheet_directory() . '/includes/helpers/media-helper.php';

// Editor Controls - Disable Gutenberg and content editor by default for pages
// Disable Gutenberg editor for pages by default
add_filter( 'use_block_editor_for_post_type', function( $can_edit, $post_type ) {
	if ( $post_type === 'page' ) {
		// Check if we have a page ID to get ACF field value
		$post_id = isset( $_GET['post'] ) ? intval( $_GET['post'] ) : 0;
		if ( ! $post_id && isset( $_POST['post_ID'] ) ) {
			$post_id = intval( $_POST['post_ID'] );
		}
		
		// If we have a post ID, check the ACF field
		if ( $post_id ) {
			$enable_gutenberg = get_field( 'enable_gutenberg', $post_id );
			return $enable_gutenberg ? true : false;
		}
		
		// Default: disable Gutenberg for pages
		return false;
	}
	return $can_edit;
}, 10, 2 );

// Hide content editor for pages by default
add_action( 'admin_init', function() {
	global $pagenow;
	
	// Only on post edit screens
	if ( ! in_array( $pagenow, [ 'post.php', 'post-new.php' ] ) ) {
		return;
	}
	
	// Check if this is a page
	$post_type = isset( $_GET['post_type'] ) ? $_GET['post_type'] : 'post';
	$post_id = isset( $_GET['post'] ) ? intval( $_GET['post'] ) : 0;
	
	// Get post type from existing post
	if ( $post_id ) {
		$post = get_post( $post_id );
		$post_type = $post ? $post->post_type : 'post';
	}
	
	if ( $post_type === 'page' ) {
		// Check ACF field value if post exists
		$enable_content_editor = false;
		if ( $post_id ) {
			$enable_content_editor = get_field( 'enable_content_editor', $post_id );
		}
		
		// Hide content editor if disabled
		if ( ! $enable_content_editor ) {
			remove_post_type_support( 'page', 'editor' );
		}
	}
});

// Hide WordPress meta boxes by default for pages
add_action( 'admin_init', function() {
	global $pagenow;
	
	// Only on post edit screens
	if ( ! in_array( $pagenow, [ 'post.php', 'post-new.php' ] ) ) {
		return;
	}
	
	// Check if this is a page
	$post_type = isset( $_GET['post_type'] ) ? $_GET['post_type'] : 'post';
	$post_id = isset( $_GET['post'] ) ? intval( $_GET['post'] ) : 0;
	
	// Get post type from existing post
	if ( $post_id ) {
		$post = get_post( $post_id );
		$post_type = $post ? $post->post_type : 'post';
	}
	
	if ( $post_type === 'page' ) {
		// Check ACF field values for meta boxes
		$enable_excerpt = $post_id ? get_field( 'enable_excerpt', $post_id ) : false;
		$enable_discussions = $post_id ? get_field( 'enable_discussions', $post_id ) : false;
		$enable_comments = $post_id ? get_field( 'enable_comments', $post_id ) : false;
		$enable_slug = $post_id ? get_field( 'enable_slug', $post_id ) : false;
		$enable_revisions = $post_id ? get_field( 'enable_revisions', $post_id ) : false;
		$enable_page_attributes = $post_id ? get_field( 'enable_page_attributes', $post_id ) : false;
		$enable_author = $post_id ? get_field( 'enable_author', $post_id ) : false;
		$enable_featured_image = $post_id ? get_field( 'enable_featured_image', $post_id ) : false;
		
		// Hide meta boxes if disabled (default is disabled)
		if ( ! $enable_excerpt ) {
			remove_meta_box( 'postexcerpt', 'page', 'normal' );
		}
		if ( ! $enable_discussions ) {
			remove_meta_box( 'commentstatusdiv', 'page', 'normal' );
		}
		if ( ! $enable_comments ) {
			remove_meta_box( 'commentsdiv', 'page', 'normal' );
		}
		if ( ! $enable_slug ) {
			remove_meta_box( 'slugdiv', 'page', 'normal' );
		}
		if ( ! $enable_revisions ) {
			remove_meta_box( 'revisionsdiv', 'page', 'normal' );
		}
		if ( ! $enable_page_attributes ) {
			remove_meta_box( 'pageparentdiv', 'page', 'side' );
		}
		if ( ! $enable_author ) {
			remove_post_type_support( 'page', 'author' );
		}
		if ( ! $enable_featured_image ) {
			remove_post_type_support( 'page', 'thumbnail' );
		}
	}
}, 99 );

// Add JavaScript to handle real-time editor visibility changes in admin
add_action( 'admin_footer', function() {
	global $post;
	
	// Only add script on page edit screens
	if ( ! isset( $post ) || $post->post_type !== 'page' ) {
		return;
	}
	?>
	<script>
	jQuery(document).ready(function($) {
		// Handle Gutenberg toggle
		$('#acf-field_enable_gutenberg').change(function() {
			var isEnabled = $(this).is(':checked');
			if (isEnabled) {
				// Show notice that page needs to be saved/refreshed for Gutenberg to appear
				if (!$('#gutenberg-notice').length) {
					$('#acf-group_editor_controls').after('<div id="gutenberg-notice" class="notice notice-info"><p><strong>Note:</strong> Save the page and refresh to enable the Gutenberg editor.</p></div>');
				}
			} else {
				$('#gutenberg-notice').remove();
			}
		});
		
		// Handle content editor toggle
		$('#acf-field_enable_content_editor').change(function() {
			var isEnabled = $(this).is(':checked');
			if (isEnabled) {
				// Show notice that page needs to be saved/refreshed for content editor to appear
				if (!$('#content-editor-notice').length) {
					$('#acf-group_editor_controls').after('<div id="content-editor-notice" class="notice notice-info"><p><strong>Note:</strong> Save the page and refresh to enable the content editor.</p></div>');
				}
			} else {
				$('#content-editor-notice').remove();
			}
		});
		
		// Show refresh notice for meta boxes
		function showRefreshNotice(fieldId, boxName) {
			var noticeId = fieldId.replace('_', '-') + '-notice';
			if (!$('#' + noticeId).length) {
				$('#acf-group_editor_controls').after('<div id="' + noticeId + '" class="notice notice-info"><p><strong>Note:</strong> Save the page and refresh to show the ' + boxName + '.</p></div>');
			}
		}
		
		// Handle meta box toggles
		$('#acf-field_enable_excerpt').change(function() {
			if ($(this).is(':checked')) {
				showRefreshNotice('field_enable_excerpt', 'excerpt meta box');
			} else {
				$('#field-enable-excerpt-notice').remove();
			}
		});
		
		$('#acf-field_enable_discussions').change(function() {
			if ($(this).is(':checked')) {
				showRefreshNotice('field_enable_discussions', 'discussion settings');
			} else {
				$('#field-enable-discussions-notice').remove();
			}
		});
		
		$('#acf-field_enable_comments').change(function() {
			if ($(this).is(':checked')) {
				showRefreshNotice('field_enable_comments', 'comments meta box');
			} else {
				$('#field-enable-comments-notice').remove();
			}
		});
		
		$('#acf-field_enable_slug').change(function() {
			if ($(this).is(':checked')) {
				showRefreshNotice('field_enable_slug', 'slug meta box');
			} else {
				$('#field-enable-slug-notice').remove();
			}
		});
		
		$('#acf-field_enable_revisions').change(function() {
			if ($(this).is(':checked')) {
				showRefreshNotice('field_enable_revisions', 'revisions meta box');
			} else {
				$('#field-enable-revisions-notice').remove();
			}
		});
		
		$('#acf-field_enable_page_attributes').change(function() {
			if ($(this).is(':checked')) {
				showRefreshNotice('field_enable_page_attributes', 'page attributes meta box');
			} else {
				$('#field-enable-page-attributes-notice').remove();
			}
		});
		
		$('#acf-field_enable_author').change(function() {
			if ($(this).is(':checked')) {
				showRefreshNotice('field_enable_author', 'author meta box');
			} else {
				$('#field-enable-author-notice').remove();
			}
		});
		
		$('#acf-field_enable_featured_image').change(function() {
			if ($(this).is(':checked')) {
				showRefreshNotice('field_enable_featured_image', 'featured image meta box');
			} else {
				$('#field-enable-featured-image-notice').remove();
			}
		});
	});
	</script>
	<?php
});
