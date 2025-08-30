<?php
/**
 * Admin Interface for Blocksy Theme Manager
 * 
 * @package Blocksy_Child
 */

class Blocksy_Admin_Interface {
    
    private $theme_manager;
    
    public function __construct() {
        $this->theme_manager = new Blocksy_Theme_Manager();
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_post_blocksy_export', [$this, 'handle_export']);
        add_action('admin_post_blocksy_import', [$this, 'handle_import']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_scripts']);
    }
    
    /**
     * Add admin menu page
     */
    public function add_admin_menu() {
        add_theme_page(
            'Blocksy Theme Manager',
            'Theme Manager',
            'manage_options',
            'blocksy-theme-manager',
            [$this, 'admin_page']
        );
    }
    
    /**
     * Enqueue admin scripts and styles
     */
    public function enqueue_admin_scripts($hook) {
        if ($hook !== 'appearance_page_blocksy-theme-manager') {
            return;
        }
        
        wp_enqueue_style(
            'blocksy-theme-manager',
            get_stylesheet_directory_uri() . '/includes/admin-style.css',
            [],
            '1.0.0'
        );
    }
    
    /**
     * Render admin page
     */
    public function admin_page() {
        $theme_mods = $this->theme_manager->get_current_theme_mods();
        $json_exists = $this->theme_manager->json_file_exists();
        $json_path = $this->theme_manager->get_json_path();
        
        ?>
        <div class="wrap">
            <h1>Blocksy Theme Manager</h1>
            <p>Export your customizer settings to JSON for version control, or import settings from a JSON file.</p>
            
            <div class="blocksy-theme-manager-grid">
                <!-- Status Card -->
                <div class="postbox">
                    <h2 class="hndle">Current Status</h2>
                    <div class="inside">
                        <table class="form-table">
                            <tr>
                                <th>Theme Modifications:</th>
                                <td><strong><?php echo count($theme_mods); ?></strong> settings</td>
                            </tr>
                            <tr>
                                <th>JSON File:</th>
                                <td>
                                    <?php if ($json_exists): ?>
                                        <span style="color: green;">✓ Exists</span>
                                        <br><small><?php echo esc_html($json_path); ?></small>
                                        <br><small>Modified: <?php echo date('Y-m-d H:i:s', filemtime($json_path)); ?></small>
                                    <?php else: ?>
                                        <span style="color: orange;">⚠ Not found</span>
                                        <br><small><?php echo esc_html($json_path); ?></small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <!-- Export Card -->
                <div class="postbox">
                    <h2 class="hndle">Export Settings</h2>
                    <div class="inside">
                        <p>Export your current customizer settings to a JSON file. This creates or overwrites <code>blocksy-theme.json</code> in your child theme.</p>
                        
                        <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
                            <?php wp_nonce_field('blocksy_export', 'blocksy_export_nonce'); ?>
                            <input type="hidden" name="action" value="blocksy_export">
                            
                            <p>
                                <input type="submit" class="button button-primary" value="Export Current Settings">
                            </p>
                        </form>
                        
                        <?php if ($json_exists): ?>
                            <p>
                                <a href="<?php echo esc_url(get_stylesheet_directory_uri() . '/blocksy-theme.json'); ?>" 
                                   class="button" target="_blank">View Current JSON File</a>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Import Card -->
                <div class="postbox">
                    <h2 class="hndle">Import Settings</h2>
                    <div class="inside">
                        <?php if ($json_exists): ?>
                            <p>Import settings from your <code>blocksy-theme.json</code> file. This will overwrite current customizer settings.</p>
                            
                            <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
                                <?php wp_nonce_field('blocksy_import', 'blocksy_import_nonce'); ?>
                                <input type="hidden" name="action" value="blocksy_import">
                                
                                <p>
                                    <label>
                                        <input type="checkbox" name="backup_current" value="1" checked>
                                        Create backup of current settings before importing
                                    </label>
                                </p>
                                
                                <p>
                                    <input type="submit" class="button button-secondary" value="Import Settings" 
                                           onclick="return confirm('This will overwrite your current customizer settings. Are you sure?')">
                                </p>
                            </form>
                        <?php else: ?>
                            <p style="color: orange;">
                                <strong>JSON file not found.</strong><br>
                                Export your settings first, or manually create a <code>blocksy-theme.json</code> file in your child theme root.
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Settings Preview -->
            <div class="postbox">
                <h2 class="hndle">Current Settings Preview</h2>
                <div class="inside">
                    <p>Preview of your current customizer settings (showing first 20):</p>
                    <div style="max-height: 300px; overflow-y: auto; background: #f9f9f9; padding: 10px; border: 1px solid #ddd;">
                        <table class="widefat striped">
                            <thead>
                                <tr>
                                    <th>Setting Name</th>
                                    <th>Value</th>
                                    <th>Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $count = 0;
                                foreach ($theme_mods as $key => $value): 
                                    if (++$count > 20) break;
                                    $value_preview = is_array($value) || is_object($value) 
                                        ? wp_json_encode($value) 
                                        : (string) $value;
                                    if (strlen($value_preview) > 100) {
                                        $value_preview = substr($value_preview, 0, 97) . '...';
                                    }
                                ?>
                                <tr>
                                    <td><code><?php echo esc_html($key); ?></code></td>
                                    <td><?php echo esc_html($value_preview); ?></td>
                                    <td><?php echo esc_html(gettype($value)); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php if (count($theme_mods) > 20): ?>
                            <p><em>... and <?php echo count($theme_mods) - 20; ?> more settings</em></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Instructions -->
            <div class="postbox">
                <h2 class="hndle">Usage Instructions</h2>
                <div class="inside">
                    <h3>Workflow for Version Control:</h3>
                    <ol>
                        <li><strong>Design in Customizer:</strong> Use the WordPress Customizer to design your site</li>
                        <li><strong>Export Settings:</strong> Click "Export Current Settings" to save to JSON</li>
                        <li><strong>Commit to Git:</strong> Add <code>blocksy-theme.json</code> to your version control</li>
                        <li><strong>Deploy:</strong> On other environments, use "Import Settings" to apply the design</li>
                    </ol>
                    
                    <h3>WP-CLI Alternative:</h3>
                    <p>You can also use WP-CLI commands:</p>
                    <ul>
                        <li><code>wp blocksy export</code> - Export settings</li>
                        <li><code>wp blocksy import</code> - Import settings</li>
                        <li><code>wp blocksy status</code> - Show status</li>
                        <li><code>wp blocksy list</code> - List all settings</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <style>
        .blocksy-theme-manager-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            margin: 20px 0;
        }
        @media (max-width: 1200px) {
            .blocksy-theme-manager-grid {
                grid-template-columns: 1fr;
            }
        }
        </style>
        <?php
    }
    
    /**
     * Handle export action
     */
    public function handle_export() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['blocksy_export_nonce'], 'blocksy_export')) {
            wp_die('Security check failed');
        }
        
        // Check capabilities
        if (!current_user_can('manage_options')) {
            wp_die('Insufficient permissions');
        }
        
        $result = $this->theme_manager->export_to_json();
        
        if (is_wp_error($result)) {
            add_settings_error(
                'blocksy_theme_manager',
                'export_failed',
                'Export failed: ' . $result->get_error_message(),
                'error'
            );
        } else {
            $theme_mods = $this->theme_manager->get_current_theme_mods();
            add_settings_error(
                'blocksy_theme_manager',
                'export_success',
                'Successfully exported ' . count($theme_mods) . ' theme modifications to JSON file.',
                'success'
            );
        }
        
        set_transient('settings_errors', get_settings_errors(), 30);
        
        wp_redirect(admin_url('themes.php?page=blocksy-theme-manager'));
        exit;
    }
    
    /**
     * Handle import action
     */
    public function handle_import() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['blocksy_import_nonce'], 'blocksy_import')) {
            wp_die('Security check failed');
        }
        
        // Check capabilities
        if (!current_user_can('manage_options')) {
            wp_die('Insufficient permissions');
        }
        
        $backup_current = isset($_POST['backup_current']);
        
        $result = $this->theme_manager->import_from_json($backup_current);
        
        if (is_wp_error($result)) {
            add_settings_error(
                'blocksy_theme_manager',
                'import_failed',
                'Import failed: ' . $result->get_error_message(),
                'error'
            );
        } else {
            $message = "Successfully imported {$result} theme modifications.";
            if ($backup_current) {
                $message .= " Previous settings have been backed up.";
            }
            
            add_settings_error(
                'blocksy_theme_manager',
                'import_success',
                $message,
                'success'
            );
        }
        
        set_transient('settings_errors', get_settings_errors(), 30);
        
        wp_redirect(admin_url('themes.php?page=blocksy-theme-manager'));
        exit;
    }
}