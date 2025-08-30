<?php
/**
 * Blocksy Theme Manager Loader
 * 
 * Load all theme manager functionality
 * 
 * @package Blocksy_Child
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Load the main theme manager class
require_once __DIR__ . '/class-blocksy-theme-manager.php';

// Load WP-CLI commands if WP-CLI is available
if (defined('WP_CLI') && WP_CLI) {
    require_once __DIR__ . '/class-blocksy-cli-commands.php';
}

// Load admin interface if in admin
if (is_admin()) {
    require_once __DIR__ . '/class-blocksy-admin-interface.php';
    new Blocksy_Admin_Interface();
}

/**
 * Helper functions for easy access
 */

/**
 * Get the theme manager instance
 * 
 * @return Blocksy_Theme_Manager
 */
function blocksy_theme_manager() {
    static $instance = null;
    if ($instance === null) {
        $instance = new Blocksy_Theme_Manager();
    }
    return $instance;
}

/**
 * Quick export function
 * 
 * @return bool|WP_Error
 */
function blocksy_export_settings() {
    return blocksy_theme_manager()->export_to_json();
}

/**
 * Quick import function
 * 
 * @param bool $backup_current Whether to backup current settings
 * @return bool|WP_Error
 */
function blocksy_import_settings($backup_current = true) {
    return blocksy_theme_manager()->import_from_json($backup_current);
}

/**
 * Check if JSON file exists
 * 
 * @return bool
 */
function blocksy_has_theme_json() {
    return blocksy_theme_manager()->json_file_exists();
}

/**
 * Get path to JSON file
 * 
 * @return string
 */
function blocksy_get_theme_json_path() {
    return blocksy_theme_manager()->get_json_path();
}