<?php
/**
 * Team Layout Render Template.
 *
 * @array   $layout      Layout settings (without values)
 * @array   $field       Flexible content field settings
 * @bool    $is_preview  True in Administration
 */

$section_title = get_sub_field('section_title');
$section_subtitle = get_sub_field('section_subtitle');
$team_members = get_sub_field('team_members');
?>
<div class="layout-team team-1 <?php echo ($is_preview) ? 'is-preview' : ''; ?>" data-animate="team">
    <section class="team-section">
        <div class="container">
            
            <?php if ($section_title || $section_subtitle): ?>
                <div class="team-header" data-animate-item="header">
                    <?php if ($section_title): ?>
                        <h2 class="team-title"><?php echo esc_html($section_title); ?></h2>
                    <?php endif; ?>
                    
                    <?php if ($section_subtitle): ?>
                        <p class="team-subtitle"><?php echo esc_html($section_subtitle); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($team_members && have_rows('team_members')): ?>
                <div class="team-grid" data-animate-item="grid">
                    <?php 
                    $delay_counter = 0;
                    while (have_rows('team_members')): the_row(); 
                        $member_photo = get_sub_field('photo');
                        $member_name = get_sub_field('name');
                        $member_position = get_sub_field('position');
                        $member_bio = get_sub_field('bio');
                        $member_email = get_sub_field('email');
                        $member_linkedin = get_sub_field('linkedin');
                        $delay_counter++;
                    ?>
                        <div class="team-member" 
                             data-animate-item="member" 
                             data-delay="<?php echo $delay_counter * 150; ?>">
                            
                            <?php if ($member_photo): ?>
                                <div class="member-photo">
                                    <?php if (has_flexible_media($member_photo)): 
                                        $photo_attrs = get_flexible_media_attributes($member_photo);
                                    ?>
                                        <img src="<?php echo esc_url($photo_attrs['url']); ?>" 
                                             alt="<?php echo esc_attr($photo_attrs['alt'] ?: $member_name . ' photo'); ?>" />
                                    <?php else: ?>
                                        <div class="member-photo-placeholder">
                                            <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                                <circle cx="12" cy="7" r="4"/>
                                            </svg>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="member-info">
                                <?php if ($member_name): ?>
                                    <h3 class="member-name"><?php echo esc_html($member_name); ?></h3>
                                <?php endif; ?>
                                
                                <?php if ($member_position): ?>
                                    <p class="member-position"><?php echo esc_html($member_position); ?></p>
                                <?php endif; ?>
                                
                                <?php if ($member_bio): ?>
                                    <p class="member-bio"><?php echo esc_html($member_bio); ?></p>
                                <?php endif; ?>
                                
                                <?php if ($member_email || $member_linkedin): ?>
                                    <div class="member-contact">
                                        <?php if ($member_email): ?>
                                            <a href="mailto:<?php echo esc_attr($member_email); ?>" class="member-email" title="Email <?php echo esc_attr($member_name); ?>">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                                    <polyline points="22,6 12,13 2,6"/>
                                                </svg>
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php if ($member_linkedin): ?>
                                            <a href="<?php echo esc_url($member_linkedin); ?>" class="member-linkedin" target="_blank" rel="noopener" title="<?php echo esc_attr($member_name); ?> on LinkedIn">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/>
                                                    <rect width="4" height="12" x="2" y="9"/>
                                                    <circle cx="4" cy="4" r="2"/>
                                                </svg>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
            
        </div>
    </section>
</div>