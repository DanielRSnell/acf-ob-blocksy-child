<?php
/**
 * Hero Layout Render Template.
 *
 * @array   $layout      Layout settings (without values)
 * @array   $field       Flexible content field settings
 * @bool    $is_preview  True in Administration
 */

$promo_text = get_sub_field('promo_text');
$title = get_sub_field('title');
$subheader = get_sub_field('subheader');
$buttons = get_sub_field('buttons');
$image = get_sub_field('image');
?>
<div class="layout-hero <?php echo ($is_preview) ? 'is-preview' : ''; ?>">
    <div class="tailwind">
        <?php if ($image && has_flexible_media($image)): 
            $image_url = get_flexible_media_url($image);
        ?>
            <link rel="preload" as="image" href="<?php echo esc_url($image_url); ?>"/>
        <?php endif; ?>
        
        <section class="py-32">
            <div class="container">
                <div class="grid items-center gap-8 lg:grid-cols-2">
                    <div class="flex flex-col items-center text-center lg:items-start lg:text-left">
                        <?php if ($promo_text): ?>
                            <span data-slot="badge" class="inline-flex items-center justify-center rounded-md border px-2 py-0.5 text-xs font-medium w-fit whitespace-nowrap shrink-0 [&>svg]:size-3 gap-1 [&>svg]:pointer-events-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive transition-[color,box-shadow] overflow-hidden text-foreground [a&]:hover:bg-accent [a&]:hover:text-accent-foreground">
                                ✨ <?php echo esc_html($promo_text); ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-right ml-2 size-4" aria-hidden="true">
                                    <path d="M7 7h10v10"></path>
                                    <path d="M7 17 17 7"></path>
                                </svg>
                            </span>
                        <?php endif; ?>
                        
                        <?php if ($title): ?>
                            <h1 class="my-6 text-pretty text-4xl font-bold lg:text-6xl"><?php echo esc_html($title); ?></h1>
                        <?php endif; ?>
                        
                        <?php if ($subheader): ?>
                            <p class="text-muted-foreground mb-8 max-w-xl lg:text-xl"><?php echo esc_html($subheader); ?></p>
                        <?php endif; ?>
                        
                        <?php if ($buttons && have_rows('buttons')): ?>
                            <div class="flex w-full flex-col justify-center gap-2 sm:flex-row lg:justify-start">
                                <?php while (have_rows('buttons')): the_row(); 
                                    $button_text = get_sub_field('text');
                                    $button_link = get_sub_field('link');
                                    if ($button_text && $button_link):
                                ?>
                                    <a href="<?php echo esc_url($button_link); ?>" data-slot="button" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg:not([class*='size-'])]:size-4 shrink-0 [&_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive bg-primary text-primary-foreground shadow-xs hover:bg-primary/90 h-9 px-4 py-2 has-[>svg]:px-3 w-full sm:w-auto">
                                        <?php echo esc_html($button_text); ?>
                                    </a>
                                <?php 
                                    endif;
                                endwhile; 
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($image && has_flexible_media($image)): 
                        $image_attrs = get_flexible_media_attributes($image);
                    ?>
                        <img src="<?php echo esc_url($image_attrs['url']); ?>" 
                             alt="<?php echo esc_attr($image_attrs['alt'] ?: 'Hero section image'); ?>" 
                             class="max-h-96 w-full rounded-md object-cover"/>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </div>
</div>