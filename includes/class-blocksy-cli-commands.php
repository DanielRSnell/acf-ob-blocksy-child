<?php
/**
 * WP-CLI Commands for Blocksy Theme Management
 * 
 * @package Blocksy_Child
 */

if (!class_exists('WP_CLI')) {
    return;
}

class Blocksy_CLI_Commands {
    
    private $theme_manager;
    
    public function __construct() {
        $this->theme_manager = new Blocksy_Theme_Manager();
    }
    
    /**
     * Export current Blocksy customizer settings to JSON
     * 
     * ## EXAMPLES
     * 
     *     # Export current settings
     *     wp blocksy export
     * 
     * @when after_wp_load
     */
    public function export($args, $assoc_args) {
        WP_CLI::log('Exporting Blocksy customizer settings...');
        
        $result = $this->theme_manager->export_to_json();
        
        if (is_wp_error($result)) {
            WP_CLI::error($result->get_error_message());
        }
        
        $json_path = $this->theme_manager->get_json_path();
        WP_CLI::success("Settings exported to: {$json_path}");
        
        // Show some stats
        $theme_mods = $this->theme_manager->get_current_theme_mods();
        $count = count($theme_mods);
        WP_CLI::log("Exported {$count} theme modifications");
    }
    
    /**
     * Import Blocksy customizer settings from JSON
     * 
     * ## OPTIONS
     * 
     * [--no-backup]
     * : Skip backing up current settings before import
     * 
     * [--force]
     * : Force import even if file seems to be from different site
     * 
     * ## EXAMPLES
     * 
     *     # Import settings with backup
     *     wp blocksy import
     * 
     *     # Import without backing up current settings
     *     wp blocksy import --no-backup
     * 
     * @when after_wp_load
     */
    public function import($args, $assoc_args) {
        $backup_current = !isset($assoc_args['no-backup']);
        $force = isset($assoc_args['force']);
        
        if (!$this->theme_manager->json_file_exists()) {
            WP_CLI::error('blocksy-theme.json file not found. Export settings first or create the file manually.');
        }
        
        WP_CLI::log('Importing Blocksy customizer settings...');
        
        if ($backup_current) {
            WP_CLI::log('Creating backup of current settings...');
        }
        
        $result = $this->theme_manager->import_from_json($backup_current);
        
        if (is_wp_error($result)) {
            WP_CLI::error($result->get_error_message());
        }
        
        WP_CLI::success("Successfully imported {$result} theme modifications");
        WP_CLI::log('Dynamic CSS cache has been cleared');
        
        if ($backup_current) {
            WP_CLI::log('Previous settings backed up to blocksy-theme-backup-*.json');
        }
    }
    
    /**
     * Show current Blocksy theme settings status
     * 
     * ## EXAMPLES
     * 
     *     # Show status
     *     wp blocksy status
     * 
     * @when after_wp_load
     */
    public function status($args, $assoc_args) {
        $theme_mods = $this->theme_manager->get_current_theme_mods();
        $json_exists = $this->theme_manager->json_file_exists();
        $json_path = $this->theme_manager->get_json_path();
        
        WP_CLI::log('=== Blocksy Theme Manager Status ===');
        WP_CLI::log('');
        WP_CLI::log("Current theme modifications: " . count($theme_mods));
        WP_CLI::log("JSON file exists: " . ($json_exists ? 'Yes' : 'No'));
        WP_CLI::log("JSON file path: {$json_path}");
        
        if ($json_exists) {
            $file_size = filesize($json_path);
            $file_date = date('Y-m-d H:i:s', filemtime($json_path));
            WP_CLI::log("JSON file size: " . size_format($file_size));
            WP_CLI::log("JSON file modified: {$file_date}");
        }
        
        WP_CLI::log('');
        WP_CLI::log('Available commands:');
        WP_CLI::log('  wp blocksy export     - Export current settings to JSON');
        WP_CLI::log('  wp blocksy import     - Import settings from JSON');
        WP_CLI::log('  wp blocksy status     - Show this status information');
        WP_CLI::log('  wp blocksy list       - List current theme modifications');
    }
    
    /**
     * List current Blocksy theme modifications
     * 
     * ## OPTIONS
     * 
     * [--format=<format>]
     * : Output format (table, csv, json, yaml). Default: table
     * 
     * [--filter=<pattern>]
     * : Filter settings by name pattern
     * 
     * ## EXAMPLES
     * 
     *     # List all settings
     *     wp blocksy list
     * 
     *     # List only color settings
     *     wp blocksy list --filter=color
     * 
     *     # Export as JSON
     *     wp blocksy list --format=json
     * 
     * @when after_wp_load
     */
    public function list($args, $assoc_args) {
        $format = isset($assoc_args['format']) ? $assoc_args['format'] : 'table';
        $filter = isset($assoc_args['filter']) ? $assoc_args['filter'] : '';
        
        $theme_mods = $this->theme_manager->get_current_theme_mods();
        
        if (empty($theme_mods)) {
            WP_CLI::log('No theme modifications found.');
            return;
        }
        
        // Prepare data for output
        $output_data = [];
        foreach ($theme_mods as $key => $value) {
            // Apply filter if specified
            if ($filter && strpos(strtolower($key), strtolower($filter)) === false) {
                continue;
            }
            
            $value_preview = is_array($value) || is_object($value) 
                ? wp_json_encode($value) 
                : (string) $value;
            
            // Truncate long values for table display
            if ($format === 'table' && strlen($value_preview) > 50) {
                $value_preview = substr($value_preview, 0, 47) . '...';
            }
            
            $output_data[] = [
                'setting' => $key,
                'value' => $value_preview,
                'type' => gettype($value)
            ];
        }
        
        if (empty($output_data)) {
            WP_CLI::log("No settings found matching filter: {$filter}");
            return;
        }
        
        WP_CLI\Utils\format_items($format, $output_data, ['setting', 'value', 'type']);
    }
}

// Register WP-CLI commands
WP_CLI::add_command('blocksy', 'Blocksy_CLI_Commands');