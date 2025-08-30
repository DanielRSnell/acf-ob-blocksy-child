# Blocksy HTML Element Styling Patterns

This document provides **actual element styling patterns** from Blocksy CSS files. Use these patterns to create components that integrate seamlessly with Blocksy's design system.

**Sources:**
- `blocksy-global.css` - Blocksy element styles
- `blocksy-main.min.css` - Blocksy theme element styles

## Typography Elements

### Headings (h1-h6)

Blocksy provides consistent heading styles using CSS variables:

```css
/* Heading hierarchy from Blocksy */
h1 {
  font-weight: var(--theme-font-weight, 700);
  font-size: var(--theme-font-size, 40px);
  line-height: var(--theme-line-height, 1.5);
  color: var(--theme-headings-color);
}

h2 {
  font-weight: var(--theme-font-weight, 700);
  font-size: var(--theme-font-size, 35px);
  line-height: var(--theme-line-height, 1.5);
  color: var(--theme-headings-color);
}

h3 {
  font-weight: var(--theme-font-weight, 700);
  font-size: var(--theme-font-size, 30px);
  line-height: var(--theme-line-height, 1.5);
  color: var(--theme-headings-color);
}

h4 {
  font-weight: var(--theme-font-weight, 700);
  font-size: var(--theme-font-size, 25px);
  line-height: var(--theme-line-height, 1.5);
  color: var(--theme-headings-color);
}

h5 {
  font-weight: var(--theme-font-weight, 700);
  font-size: var(--theme-font-size, 20px);
  line-height: var(--theme-line-height, 1.5);
  color: var(--theme-headings-color);
}

h6 {
  font-weight: var(--theme-font-weight, 700);
  font-size: var(--theme-font-size, 16px);
  line-height: var(--theme-line-height, 1.5);
  color: var(--theme-headings-color);
}
```

**Usage in Components:**
```html
<section class="hero-section">
  <h1>Main Hero Title</h1>         <!-- 40px, bold -->
  <h2>Section Heading</h2>         <!-- 35px, bold -->
  <h3>Subsection Title</h3>        <!-- 30px, bold -->
</section>
```

### Body Text Elements

```css
/* Base body styling */
body {
  font-family: var(--theme-font-family);
  font-weight: var(--theme-font-weight, 400);
  font-size: var(--theme-font-size, 16px);
  line-height: var(--theme-line-height, 1.65);
  color: var(--theme-text-color);
  background-color: var(--theme-palette-color-7);
}

/* Paragraph spacing */
p {
  margin-bottom: var(--theme-content-spacing, 1.5em);
}
```

### Code Elements

```css
/* Code elements use monospace font stack */
pre, code, samp, kbd {
  font-family: var(--theme-font-family, monospace);
  font-weight: var(--theme-font-weight, 400);
  font-size: var(--theme-font-size, 16px);
}
```

### Special Typography

```css
/* WordPress pullquote block gets special treatment */
.wp-block-pullquote {
  font-family: var(--theme-font-family, Georgia);
  font-weight: var(--theme-font-weight, 600);
  font-size: var(--theme-font-size, 25px);
}

/* Figure captions */
figcaption {
  font-size: var(--theme-font-size, 14px);
}
```

## Link Elements

```css
/* Links use theme variables for consistency */
a {
  color: var(--theme-link-initial-color);
  transition: var(--theme-transition);
}

a:hover {
  color: var(--theme-link-hover-color);
}
```

## Form Elements

### Form Fields

```css
/* Form fields inherit consistent styling */
input, textarea, select {
  height: var(--theme-form-field-height, 50px);
  border-radius: var(--theme-form-field-border-radius, 30px);
  border: var(--theme-form-field-border-width, 2px) solid var(--theme-form-field-border-initial-color);
  font-family: var(--theme-font-family);
  font-size: var(--theme-font-size);
}

input:focus, textarea:focus, select:focus {
  border-color: var(--theme-form-field-border-focus-color);
  outline: none;
}

/* Textarea gets special height */
textarea {
  height: var(--theme-form-field-height, 170px);
  resize: vertical;
}
```

## List Elements

```css
/* Blocksy uses semantic nesting for menu structures */
ul, ol {
  margin: 0;
  padding: 0;
}

/* Menu list pattern */
ul > li > a {
  color: var(--theme-link-initial-color);
  font-weight: var(--theme-font-weight, 500);
  font-size: var(--theme-font-size);
  line-height: var(--theme-line-height);
  text-transform: var(--theme-text-transform);
}

/* Submenu nesting */
.sub-menu {
  background-color: var(--dropdown-background-color);
  border-radius: var(--theme-border-radius);
  box-shadow: var(--theme-box-shadow);
}

.sub-menu .ct-menu-link {
  font-weight: var(--theme-font-weight, 500);
  font-size: var(--theme-font-size, 12px);
  color: var(--theme-link-initial-color);
}
```

## Content Structure Elements

### Entry/Article Pattern

Blocksy uses a consistent entry structure for content:

```css
/* Entry containers */
.entries {
  display: grid;
  grid-template-columns: var(--grid-template-columns, repeat(3, minmax(0, 1fr)));
  gap: var(--grid-gap, 30px);
}

.entry-card {
  background-color: var(--theme-palette-color-8);
  border-radius: var(--theme-border-radius, 20px);
  box-shadow: var(--theme-box-shadow);
}

/* Entry content hierarchy */
.entry-title {
  font-weight: var(--theme-font-weight, 600);
  font-size: var(--theme-font-size, 18px);
  line-height: var(--theme-line-height, 1.3);
  color: var(--theme-headings-color);
}

.entry-meta {
  font-weight: var(--theme-font-weight, 600);
  text-transform: var(--theme-text-transform, uppercase);
  font-size: var(--theme-font-size, 12px);
  color: var(--theme-text-color);
}

.entry-content {
  color: var(--theme-text-color);
  line-height: var(--theme-line-height);
}

.entry-summary {
  margin-bottom: var(--theme-content-spacing);
}
```

### Card Content Pattern

```css
.card-content {
  padding: var(--card-element-spacing, 30px);
}

.card-content > *:not(:last-child) {
  margin-bottom: var(--theme-content-spacing, 1.5em);
}
```

## Container Elements

### Main Containers

```css
/* Blocksy container system */
.ct-container {
  max-width: var(--theme-normal-container-max-width, 1290px);
  margin: 0 auto;
  padding: 0 var(--container-spacing, 30px);
}

.ct-container-narrow {
  max-width: var(--theme-narrow-container-max-width, 750px);
  margin: 0 auto;
  padding: 0 var(--container-spacing, 30px);
}

.ct-container-fluid {
  width: 100%;
  padding: 0 var(--container-spacing, 30px);
}
```

### Content Spacing

```css
/* Consistent spacing throughout content */
div + div,
section + section {
  margin-top: var(--theme-content-vertical-spacing, 60px);
}

/* Widget spacing */
.ct-widget + .ct-widget {
  margin-top: var(--widgets-gap, 40px);
}
```

## Component Usage Examples

### Hero Section Structure

```html
<section class="hero-section alignfull">
  <div class="ct-container">
    <div class="entry-content">
      <h1 class="entry-title">Hero Title</h1>
      <div class="entry-summary">
        <p>Hero description text that uses body typography</p>
      </div>
      <div class="entry-actions">
        <a href="#" class="ct-button">Call to Action</a>
      </div>
    </div>
  </div>
</section>
```

### Team Section Structure

```html
<section class="team-section">
  <div class="ct-container-narrow">
    <h2 class="ct-module-title">Our Team</h2>
    <div class="entries">
      <div class="entry-card">
        <div class="ct-media-container">
          <img src="..." alt="Team Member">
        </div>
        <div class="card-content">
          <h3 class="entry-title">John Doe</h3>
          <div class="entry-meta">Developer</div>
          <div class="entry-summary">
            <p>Brief bio description using body text styling.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
```

### Feature Grid Structure

```html
<section class="features-section alignwide">
  <div class="ct-container">
    <h2 class="ct-module-title">Features</h2>
    <div class="entries">
      <div class="entry-card">
        <div class="ct-media-container">
          <img src="..." alt="Feature">
        </div>
        <div class="card-content">
          <h3 class="entry-title">Feature Title</h3>
          <div class="entry-content">
            <p>Feature description using standard content styling.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
```

### Form Structure

```html
<form class="contact-form">
  <div class="form-group">
    <label for="name">Name</label>
    <input type="text" id="name" name="name">
  </div>
  <div class="form-group">
    <label for="email">Email</label>
    <input type="email" id="email" name="email">
  </div>
  <div class="form-group">
    <label for="message">Message</label>
    <textarea id="message" name="message"></textarea>
  </div>
  <button type="submit" class="ct-button">Send Message</button>
</form>
```

## Responsive Patterns

### Mobile-First Approach

```css
/* Base mobile styles */
.entries {
  grid-template-columns: repeat(1, minmax(0, 1fr));
}

/* Tablet styles */
@media (min-width: 690px) {
  .entries {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

/* Desktop styles */
@media (min-width: 1000px) {
  .entries {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
}
```

### Content Spacing Adjustments

```css
/* Reduce spacing on mobile */
@media (max-width: 689.98px) {
  :root {
    --theme-content-vertical-spacing: 50px;
    --theme-container-edge-spacing: 88vw;
  }
  
  .card-content {
    --card-element-spacing: 25px;
  }
}
```

## Best Practices for Component Elements

### 1. Use Semantic HTML Structure
```html
<!-- Good: Semantic structure -->
<section class="component-name">
  <div class="ct-container">
    <h2 class="ct-module-title">Section Title</h2>
    <div class="entries">
      <article class="entry-card">
        <h3 class="entry-title">Item Title</h3>
        <div class="entry-content">Content</div>
      </article>
    </div>
  </div>
</section>
```

### 2. Follow Typography Hierarchy
```css
.hero-title {
  /* Use h1 variables for consistency */
  font-weight: var(--theme-font-weight, 700);
  font-size: var(--theme-font-size, 40px);
  line-height: var(--theme-line-height, 1.5);
  color: var(--theme-headings-color);
}
```

### 3. Leverage Container System
```css
.custom-section {
  padding: var(--theme-content-vertical-spacing) 0;
}

.custom-section .ct-container {
  /* Inherits max-width and responsive behavior */
}
```

### 4. Maintain Content Spacing
```css
.custom-content > * + * {
  margin-top: var(--theme-content-spacing);
}
```

### 5. Use Blocksy's Form Patterns
```css
.custom-form input,
.custom-form textarea {
  height: var(--theme-form-field-height);
  border-radius: var(--theme-form-field-border-radius);
  border-color: var(--theme-form-field-border-initial-color);
}
```

## Integration Benefits

1. **Consistent Typography** - Headings, body text, and meta text follow Blocksy's hierarchy
2. **Responsive Layout** - Container system adapts to all screen sizes  
3. **Theme Compatibility** - Variables automatically adapt to theme customizations
4. **Accessibility** - Proper semantic structure and focus states
5. **Performance** - Leverages existing CSS instead of adding duplicate styles

These element patterns ensure your page builder components feel native to Blocksy while maintaining flexibility for custom design requirements.