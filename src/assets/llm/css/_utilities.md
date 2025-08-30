# Blocksy & WordPress Block Utility Classes

This document provides **practical utility classes** for page builder components, extracted from actual Blocksy and WordPress core CSS files. These are the classes you should use when building components.

**Sources:**
- `blocksy-main.min.css` - Blocksy theme utilities
- `style.min.css` - WordPress core block utilities  
- `theme.min.css` - WordPress theme utilities

## Layout & Alignment Utilities

### Content Alignment
```css
.aligncenter                     /* Center align content */
.alignleft                       /* Left align content */
.alignright                      /* Right align content */
.alignfull                       /* Full width (break out of container) */
.alignwide                       /* Wide width (wider than container) */

/* Text alignment */
.has-text-align-center           /* Center align text */
.has-text-align-left             /* Left align text */
.has-text-align-right            /* Right align text */
```

### Layout Containers
```css
.is-layout-constrained           /* Constrained width layout */
.is-layout-flow                  /* Flow layout (default) */
.is-layout-grid                  /* Grid layout */
.is-flex-container               /* Flexbox container */
```

### Responsive Utilities
```css
.ct-hidden-sm                    /* Hide on small screens */
.ct-hidden-md                    /* Hide on medium screens */
.ct-hidden-lg                    /* Hide on large screens */
.is-not-stacked-on-mobile        /* Prevent mobile stacking */
.is-stacked-on-mobile            /* Force mobile stacking */
```

## Button Utilities

### Button Styles
```css
.wp-element-button               /* WordPress button element */
.button                          /* Generic button */
.ct-button                       /* Blocksy button */
.ct-button-ghost                 /* Ghost button style */
.ct-button-text                  /* Text-only button */
.ct-button-secondary-text        /* Secondary text button */
```

### Button Modifiers
```css
.is-style-outline                /* Outline button style */
.is-style-pill-shape             /* Pill-shaped button */
.is-style-squared                /* Square button corners */
.is-style-plain                  /* Plain button (no styling) */
```

## Content Positioning

### Position Utilities
```css
.is-position-top-left            /* Position: top left */
.is-position-top-center          /* Position: top center */
.is-position-top-right           /* Position: top right */
.is-position-center-left         /* Position: center left */
.is-position-center-center       /* Position: center center */
.is-position-center-right        /* Position: center right */
.is-position-bottom-left         /* Position: bottom left */
.is-position-bottom-center       /* Position: bottom center */
.is-position-bottom-right        /* Position: bottom right */
.is-position-sticky             /* Sticky positioning */
```

### Vertical Alignment
```css
.is-vertically-aligned-top       /* Vertical align: top */
.is-vertically-aligned-center    /* Vertical align: center */
.is-vertically-aligned-bottom    /* Vertical align: bottom */
.is-vertically-aligned-stretch   /* Vertical align: stretch */
.are-vertically-aligned-top      /* Group vertical align: top */
.are-vertically-aligned-center   /* Group vertical align: center */
.are-vertically-aligned-bottom   /* Group vertical align: bottom */
```

### Content Justification
```css
.is-content-justification-left   /* Justify content: left */
.is-content-justification-center /* Justify content: center */
.is-content-justification-right  /* Justify content: right */
.is-content-justification-space-between /* Justify: space-between */
```

## Background & Visual Utilities

### Background Controls
```css
.has-background                  /* Has background */
.has-background-gradient         /* Has gradient background */
.has-background-dim              /* Dimmed background */
.has-background-dim-20           /* 20% background dim */
.has-background-dim-50           /* 50% background dim */
.has-background-dim-80           /* 80% background dim */
.has-background-dim-100          /* 100% background dim (black) */
```

### Border Utilities
```css
.has-border-color                /* Has border color */
.has-custom-border               /* Has custom border */
```

### Image Utilities
```css
.is-image-fill                   /* Image fills container */
.is-cropped                      /* Image is cropped */
.is-responsive                   /* Responsive image */
```

## Typography Utilities

### Font Sizes
```css
.has-custom-font-size            /* Has custom font size */
.is-small-text                   /* Small text */
.is-regular-text                 /* Regular text */
.is-large-text                   /* Large text */
.is-larger-text                  /* Larger text */
```

### Text Styles
```css
.is-style-large                  /* Large text style */
.is-style-wide                   /* Wide text style */
.is-style-dots                   /* Dotted text style */
.is-style-stripes                /* Striped text style */
```

## Component State Utilities

### Interactive States
```css
.is-light                        /* Light theme state */
.is-dark-theme                   /* Dark theme state */
.ct-active                       /* Active state */
.is-menu-open                    /* Menu open state */
```

### Size Modifiers
```css
.is-default-size                 /* Default size */
.is-large                        /* Large size */
.has-custom-width                /* Has custom width */
```

## WordPress Block Utilities

### Block Structure
```css
.wp-block-group                  /* Block group wrapper */
.wp-block-columns                /* Columns block */
.wp-block-media-text             /* Media & text block */
.wp-block-buttons                /* Button group */
.wp-block-separator              /* Separator block */
.wp-block-spacer                 /* Spacer block */
```

### Block Modifiers
```css
.wp-block-group-is-layout-constrained /* Constrained group */
.is-style-circle-mask            /* Circle mask style */
.is-style-rounded                /* Rounded corners */
.is-style-solid-color            /* Solid color style */
```

## Usage Examples in Page Builder Components

### Hero Component with Utilities
```html
<section class="hero-section alignfull has-background">
  <div class="ct-container is-layout-constrained">
    <div class="is-content-justification-center has-text-align-center">
      <h1 class="is-style-large">Hero Title</h1>
      <p class="is-regular-text">Hero description</p>
      <div class="wp-block-buttons">
        <div class="wp-block-button is-style-outline">
          <a class="wp-block-button__link ct-button">Call to Action</a>
        </div>
      </div>
    </div>
  </div>
</section>
```

### Team Component with Grid Layout
```html
<section class="team-section">
  <div class="ct-container-narrow is-layout-constrained">
    <h2 class="has-text-align-center is-style-large">Our Team</h2>
    <div class="is-layout-grid is-not-stacked-on-mobile">
      <div class="team-member">
        <div class="ct-media-container is-image-fill">
          <img class="is-style-rounded" src="..." alt="Team Member">
        </div>
        <div class="has-text-align-center">
          <h3 class="is-regular-text">John Doe</h3>
          <p class="is-small-text">Developer</p>
        </div>
      </div>
    </div>
  </div>
</section>
```

### Feature Grid with Alignment
```html
<section class="features-section alignwide">
  <div class="ct-container is-layout-constrained">
    <div class="wp-block-columns is-not-stacked-on-mobile">
      <div class="wp-block-column is-vertically-aligned-center">
        <div class="ct-media-container is-position-center-center">
          <img class="is-style-circle-mask" src="..." alt="Feature">
        </div>
      </div>
      <div class="wp-block-column is-vertically-aligned-center">
        <h3 class="has-text-align-left">Feature Title</h3>
        <p class="is-regular-text">Feature description</p>
        <a class="ct-button-text">Learn More →</a>
      </div>
    </div>
  </div>
</section>
```

### Call-to-Action with Background
```html
<section class="cta-section alignfull has-background has-background-dim-20">
  <div class="ct-container is-layout-constrained">
    <div class="is-content-justification-center has-text-align-center">
      <h2 class="is-style-large">Ready to Get Started?</h2>
      <p class="is-large-text">Join thousands of satisfied customers</p>
      <div class="wp-block-buttons is-content-justification-center">
        <div class="wp-block-button is-style-pill-shape">
          <a class="wp-block-button__link">Get Started</a>
        </div>
        <div class="wp-block-button is-style-outline">
          <a class="wp-block-button__link">Learn More</a>
        </div>
      </div>
    </div>
  </div>
</section>
```

## Best Practices for Component Development

### 1. Layout Structure
```css
/* Use semantic wrapper + utility classes */
.hero-section {
  /* Component-specific styles here */
}

.hero-section.alignfull {
  /* Inherits full-width behavior */
}

.hero-section .ct-container {
  /* Inherits Blocksy container behavior */
}
```

### 2. Responsive Design
```css
/* Combine responsive utilities with component styles */
.feature-grid {
  display: grid;
  gap: var(--theme-content-spacing);
}

.feature-grid.is-not-stacked-on-mobile {
  /* Inherits responsive behavior */
}

/* Hide elements responsively */
.mobile-cta {
  display: block;
}

.mobile-cta.ct-hidden-lg {
  /* Hidden on large screens */
}
```

### 3. Interactive Elements
```css
/* Use button utilities for consistency */
.hero-button {
  /* Add to existing ct-button styles */
}

.hero-button.is-style-outline {
  /* Inherits outline button behavior */
}
```

### 4. Content Positioning
```css
/* Use positioning utilities for flexible layouts */
.overlay-content {
  position: absolute;
}

.overlay-content.is-position-center-center {
  /* Inherits center positioning */
}
```

## Integration Benefits

1. **Consistency** - Uses the same classes as WordPress blocks
2. **Responsive** - Built-in responsive behavior 
3. **Accessibility** - WordPress accessibility standards
4. **Theme Integration** - Works with Blocksy's design system
5. **Future-Proof** - Compatible with WordPress updates

These utility classes provide the foundation for building components that feel native to both WordPress and Blocksy while maintaining flexibility and consistency.