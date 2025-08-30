<?php
/**
 * Hero Section (Product Showcase) Template
 * 
 * Displays a hero section with title, description, expert avatars, 
 * CTA button, and featured product cards in a grid layout.
 * 
 * Currently using static data for mockup purposes.
 * 
 * @array   $layout      Layout settings (without values)
 * @array   $field       Flexible content field settings
 * @bool    $is_preview  True in Administration
 */

// Include standardized component attributes helper
require_once get_stylesheet_directory() . '/src/page-builder/_includes/component-attributes.php';

// Static data structure matching the ACF fields for mockup
$base_url = get_stylesheet_directory_uri();
$placeholder_path = $base_url . '/src/assets/placeholders/';

// Static data that matches the field structure
$title = 'Exquisite design combined with functionalities';
$description = 'Pellentesque ullamcorper dignissim condimentum volutpat consequat mauris nunc lacinia quis.';
$expert_text = 'Contact with our expert';

$expert_avatars = [
    [
        'avatar' => [
            'media_type' => 'Relative Path',
            'path' => '/src/assets/placeholders/avatar-2.webp'
        ],
        'name' => 'John Smith'
    ],
    [
        'avatar' => [
            'media_type' => 'Relative Path', 
            'path' => '/src/assets/placeholders/avatar-2.webp'
        ],
        'name' => 'Sarah Johnson'
    ],
    [
        'avatar' => [
            'media_type' => 'Relative Path',
            'path' => '/src/assets/placeholders/avatar-2.webp'
        ],
        'name' => 'Mike Wilson'
    ]
];

$cta_button = [
    'text' => 'Shop Now',
    'url' => '#'
];

// Fixed product data - no repeater needed
$card1 = [
    'image' => [
        'media_type' => 'Relative Path',
        'path' => '/src/assets/placeholders/background.jpeg'
    ],
    'name' => 'Wooden Chair',
    'price' => '$199',
    'url' => '#'
];

$card2 = [
    'image' => [
        'media_type' => 'Relative Path', 
        'path' => '/src/assets/placeholders/background.jpeg'
    ],
    'name' => 'Pretium Elite',
    'price' => '$130',
    'url' => '#'
];

$card3 = [
    'image' => [
        'media_type' => 'Relative Path',
        'path' => '/src/assets/placeholders/background.jpeg'
    ],
    'name' => 'Modern Desk',
    'price' => '$299',
    'url' => '#',
    'badge' => '25% OFF'
];

$special_card = [
    'title' => '25% OFF',
    'subtitle' => 'Donec ac odio tempor dapibus.',
    'button_text' => 'Explore Now',
    'url' => '#'
];

// Simple helper function for static mockup
function get_static_media_url( $media_field ) {
    if ( ! is_array( $media_field ) ) {
        return false;
    }
    
    $media_type = $media_field['media_type'] ?? '';
    
    switch ( $media_type ) {
        case 'Relative Path':
            if ( isset( $media_field['path'] ) && ! empty( $media_field['path'] ) ) {
                return get_stylesheet_directory_uri() . $media_field['path'];
            }
            break;
        case 'External URL':
            return $media_field['url'] ?? '';
        case 'Media Select':
            return $media_field['image']['url'] ?? '';
    }
    
    return false;
}

?>

<section class="mx-auto ct-container">
    <div class="relative rounded-3xl bg-emerald-50/70 ring-1 ring-black/5 p-6 sm:p-8 lg:p-12 overflow-hidden">
        <!-- Subtle decorative blob -->
        <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-emerald-200/40 blur-3xl"></div>

        <div class="grid lg:grid-cols-12 gap-8 lg:gap-8 items-center w-full">
            <!-- Left: Copy + CTA -->
            <div class="lg:col-span-5 flex flex-col justify-center">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-tight text-netural-900">
                    Exquisite design combined with functionalities
                </h1>

                <span class="mt-5 text-base sm:text-lg leading-relaxed text-netural-600">
                    Pellentesque ullamcorper dignissim condimentum volutpat consequat mauris nunc lacinia quis.
                </span>

                <!-- Expert pill -->
                <div>
                    <div class="mt-6 sm:mt-8 inline-flex items-center gap-3 bg-neutral-50/50 backdrop-blur rounded-full px-3 py-2 sm:px-4 sm:py-3 ring-1 ring-black/5 shadow-sm">
                        <div class="flex -space-x-2">
                            <img class="h-8 w-8 sm:h-9 sm:w-9 rounded-full ring-2 ring-white object-cover" src="https://images.unsplash.com/photo-1544723795-3fb6469f5b39?q=80&amp;w=200&amp;auto=format&amp;fit=crop" alt="Expert 1">
                            <img class="h-8 w-8 sm:h-9 sm:w-9 rounded-full ring-2 ring-white object-cover" src="https://images.unsplash.com/photo-1527980965255-d3b416303d12?q=80&amp;w=200&amp;auto=format&amp;fit=crop" alt="Expert 2">
                            <img class="h-8 w-8 sm:h-9 sm:w-9 rounded-full ring-2 ring-white object-cover" src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&amp;w=200&amp;auto=format&amp;fit=crop" alt="Expert 3">
                        </div>
                        <div class="flex items-center gap-2 text-netural-800">
                            <?php echo get_lucide_icon('messages-square', '1.25rem', 'sm:w-5 sm:h-5'); ?>
                            <span class="text-sm sm:text-base font-medium">Contact with our expert</span>
                        </div>
                    </div>
                </div>

                <!-- Primary CTA -->
                <div class="mt-6 sm:mt-8">
                    <a href="#" class="inline-flex items-center gap-2 rounded-full bg-teal-900 text-white px-5 py-3 sm:px-6 sm:py-3.5 text-sm sm:text-base font-medium shadow-sm hover:bg-teal-800 transition-colors">
                        Shop Now
                        <?php echo get_lucide_icon('arrow-right', '1rem'); ?>
                    </a>
                </div>
            </div>

            <!-- Right: Cards Grid -->
            <div class="lg:col-span-7">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 lg:grid-rows-1 gap-5 sm:gap-6">
                    <!-- Large Photo Card -->
                    <article class="relative lg:col-span-3 lg:row-span-1 rounded-3xl overflow-hidden ring-1 ring-black/10 bg-netural-200 aspect-[4/5] sm:aspect-[4/5] lg:aspect-auto">
                        <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&amp;w=1600&amp;auto=format&amp;fit=crop" alt="Wooden lounge chair in a minimal interior" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
                        <!-- Modern Price badge -->
                        <div class="absolute top-4 left-4 sm:top-5 sm:left-5">
                            <div class="inline-flex items-center gap-3 rounded-2xl bg-neutral-50/90 backdrop-blur px-8 py-3 sm:px-9 sm:py-3.5">
                                <div class="flex flex-col">
                                    <span class="text-lg font-bold text-neutral-900">Wooden Chair</span>
                                    <div class="flex items-center gap-2">
                                        <span class="text-base font-medium text-neutral-900">$199</span>
                                        <span class="inline-flex items-center gap-1 text-xs font-medium text-emerald-700 bg-emerald-100/80 rounded-full px-2 py-1">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            In stock
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Arrow CTA -->
                        <button class="absolute bottom-4 right-4 sm:bottom-5 sm:right-5 h-12 w-12 sm:h-12 sm:w-12 rounded-full bg-white text-netural-900 grid place-items-center shadow-md ring-1 ring-black/5 hover:trannetural-x-0.5 hover:-trannetural-y-0.5 transition-transform">
                            <?php echo get_lucide_icon('arrow-right', '1.25rem'); ?>
                        </button>
                    </article>
                    <div class="relative lg:col-span-3 lg:row-span-1 gap-4 grid"
                    <!-- Product Card -->
                    <article class="relative lg:col-span-3 lg:row-span-1 rounded-3xl bg-sky-100 ring-1 ring-black/10 p-4 sm:p-5 flex flex-col overflow-hidden">
                        <div class="absolute top-4 left-4 sm:top-5 sm:left-5">
                            <div class="inline-flex items-center gap-3 rounded-2xl bg-neutral-50/90 backdrop-blur px-8 py-3 sm:px-9 sm:py-3.5">
                                <div class="flex flex-col">
                                    <span class="text-lg font-bold text-neutral-900">Pretium Elite</span>
                                    <div class="flex items-center gap-2">
                                        <span class="text-base font-medium text-neutral-900">$130</span>
                                        <span class="inline-flex items-center gap-1 text-xs font-medium text-emerald-700 bg-emerald-100/80 rounded-full px-2 py-1">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            In stock
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex-1 relative">
                            <img src="/wp-content/uploads/2025/08/product-12-removebg-preview.png" alt="Modern fabric chair" class="h-inherit w-full object-contain trannetural-y-2 sm:trannetural-y-1" loading="lazy">
                        </div>

                        <div class="absolute bottom-4 left-4 sm:bottom-5 sm:left-5">
                            <button class="h-12 w-12 rounded-full bg-white text-netural-900 grid place-items-center shadow-md ring-1 ring-black/5 hover:trannetural-x-0.5 hover:-trannetural-y-0.5 transition-transform">
                                <?php echo get_lucide_icon('arrow-right', '1.25rem'); ?>
                            </button>
                        </div>
                    </article>

                    <!-- Promo Card -->
                    <article class="relative lg:col-span-3 lg:row-span-auto rounded-3xl bg-teal-900 text-white ring-1 ring-black/10 px-6 py-8 sm:px-8 sm:py-10 flex flex-col justify-center">
                        <div class="max-w-xs">
                            <h3 class="text-xl sm:text-2xl font-semibold tracking-tight text-white">25% OFF</h3>
                            <span class="mt-2 text-sm sm:text-base text-emerald-100/90">
                                Donec ac odio tempor dapibus.
                            </span>
                        </div>
                        <div class="mt-5">
                            <a href="#" class="inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur px-5 py-3 text-sm font-medium text-white ring-1 ring-white/20 hover:bg-white/15 transition-colors">
                                Explore Now
                                <?php echo get_lucide_icon('arrow-right', '1rem'); ?>
                            </a>
                        </div>

                        <!-- Soft corner highlight -->
                        <div class="pointer-events-none absolute -bottom-10 -right-10 h-40 w-40 rounded-full bg-emerald-400/20 blur-2xl"></div>
                    </article>
                </div>
                </div>
            </div>
        </div>
    </div>
</section>