<?php
/**
 * Admin Keyboard Shortcuts
 * 
 * Adds keyboard shortcuts for WordPress admin interface
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Add keyboard shortcuts to WordPress admin
 */
add_action( 'admin_footer', function() {
    ?>
    <script>
    jQuery(document).ready(function($) {
        // CMD/CTRL + S to save/update post
        $(document).keydown(function(e) {
            // Check for CMD+S (Mac) or CTRL+S (Windows/Linux)
            if ((e.metaKey || e.ctrlKey) && e.keyCode === 83) {
                e.preventDefault();
                
                // Find the primary save button
                var $saveButton = null;
                
                // Try different save button selectors in order of preference
                var saveSelectors = [
                    '#publish',           // Publish button
                    '#save-post',         // Save Draft button
                    'input[name="save"]', // Update button
                    '#submit',            // General submit button
                    '.button-primary:contains("Update")', // Update button by text
                    '.button-primary:contains("Publish")', // Publish button by text
                ];
                
                // Find the first available save button
                for (var i = 0; i < saveSelectors.length; i++) {
                    $saveButton = $(saveSelectors[i]);
                    if ($saveButton.length > 0 && $saveButton.is(':visible')) {
                        break;
                    }
                    $saveButton = null;
                }
                
                // Click the save button if found
                if ($saveButton && $saveButton.length > 0) {
                    $saveButton.click();
                    
                    // Show a brief visual feedback
                    $('body').append('<div id="save-shortcut-notice" style="position: fixed; top: 50px; right: 50px; background: #0073aa; color: white; padding: 10px 15px; border-radius: 4px; z-index: 999999; font-size: 14px;">Saving...</div>');
                    
                    // Remove the notice after 2 seconds
                    setTimeout(function() {
                        $('#save-shortcut-notice').fadeOut(300, function() {
                            $(this).remove();
                        });
                    }, 2000);
                } else {
                    // Show error if no save button found
                    $('body').append('<div id="save-shortcut-error" style="position: fixed; top: 50px; right: 50px; background: #dc3232; color: white; padding: 10px 15px; border-radius: 4px; z-index: 999999; font-size: 14px;">No save button found</div>');
                    
                    setTimeout(function() {
                        $('#save-shortcut-error').fadeOut(300, function() {
                            $(this).remove();
                        });
                    }, 2000);
                }
                
                return false;
            }
        });
    });
    </script>
    <?php
});