<?php
/**
 * Media Helper Functions
 * 
 * Helper functions for handling flexible media fields
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Get media URL from flexible media field
 * 
 * @param array $media_field The flexible media field array
 * @return string|false The media URL or false if not found
 */
function get_flexible_media_url( $media_field ) {
    if ( ! is_array( $media_field ) || empty( $media_field['type'] ) ) {
        return false;
    }
    
    switch ( $media_field['type'] ) {
        case 'Media Select':
            if ( isset( $media_field['select'] ) && is_array( $media_field['select'] ) && ! empty( $media_field['select']['url'] ) ) {
                return $media_field['select']['url'];
            }
            break;
            
        case 'Relative Path':
            if ( isset( $media_field['path'] ) && ! empty( $media_field['path'] ) ) {
                $path = $media_field['path'];
                
                // If path starts with /wp-content, use it as absolute path from domain root
                if ( strpos( $path, '/wp-content' ) === 0 ) {
                    return home_url( $path );
                }
                
                // Otherwise treat as relative to theme directory
                return get_stylesheet_directory_uri() . '/' . ltrim( $path, '/' );
            }
            break;
            
        case 'External Url':
            if ( isset( $media_field['external_media'] ) && ! empty( $media_field['external_media'] ) ) {
                return $media_field['external_media'];
            }
            break;
    }
    
    return false;
}

/**
 * Get media alt text from flexible media field
 * 
 * @param array $media_field The flexible media field array
 * @param string $fallback Fallback alt text if not found
 * @return string The alt text
 */
function get_flexible_media_alt( $media_field, $fallback = '' ) {
    if ( ! is_array( $media_field ) || empty( $media_field['type'] ) ) {
        return $fallback;
    }
    
    if ( $media_field['type'] === 'Media Select' && 
         isset( $media_field['select'] ) && 
         is_array( $media_field['select'] ) && 
         ! empty( $media_field['select']['alt'] ) ) {
        return $media_field['select']['alt'];
    }
    
    return $fallback;
}

/**
 * Get media attributes from flexible media field
 * 
 * @param array $media_field The flexible media field array
 * @return array Array with 'url' and 'alt' keys
 */
function get_flexible_media_attributes( $media_field ) {
    return [
        'url' => get_flexible_media_url( $media_field ),
        'alt' => get_flexible_media_alt( $media_field )
    ];
}

/**
 * Check if flexible media field has valid media
 * 
 * @param array $media_field The flexible media field array
 * @return bool True if has valid media
 */
function has_flexible_media( $media_field ) {
    return get_flexible_media_url( $media_field ) !== false;
}