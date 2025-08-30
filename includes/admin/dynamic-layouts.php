<?php
/**
 * Dynamic Layout Registration System
 * 
 * Automatically registers ACF flexible content layouts from JSON files
 * in the page-builder directory structure
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Scan page-builder directory and register layouts dynamically
 */
function register_dynamic_page_builder_layouts() {
    $page_builder_path = get_stylesheet_directory() . '/src/page-builder/';
    
    if ( ! is_dir( $page_builder_path ) ) {
        return [];
    }
    
    $layouts = [];
    
    // Scan categories (e.g., hero, features, team)
    $categories = glob( $page_builder_path . '*', GLOB_ONLYDIR );
    
    foreach ( $categories as $category_path ) {
        $category_name = basename( $category_path );
        
        // Scan components within category (e.g., hero-1, team-1)
        $components = glob( $category_path . '/*', GLOB_ONLYDIR );
        
        foreach ( $components as $component_path ) {
            $component_name = basename( $component_path );
            $layout_json_path = $component_path . '/layout.json';
            
            // Check if layout.json exists
            if ( file_exists( $layout_json_path ) ) {
                $layout_data = json_decode( file_get_contents( $layout_json_path ), true );
                
                if ( $layout_data && is_array( $layout_data ) ) {
                    // Add render paths
                    $layout_data['acfe_flexible_render_template'] = "src/page-builder/{$category_name}/{$component_name}/template.php";
                    $layout_data['acfe_flexible_render_style'] = "src/page-builder/{$category_name}/{$component_name}/styles.css";
                    $layout_data['acfe_flexible_render_script'] = "src/page-builder/{$category_name}/{$component_name}/script.js";
                    
                    // Ensure category is set
                    if ( ! isset( $layout_data['category'] ) ) {
                        $layout_data['acfe_flexible_category'] = ucwords( str_replace( '-', ' ', $category_name ) ) . ' Sections';
                    } else {
                        $layout_data['acfe_flexible_category'] = $layout_data['category'];
                        unset( $layout_data['category'] );
                    }
                    
                    // Add missing ACFE Pro fields to prevent warnings
                    if ( ! isset( $layout_data['acfe_flexible_thumbnail'] ) ) {
                        $layout_data['acfe_flexible_thumbnail'] = false;
                    }
                    
                    if ( ! isset( $layout_data['acfe_layout_locations'] ) ) {
                        $layout_data['acfe_layout_locations'] = [];
                    }
                    
                    // Add missing ACF internal properties
                    $layout_data['_name'] = $layout_data['name'];
                    
                    // Recursively add _name to sub_fields and fix ACFE properties
                    if ( isset( $layout_data['sub_fields'] ) && is_array( $layout_data['sub_fields'] ) ) {
                        $layout_data['sub_fields'] = add_field_names_recursively( $layout_data['sub_fields'] );
                        $layout_data['sub_fields'] = add_acfe_properties_recursively( $layout_data['sub_fields'] );
                    }
                    
                    $layouts[$layout_data['key']] = $layout_data;
                    
                    // Log successful registration
                    if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
                        error_log( "Registered dynamic layout: {$layout_data['key']} from {$category_name}/{$component_name}" );
                    }
                }
            }
        }
    }
    
    return $layouts;
}

/**
 * Update the page builder field with dynamic layouts
 */
add_filter( 'acf/load_field/key=field_page_builder_flexible', function( $field ) {
    
    // Get existing static layouts (if any)
    $existing_layouts = isset( $field['layouts'] ) ? $field['layouts'] : [];
    
    // Get dynamic layouts
    $dynamic_layouts = register_dynamic_page_builder_layouts();
    
    // Merge layouts (dynamic layouts will override static ones with same key)
    $field['layouts'] = array_merge( $existing_layouts, $dynamic_layouts );
    
    return $field;
});

/**
 * Helper function to get all available page builder layouts
 */
function get_page_builder_layouts() {
    return register_dynamic_page_builder_layouts();
}

/**
 * Helper function to get layouts by category
 */
function get_page_builder_layouts_by_category( $category ) {
    $all_layouts = register_dynamic_page_builder_layouts();
    $filtered_layouts = [];
    
    foreach ( $all_layouts as $key => $layout ) {
        if ( isset( $layout['acfe_flexible_category'] ) && 
             strtolower( $layout['acfe_flexible_category'] ) === strtolower( $category ) ) {
            $filtered_layouts[$key] = $layout;
        }
    }
    
    return $filtered_layouts;
}

/**
 * Recursively add _name properties to field arrays for ACF compatibility
 */
function add_field_names_recursively( $fields ) {
    if ( ! is_array( $fields ) ) {
        return $fields;
    }
    
    foreach ( $fields as &$field ) {
        if ( is_array( $field ) && isset( $field['name'] ) ) {
            $field['_name'] = $field['name'];
            
            // Handle sub_fields for group and repeater fields
            if ( isset( $field['sub_fields'] ) && is_array( $field['sub_fields'] ) ) {
                $field['sub_fields'] = add_field_names_recursively( $field['sub_fields'] );
            }
        }
    }
    
    return $fields;
}

/**
 * Recursively add missing ACFE properties to fields
 */
function add_acfe_properties_recursively( $fields ) {
    if ( ! is_array( $fields ) ) {
        return $fields;
    }
    
    foreach ( $fields as &$field ) {
        if ( is_array( $field ) ) {
            // Add acfe_thumbnail to image fields
            if ( isset( $field['type'] ) && $field['type'] === 'image' ) {
                if ( ! isset( $field['acfe_thumbnail'] ) ) {
                    $field['acfe_thumbnail'] = 0;
                }
                if ( ! isset( $field['upload_folder'] ) ) {
                    $field['upload_folder'] = '';
                }
            }
            
            // Add properties to repeater fields
            if ( isset( $field['type'] ) && $field['type'] === 'repeater' ) {
                if ( ! isset( $field['acfe_repeater_stylised_button'] ) ) {
                    $field['acfe_repeater_stylised_button'] = 0;
                }
            }
            
            // Add properties to group fields
            if ( isset( $field['type'] ) && $field['type'] === 'group' ) {
                if ( ! isset( $field['acfe_group_modal_close'] ) ) {
                    $field['acfe_group_modal_close'] = 0;
                }
                if ( ! isset( $field['acfe_group_modal_button'] ) ) {
                    $field['acfe_group_modal_button'] = '';
                }
                if ( ! isset( $field['acfe_group_modal_size'] ) ) {
                    $field['acfe_group_modal_size'] = 'large';
                }
            }
            
            // Add properties to textarea fields
            if ( isset( $field['type'] ) && $field['type'] === 'textarea' ) {
                if ( ! isset( $field['acfe_textarea_code'] ) ) {
                    $field['acfe_textarea_code'] = 0;
                }
            }
            
            // Add properties to select fields
            if ( isset( $field['type'] ) && $field['type'] === 'select' ) {
                if ( ! isset( $field['multiple'] ) ) {
                    $field['multiple'] = 0;
                }
                if ( ! isset( $field['ui'] ) ) {
                    $field['ui'] = 0;
                }
                if ( ! isset( $field['ajax'] ) ) {
                    $field['ajax'] = 0;
                }
                if ( ! isset( $field['return_format'] ) ) {
                    $field['return_format'] = 'value';
                }
                if ( ! isset( $field['placeholder'] ) ) {
                    $field['placeholder'] = '';
                }
                if ( ! isset( $field['allow_null'] ) ) {
                    $field['allow_null'] = 0;
                }
            }
            
            // Handle sub_fields recursively
            if ( isset( $field['sub_fields'] ) && is_array( $field['sub_fields'] ) ) {
                $field['sub_fields'] = add_acfe_properties_recursively( $field['sub_fields'] );
            }
        }
    }
    
    return $fields;
}

/**
 * Enqueue layout-specific styles based on Tailwind setting
 */
function enqueue_page_builder_styles() {
    // Check if Tailwind is active from options
    $is_tailwind_active = function_exists( 'get_field' ) ? get_field( 'tailwind_active', 'option' ) : false;
    
    // Only on pages with page builder content
    if ( ! is_singular( 'page' ) || ! function_exists( 'have_rows' ) ) {
        return;
    }
    
    $post_id = get_the_ID();
    if ( ! have_rows( 'page_builder', $post_id ) ) {
        return;
    }
    
    if ( $is_tailwind_active ) {
        // When Tailwind is active, only enqueue the compiled Tailwind CSS once
        $tailwind_file = get_stylesheet_directory() . '/production/tailwind.min.css';
        if ( file_exists( $tailwind_file ) ) {
            wp_enqueue_style( 
                'page-builder-tailwind', 
                get_stylesheet_directory_uri() . '/production/tailwind.min.css',
                [],
                filemtime( $tailwind_file )
            );
        }
    } else {
        // When Tailwind is not active, enqueue individual component styles
        while ( have_rows( 'page_builder', $post_id ) ) {
            the_row();
            $layout_name = get_row_layout();
            
            // Build path to component styles
            $category = explode( '-', $layout_name )[0];
            $css_file = get_stylesheet_directory() . "/src/page-builder/{$category}/{$layout_name}/styles.css";
            
            if ( file_exists( $css_file ) ) {
                wp_enqueue_style( 
                    'page-builder-' . sanitize_title( $layout_name ), 
                    get_stylesheet_directory_uri() . "/src/page-builder/{$category}/{$layout_name}/styles.css",
                    [],
                    filemtime( $css_file )
                );
            }
        }
    }
}

// Hook into wp_enqueue_scripts to handle page builder styles
add_action( 'wp_enqueue_scripts', 'enqueue_page_builder_styles', 10 );

/**
 * Add admin notice showing registered layouts (for debugging)
 */
if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
    add_action( 'admin_notices', function() {
        if ( isset( $_GET['page'] ) && $_GET['page'] === 'acf-field-groups' ) {
            $layouts = register_dynamic_page_builder_layouts();
            $count = count( $layouts );
            
            echo '<div class="notice notice-info is-dismissible">';
            echo '<p><strong>Dynamic Layouts:</strong> Registered ' . $count . ' layouts from JSON files.</p>';
            if ( $count > 0 ) {
                echo '<p><em>Layouts: ' . implode( ', ', array_keys( $layouts ) ) . '</em></p>';
            }
            echo '</div>';
        }
    });
}