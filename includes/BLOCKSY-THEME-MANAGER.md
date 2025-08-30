# Blocksy Theme Manager

Manage your Blocksy customizer settings through JSON files for version control and easy deployment across environments.

## Overview

This system allows you to:
- Export current customizer settings to a JSON file
- Import settings from a JSON file to apply them to the customizer  
- Keep your theme customizations in version control
- Deploy consistent styling across development, staging, and production

## Files Structure

```
blocksy-child/
├── blocksy-theme.json              # Your theme settings (create by exporting)
├── blocksy-theme.json.example      # Example structure
├── BLOCKSY-THEME-MANAGER.md        # This documentation
└── includes/
    ├── blocksy-theme-manager-loader.php     # Main loader
    ├── class-blocksy-theme-manager.php      # Core functionality 
    ├── class-blocksy-cli-commands.php       # WP-CLI commands
    └── class-blocksy-admin-interface.php    # Admin interface
```

## Usage

### Method 1: WordPress Admin Interface

1. Go to **Appearance → Theme Manager** in your WordPress admin
2. **Export**: Click "Export Current Settings" to create `blocksy-theme.json`
3. **Import**: Click "Import Settings" to apply settings from the JSON file
4. The interface shows current status and a preview of your settings

### Method 2: WP-CLI Commands

```bash
# Export current customizer settings to JSON
wp blocksy export

# Import settings from JSON file  
wp blocksy import

# Import without backing up current settings
wp blocksy import --no-backup

# Show current status
wp blocksy status

# List all current settings
wp blocksy list

# List only color settings
wp blocksy list --filter=color

# Export settings list as JSON
wp blocksy list --format=json
```

### Method 3: PHP Functions

```php
// Export settings
$result = blocksy_export_settings();
if (is_wp_error($result)) {
    echo $result->get_error_message();
}

// Import settings
$result = blocksy_import_settings(true); // true = backup current settings
if (is_wp_error($result)) {
    echo $result->get_error_message();
} else {
    echo "Imported {$result} settings";
}

// Check if JSON file exists
if (blocksy_has_theme_json()) {
    echo "JSON file exists at: " . blocksy_get_theme_json_path();
}
```

## Workflow for Version Control

### Initial Setup
1. **Design in Customizer**: Use WordPress Customizer to design your site
2. **Export Settings**: Run `wp blocksy export` or use admin interface
3. **Commit to Git**: Add `blocksy-theme.json` to your repository
4. **Deploy**: On other environments, import the settings

### Making Changes
1. **Update Design**: Make changes in WordPress Customizer
2. **Export Again**: Run `wp blocksy export` to update the JSON file
3. **Commit Changes**: Commit the updated JSON file to version control
4. **Deploy**: Import on other environments to apply changes

### Team Collaboration
1. **Pull Latest**: Get the latest `blocksy-theme.json` from your repository
2. **Import Settings**: Run `wp blocksy import` to apply team changes
3. **Make Changes**: Use Customizer for your modifications
4. **Export & Commit**: Export your changes and commit to share with team

## JSON File Structure

The exported JSON contains:

- **version**: Format version for compatibility
- **exported_at**: Timestamp when exported
- **site_url**: Source site URL
- **theme_mods**: All Blocksy customizer settings
- **css_variables**: Extracted CSS custom properties

Example structure:
```json
{
  "version": "1.0",
  "exported_at": "2024-08-30 14:30:00", 
  "site_url": "https://your-site.com",
  "theme_mods": {
    "rootTypography": {
      "family": "System Default",
      "size": "16px",
      "line-height": "1.65"
    },
    "paletteColor1": {
      "default": "#3182ce"
    }
  },
  "css_variables": {
    "--theme-font-size": "16px",
    "--theme-palette-color-1": "#3182ce"
  }
}
```

## Features

### Smart Filtering
The system automatically filters to include only Blocksy-related settings, excluding:
- WordPress core settings
- Other plugin settings
- Non-theme related customizations

### Backup System
- Automatic backup of current settings before importing (optional)
- Backups saved as `blocksy-theme-backup-YYYY-MM-DD-HH-MM-SS.json`
- Can be disabled with `--no-backup` flag in CLI

### CSS Variables Extraction
- Automatically extracts common CSS custom properties
- Useful for developers who want to see the generated CSS values
- Includes typography, colors, and layout variables

### Error Handling
- Validates JSON structure before importing
- Provides detailed error messages for troubleshooting
- Safe import process with rollback capability

## Troubleshooting

### Common Issues

**"JSON file not found"**
- Run export first: `wp blocksy export`
- Ensure file exists at `/wp-content/themes/blocksy-child/blocksy-theme.json`

**"Failed to write JSON file"**
- Check file permissions on child theme directory
- Ensure web server can write to the theme folder

**"Import failed - Invalid JSON"**
- Validate your JSON syntax using a JSON validator
- Ensure file wasn't corrupted during transfer

**"No theme modifications found"**
- Ensure you have customizer settings to export
- Check that you're using the Blocksy theme

### Advanced Usage

**Custom JSON Location**
```php
// Change JSON file location
add_filter('blocksy_theme_json_path', function($path) {
    return get_stylesheet_directory() . '/config/my-theme.json';
});
```

**Filter Exported Settings**
```php
// Customize which settings get exported
add_filter('blocksy_export_theme_mods', function($theme_mods) {
    // Remove specific settings
    unset($theme_mods['some_setting']);
    return $theme_mods;
});
```

**Pre/Post Import Hooks**
```php
// Run code before import
add_action('blocksy_before_import', function($import_data) {
    // Custom logic before importing
});

// Run code after import  
add_action('blocksy_after_import', function($imported_count) {
    // Custom logic after importing
});
```

## Security Notes

- Only users with `manage_options` capability can import/export
- All admin actions use WordPress nonces for security
- File operations are restricted to the child theme directory
- Settings are validated before import

## Support

This system integrates seamlessly with Blocksy's existing customizer infrastructure. If you encounter issues:

1. Check WordPress and PHP error logs
2. Verify file permissions in your child theme directory  
3. Test with a fresh export/import cycle
4. Use `wp blocksy status` to check current state

The system is designed to be safe - it creates backups by default and validates all data before making changes.