<?php
/**
 * Blocksy Theme Manager
 * 
 * Utilities to export/import customizer settings to/from JSON
 * 
 * @package Blocksy_Child
 */

class Blocksy_Theme_Manager {
    
    /**
     * Path to the theme JSON file
     */
    private $theme_json_path;
    
    public function __construct() {
        $this->theme_json_path = get_stylesheet_directory() . '/blocksy-theme.json';
    }
    
    /**
     * Export current customizer settings to JSON file
     * 
     * @return bool|WP_Error True on success, WP_Error on failure
     */
    public function export_to_json() {
        // Get all theme mods
        $theme_mods = get_theme_mods();
        
        if (empty($theme_mods)) {
            return new WP_Error('no_theme_mods', 'No theme modifications found to export.');
        }
        
        // Filter out non-Blocksy settings (optional - keeps only Blocksy-related settings)
        $blocksy_mods = $this->filter_blocksy_settings($theme_mods);
        
        // Prepare export data
        $export_data = [
            'version' => '1.0',
            'exported_at' => current_time('mysql'),
            'site_url' => get_site_url(),
            'theme_mods' => $blocksy_mods,
            'css_variables' => $this->extract_css_variables($blocksy_mods)
        ];
        
        // Convert to JSON
        $json_content = wp_json_encode($export_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        
        if ($json_content === false) {
            return new WP_Error('json_encode_failed', 'Failed to encode theme modifications to JSON.');
        }
        
        // Write to file
        $result = file_put_contents($this->theme_json_path, $json_content);
        
        if ($result === false) {
            return new WP_Error('file_write_failed', 'Failed to write JSON file: ' . $this->theme_json_path);
        }
        
        return true;
    }
    
    /**
     * Import settings from JSON file to customizer
     * 
     * @param bool $backup_current Whether to backup current settings before import
     * @return bool|WP_Error True on success, WP_Error on failure
     */
    public function import_from_json($backup_current = true) {
        // Check if file exists
        if (!file_exists($this->theme_json_path)) {
            return new WP_Error('file_not_found', 'blocksy-theme.json file not found: ' . $this->theme_json_path);
        }
        
        // Read JSON file
        $json_content = file_get_contents($this->theme_json_path);
        if ($json_content === false) {
            return new WP_Error('file_read_failed', 'Failed to read JSON file: ' . $this->theme_json_path);
        }
        
        // Decode JSON
        $import_data = json_decode($json_content, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new WP_Error('json_decode_failed', 'Invalid JSON in file: ' . json_last_error_msg());
        }
        
        // Validate structure
        if (!isset($import_data['theme_mods']) || !is_array($import_data['theme_mods'])) {
            return new WP_Error('invalid_structure', 'Invalid JSON structure - theme_mods not found or not array.');
        }
        
        // Backup current settings if requested
        if ($backup_current) {
            $this->backup_current_settings();
        }
        
        // Import each theme mod
        $imported_count = 0;
        foreach ($import_data['theme_mods'] as $mod_name => $mod_value) {
            set_theme_mod($mod_name, $mod_value);
            $imported_count++;
        }
        
        // Clear dynamic CSS cache to regenerate styles
        delete_transient('blocksy_dynamic_styles_descriptor');
        
        // Trigger customizer save actions
        do_action('blocksy:dynamic-css:refresh-caches');
        
        return $imported_count;
    }
    
    /**
     * Filter theme mods to keep only Blocksy-related settings
     * 
     * @param array $theme_mods All theme modifications
     * @return array Filtered Blocksy theme modifications
     */
    private function filter_blocksy_settings($theme_mods) {
        // Common Blocksy setting prefixes/patterns
        $blocksy_patterns = [
            // Typography
            'Typography',
            'rootTypography',
            'h1Typography', 'h2Typography', 'h3Typography', 'h4Typography', 'h5Typography', 'h6Typography',
            
            // Colors
            'Color',
            'color',
            'paletteColor',
            'accent',
            'text',
            'border',
            'background',
            
            // Layout
            'container',
            'content',
            'sidebar',
            'header',
            'footer',
            
            // Builder elements
            '_placements',
            '_item_',
            
            // Other common Blocksy settings
            'logo',
            'menu',
            'search',
            'breadcrumbs',
            'share',
            'comments',
            'posts',
            'archive',
            'single',
            'page',
            'blog',
            'woocommerce',
            'shop',
            'product',
        ];
        
        $filtered_mods = [];
        
        foreach ($theme_mods as $mod_name => $mod_value) {
            // Always include if it contains common Blocksy patterns
            $is_blocksy_setting = false;
            
            foreach ($blocksy_patterns as $pattern) {
                if (strpos($mod_name, $pattern) !== false) {
                    $is_blocksy_setting = true;
                    break;
                }
            }
            
            // Also include settings that start with specific prefixes
            $blocksy_prefixes = ['ct_', 'blocksy_', 'header_', 'footer_'];
            foreach ($blocksy_prefixes as $prefix) {
                if (strpos($mod_name, $prefix) === 0) {
                    $is_blocksy_setting = true;
                    break;
                }
            }
            
            if ($is_blocksy_setting) {
                $filtered_mods[$mod_name] = $mod_value;
            }
        }
        
        // If no specific Blocksy settings found, return all (fallback)
        return empty($filtered_mods) ? $theme_mods : $filtered_mods;
    }
    
    /**
     * Extract CSS variables from theme modifications
     * 
     * @param array $theme_mods Theme modifications
     * @return array CSS variables mapping
     */
    private function extract_css_variables($theme_mods) {
        $css_variables = [];
        
        // Typography variables
        if (isset($theme_mods['rootTypography'])) {
            $typography = $theme_mods['rootTypography'];
            if (isset($typography['size'])) {
                $css_variables['--theme-font-size'] = $typography['size'];
            }
            if (isset($typography['line-height'])) {
                $css_variables['--theme-line-height'] = $typography['line-height'];
            }
            if (isset($typography['letter-spacing'])) {
                $css_variables['--theme-letter-spacing'] = $typography['letter-spacing'];
            }
        }
        
        // Color variables
        $color_settings = [
            'paletteColor1' => '--theme-palette-color-1',
            'paletteColor2' => '--theme-palette-color-2',
            'paletteColor3' => '--theme-palette-color-3',
            'paletteColor4' => '--theme-palette-color-4',
            'paletteColor5' => '--theme-palette-color-5',
            'paletteColor6' => '--theme-palette-color-6',
            'paletteColor7' => '--theme-palette-color-7',
            'paletteColor8' => '--theme-palette-color-8',
        ];
        
        foreach ($color_settings as $mod_key => $css_var) {
            if (isset($theme_mods[$mod_key])) {
                $color_data = $theme_mods[$mod_key];
                if (is_array($color_data) && isset($color_data['default'])) {
                    $css_variables[$css_var] = $color_data['default'];
                } elseif (is_string($color_data)) {
                    $css_variables[$css_var] = $color_data;
                }
            }
        }
        
        return $css_variables;
    }
    
    /**
     * Backup current settings
     */
    private function backup_current_settings() {
        $backup_path = get_stylesheet_directory() . '/blocksy-theme-backup-' . date('Y-m-d-H-i-s') . '.json';
        $current_mods = get_theme_mods();
        
        $backup_data = [
            'version' => '1.0',
            'backed_up_at' => current_time('mysql'),
            'site_url' => get_site_url(),
            'theme_mods' => $current_mods
        ];
        
        file_put_contents($backup_path, wp_json_encode($backup_data, JSON_PRETTY_PRINT));
    }
    
    /**
     * Get current theme modifications as array
     * 
     * @return array Current theme modifications
     */
    public function get_current_theme_mods() {
        return get_theme_mods();
    }
    
    /**
     * Get JSON file path
     * 
     * @return string Path to JSON file
     */
    public function get_json_path() {
        return $this->theme_json_path;
    }
    
    /**
     * Check if JSON file exists
     * 
     * @return bool True if file exists
     */
    public function json_file_exists() {
        return file_exists($this->theme_json_path);
    }
}