# Page Builder Component Standards

## Overview

This directory contains standardized helpers and utilities for all page-builder components. The goal is to ensure consistent structure, attributes, and functionality across all components.

## Usage

### 1. Include the Helper in Your Template

Add this line at the top of every component template file:

```php
// Include standardized component attributes helper
require_once get_stylesheet_directory() . '/src/page-builder/_includes/component-attributes.php';
```

### 2. Apply Attributes to Your Main Section

Apply the standardized attributes directly to your existing section element:

**Before:**
```php
<section class="features-section">
```

**After:**
```php
<section class="features-section <?php echo esc_attr($component_classes); ?>" <?php echo $component_data_attrs; ?>>
```

### 3. Available Variables

After including the helper, these variables are automatically available:

```php
$COMPONENT_KEY         // e.g., "layout_hero_2"
$COMPONENT_NAME        // e.g., "hero-2"  
$COMPONENT_LABEL       // e.g., "Hero Section (Product Showcase)"
$CURRENT_CATEGORY      // e.g., "hero" (slug from category)
$LAYOUT_NAME           // e.g., "hero-2" (same as component name)

$component_classes     // Complete CSS class string
$component_data_attrs  // Complete data attributes string
```

## Generated Attributes

### CSS Classes
The system automatically generates:
- `layout-{category}` (e.g., `layout-hero`)
- `{component-name}` (e.g., `hero-2`)
- `page-builder-component` (standard identifier)
- `is-preview` (when in admin preview mode)

### Data Attributes
The system automatically generates:
- `data-layout-type="{category}"` (e.g., `hero`)
- `data-layout="{component-name}"` (e.g., `hero-2`)
- `data-component="{clean-key}"` (e.g., `hero_2`)
- `data-animate="{category}"` (default animation group)

## Animation Helpers

For staggered animations, use the helper function:

```php
$delay_counter = 0;
while (have_rows('items')): the_row();
    $delay_counter++;
    $animation_delay = get_animation_delay($delay_counter);
    // Use $animation_delay in your markup
endwhile;
```

## Helper Functions

For adding custom attributes alongside the standard ones:

```php
// Merge custom classes with standard classes
$custom_classes = 'my-custom-class another-class';
$all_classes = $component_classes . ' ' . $custom_classes;

// Merge custom data attributes
$custom_data = 'data-custom="value" data-other="test"';
$all_data = $component_data_attrs . ' ' . $custom_data;
```

## Example Template Structure

```php
<?php
/**
 * Component Template
 *
 * @array   $layout      Layout settings (without values)
 * @array   $field       Flexible content field settings  
 * @bool    $is_preview  True in Administration
 */

// Include standardized component attributes helper
require_once get_stylesheet_directory() . '/src/page-builder/_includes/component-attributes.php';

// Get your field values
$title = get_sub_field('title');
$content = get_sub_field('content');
?>

<section class="component-section <?php echo esc_attr($component_classes); ?>" <?php echo $component_data_attrs; ?>>
    <div class="container">
        <!-- Your component markup -->
    </div>
</section>
```

## Benefits

1. **Consistency**: All components follow the same attribute structure
2. **Maintainability**: Changes to the system affect all components
3. **Animation Ready**: Built-in support for animation systems
4. **Preview Detection**: Automatic handling of admin preview mode
5. **Category Awareness**: Components know their category context
6. **Future Proof**: Easy to extend with new features

## Migration

To migrate existing components:

1. Add the helper include at the top
2. Replace manual wrapper with `$component_classes` and `$component_data_attrs`
3. Remove manual category/layout name assignments
4. Test in both frontend and admin preview modes