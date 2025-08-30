# Blocksy CSS Variables Reference

This document provides a comprehensive reference for **actual** Blocksy CSS custom properties (variables) found in the downloaded Blocksy CSS files. All variables are available globally and can be used with `var(--variable-name)`.

## Core System Variables

### Boolean & Utility Variables
```css
--true: initial;                       /* Boolean true value */
--false: "";                           /* Boolean false value */  
--has-link-decoration: var(--true);    /* Controls link decoration */
--has-transparent-header: 0;           /* Header transparency state */
--has-classic-forms: var(--true);      /* Classic form styling */
--has-modern-forms: var(--false);      /* Modern form styling */
--has-boxed: var(--false);             /* Boxed layout state */
--has-wide: var(--true);               /* Wide layout state */
```

### Theme Palette Colors (From Blocksy)
```css
--theme-palette-color-1: #274C4F;      /* Primary brand color */
--theme-palette-color-2: #456A6D;      /* Secondary/accent color */
--theme-palette-color-3: #42504b;      /* Tertiary color */
--theme-palette-color-4: #152420;      /* Quaternary color */
--theme-palette-color-5: #E2EDEF;      /* Light neutral */
--theme-palette-color-6: #EEF4F5;      /* Lighter neutral */
--theme-palette-color-7: #FBFCFC;      /* Very light */
--theme-palette-color-8: #ffffff;      /* White/lightest */
```

### Text & Link Colors
```css
--theme-text-color: var(--theme-palette-color-3);
--theme-link-initial-color: var(--theme-palette-color-1);
--theme-link-hover-color: var(--theme-palette-color-2);
--theme-headings-color: var(--theme-palette-color-4);
--theme-selection-text-color: #ffffff;
--theme-selection-background-color: var(--theme-palette-color-1);
```

### Border & Background Colors
```css
--theme-border-color: var(--theme-palette-color-5);
--theme-border: none;                  /* General border property */
--theme-border-top: none;              /* Top border */
--theme-border-bottom: none;           /* Bottom border */
```

## Typography System

### Font Properties
```css
--theme-font-family: var(--theme-font-stack-default);
--theme-font-stack-default: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
--theme-font-weight: 400;
--theme-font-size: 16px;
--theme-line-height: 1.65;
--theme-letter-spacing: 0em;
--theme-text-transform: none;
--theme-text-decoration: none;
```

### Heading Sizes (From Blocksy)
```css
/* H1 Heading */
--theme-font-weight: 700;
--theme-font-size: 40px;
--theme-line-height: 1.5;

/* H2 Heading */
--theme-font-weight: 700;
--theme-font-size: 35px;
--theme-line-height: 1.5;

/* H3 Heading */
--theme-font-weight: 700;
--theme-font-size: 30px;
--theme-line-height: 1.5;

/* H4 Heading */
--theme-font-weight: 700;
--theme-font-size: 25px;
--theme-line-height: 1.5;

/* H5 Heading */
--theme-font-weight: 700;
--theme-font-size: 20px;
--theme-line-height: 1.5;

/* H6 Heading */
--theme-font-weight: 700;
--theme-font-size: 16px;
--theme-line-height: 1.5;
```

## Layout & Container Variables

### Container System
```css
--theme-container-width: min(100%, var(--theme-container-width-base));
--theme-container-width-base: calc(var(--theme-container-edge-spacing, 90vw) - var(--theme-frame-size, 0px) * 2);
--theme-normal-container-max-width: 1290px;
--theme-narrow-container-max-width: 750px;
--theme-container-edge-spacing: 90vw;
--theme-wide-offset: 130px;
--theme-content-vertical-spacing: 60px;
--theme-content-spacing: 1.5em;
```

### Grid & Layout
```css
--grid-template-columns: repeat(3, minmax(0, 1fr));
--grid-columns-width: calc(100% / 4);
--shop-columns: repeat(2, minmax(0, 1fr));
```

## Button Variables

### Button Styling
```css
--theme-button-font-weight: 500;
--theme-button-font-size: 15px;
--theme-button-min-height: 50px;
--theme-button-max-width: 30%;
--theme-button-shadow: none;
--theme-button-transform: none;
--theme-button-text-initial-color: #ffffff;
--theme-button-text-hover-color: #ffffff;
--theme-button-background-initial-color: var(--theme-palette-color-1);
--theme-button-background-hover-color: var(--theme-palette-color-2);
--theme-button-border: none;
--theme-button-border-radius: 100px;
--theme-button-padding: 5px 27px;
```

## Form Variables

### Form Field Styling
```css
--theme-form-field-height: 50px;
--theme-form-field-border-radius: 30px;
--theme-form-field-border-initial-color: var(--theme-border-color);
--theme-form-field-border-focus-color: var(--theme-palette-color-1);
--theme-form-field-border-width: 2px;
--theme-form-selection-field-initial-color: var(--theme-border-color);
--theme-form-selection-field-active-color: var(--theme-palette-color-1);
```

## Icon & Visual Elements

### Icon Properties
```css
--theme-icon-size: 15px;               /* Default icon size */
--theme-icon-color: var(--theme-text-color);
--theme-icon-hover-color: var(--theme-palette-color-2);
--theme-icon-transition: fill 0.12s cubic-bezier(0.455, 0.03, 0.515, 0.955);
```

### Box Shadow & Effects
```css
--theme-box-shadow: 0px 10px 20px rgba(44,62,80,0.05);
--theme-border-radius: 20px;
--theme-transition: all 0.12s cubic-bezier(0.455, 0.03, 0.515, 0.955);
```

## Header & Navigation Variables

### Header Layout
```css
--header-height: 210px;
--header-sticky-height: 140px;
--header-sticky-offset: 0px;
--height: 70px;                        /* Row height */
--logo-max-height: 26px;
--menu-items-gap: 10px;
```

### Navigation Styling
```css
--dropdown-divider: 1px dashed rgba(255, 255, 255, 0.1);
--dropdown-top-offset: 15px;
--sticky-state-dropdown-top-offset: 0px;
--mobile-menu-divider: none;
```

## Component Spacing & Layout

### Spacing Variables
```css
--container-spacing: 30px;
--items-spacing: 25px;
--widgets-gap: 40px;
--product-element-spacing: 25px;
--card-element-spacing: 30px;
--margin: 0px 0px 0px 25px !important;
```

### Panel & Modal Variables
```css
--side-panel-width: 500px;
--panel-content-height: 100%;
--modal-backdrop-color: rgba(18, 21, 25, 0.8);
--modal-background-color: var(--theme-palette-color-8);
```

## E-commerce Specific Variables

### Product & Shop Layout
```css
--product-brand-logo-size: 80px;
--cart-totals-border: 2px solid var(--theme-border-color);
--cart-totals-border-radius: 20px;
--cart-totals-padding: 30px;
--order-review-border: 2px solid var(--theme-border-color);
--order-review-border-radius: 20px;
--order-review-padding: 35px;
```

### Swatch Variables
```css
--swatch-size: 30px;
--swatch-border-color: rgba(0, 0, 0, 0.2);
--swatch-button-text-color: #ffffff;
--swatch-button-border-color: var(--theme-palette-color-1);
--swatch-button-background-color: var(--theme-palette-color-1);
```

## Animation & Transition Variables

### Core Transition
```css
--theme-transition: all 0.12s cubic-bezier(0.455, 0.03, 0.515, 0.955);
```

## Responsive Breakpoints (Media Query Based)

Based on the media queries found in Blocksy:
```css
/* Small screens: max-width: 689.98px */
/* Medium screens: min-width: 690px and max-width: 999.98px */
/* Large screens: min-width: 1000px */
```

## Usage Examples

### Using Blocksy Variables in Component CSS
```css
.hero-section {
  background: var(--theme-palette-color-8);
  color: var(--theme-text-color);
  padding: var(--theme-content-vertical-spacing) 0;
  border-radius: var(--theme-border-radius);
}

.hero-title {
  font-family: var(--theme-font-family);
  font-size: 40px; /* H1 size from Blocksy */
  font-weight: 700;
  line-height: 1.5;
  color: var(--theme-headings-color);
  margin-bottom: var(--theme-content-spacing);
}

.hero-button {
  background: var(--theme-button-background-initial-color);
  color: var(--theme-button-text-initial-color);
  padding: var(--theme-button-padding);
  border-radius: var(--theme-button-border-radius);
  font-weight: var(--theme-button-font-weight);
  font-size: var(--theme-button-font-size);
  min-height: var(--theme-button-min-height);
  border: var(--theme-button-border);
  transition: var(--theme-transition);
}

.hero-button:hover {
  background: var(--theme-button-background-hover-color);
  color: var(--theme-button-text-hover-color);
}
```

## Best Practices

1. **Use theme palette colors** for consistent theming (`--theme-palette-color-1` through `--theme-palette-color-8`)
2. **Follow the container system** using `--theme-container-width` and spacing variables
3. **Use theme typography variables** for consistent font styling
4. **Leverage the button system** for consistent button appearance
5. **Use icon variables** for scalable and themeable icons
6. **Follow the transition system** using `--theme-transition`

This variable system ensures your components integrate seamlessly with Blocksy's design system and user customizations.

## Usage Examples

### Using Variables in Component CSS
```css
.hero-section {
  background: var(--theme-background-color);
  color: var(--theme-text-color);
  padding: var(--spacing-3xl) var(--spacing-lg);
  border-radius: var(--card-border-radius);
}

.hero-title {
  font-family: var(--theme-heading-font-family);
  font-size: var(--theme-h1-font-size);
  font-weight: var(--theme-heading-font-weight);
  line-height: var(--theme-heading-line-height);
  color: var(--theme-heading-color);
  margin-bottom: var(--spacing-lg);
}

.hero-button {
  background: var(--button-background);
  color: var(--button-color);
  padding: var(--button-padding-y) var(--button-padding-x);
  border-radius: var(--button-border-radius);
  font-weight: var(--button-font-weight);
  transition: var(--button-transition);
}

.hero-button:hover {
  opacity: var(--hover-opacity);
  transform: var(--hover-transform);
}
```

### Dark Mode Support
Many variables automatically adapt to dark mode when Blocksy's dark mode is enabled. Use semantic color variables for automatic theme switching:

```css
/* These will automatically switch in dark mode */
.component {
  background: var(--theme-background-color);    /* Auto: white → dark */
  color: var(--theme-text-color);               /* Auto: dark → light */
  border: 1px solid var(--theme-border-color);  /* Auto: light → dark */
}
```

## Best Practices

1. **Use semantic variables** when possible (e.g., `--theme-text-color` instead of hardcoded colors)
2. **Leverage spacing scale** for consistent spacing (`--spacing-md`, `--spacing-lg`, etc.)
3. **Use component-specific variables** for buttons, forms, and cards
4. **Implement hover/focus states** using the provided state variables
5. **Consider dark mode** by using theme-aware color variables
6. **Follow responsive patterns** using the breakpoint variables

This variable system ensures your components integrate seamlessly with Blocksy's design system and user customizations.