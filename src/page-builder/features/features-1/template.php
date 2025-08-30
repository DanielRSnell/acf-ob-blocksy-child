<?php
/**
 * Features Layout Render Template.
 *
 * @array   $layout      Layout settings (without values)
 * @array   $field       Flexible content field settings
 * @bool    $is_preview  True in Administration
 */

// Include standardized component attributes helper
require_once get_stylesheet_directory() . '/src/page-builder/_includes/component-attributes.php';

// Get field values
$section_title = get_sub_field('section_title');
$section_subtitle = get_sub_field('section_subtitle');
$features = get_sub_field('features');

?>
<section class="features-section <?php echo esc_attr($component_classes); ?>" <?php echo $component_data_attrs; ?>>
        <div class="container">
            
            <?php if ($section_title || $section_subtitle): ?>
                <div class="features-header" data-animate-item="header">
                    <?php if ($section_title): ?>
                        <h2 class="features-title"><?php echo esc_html($section_title); ?></h2>
                    <?php endif; ?>
                    
                    <?php if ($section_subtitle): ?>
                        <p class="features-subtitle"><?php echo esc_html($section_subtitle); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($features && have_rows('features')): ?>
                <div class="features-grid" data-animate-item="grid">
                    <?php 
                    $delay_counter = 0;
                    while (have_rows('features')): the_row(); 
                        $feature_icon = get_sub_field('icon');
                        $feature_title = get_sub_field('title');
                        $feature_description = get_sub_field('description');
                        $delay_counter++;
                    ?>
                        <div class="feature-item" 
                             data-animate-item="feature" 
                             data-delay="<?php echo $delay_counter * 100; ?>">
                            
                            <?php if ($feature_icon): ?>
                                <div class="feature-icon">
                                    <?php if (has_flexible_media($feature_icon)): 
                                        $icon_attrs = get_flexible_media_attributes($feature_icon);
                                    ?>
                                        <img src="<?php echo esc_url($icon_attrs['url']); ?>" 
                                             alt="<?php echo esc_attr($icon_attrs['alt'] ?: 'Feature icon'); ?>" />
                                    <?php else: ?>
                                        <div class="feature-icon-placeholder">
                                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
                                            </svg>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="feature-content">
                                <?php if ($feature_title): ?>
                                    <h3 class="feature-title"><?php echo esc_html($feature_title); ?></h3>
                                <?php endif; ?>
                                
                                <?php if ($feature_description): ?>
                                    <p class="feature-description"><?php echo esc_html($feature_description); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
            
        </div>
</section>