/**
 * Team Section Script
 * Handles animations and interactions for team section
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize team sections
    const teamSections = document.querySelectorAll('.layout-team[data-animate="team"]');
    
    if (teamSections.length === 0) return;
    
    // Intersection Observer for scroll animations
    const observerOptions = {
        root: null,
        rootMargin: '0px 0px -10% 0px',
        threshold: 0.1
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const section = entry.target;
                animateTeamSection(section);
                observer.unobserve(section);
            }
        });
    }, observerOptions);
    
    // Observe all team sections
    teamSections.forEach(section => {
        observer.observe(section);
    });
    
    /**
     * Animate team section elements
     * @param {Element} section 
     */
    function animateTeamSection(section) {
        section.classList.add('animate-in');
        
        // Animate header first
        const header = section.querySelector('[data-animate-item="header"]');
        if (header) {
            setTimeout(() => {
                header.style.opacity = '1';
                header.style.transform = 'translateY(0)';
            }, 100);
        }
        
        // Animate team members with staggered delay
        const members = section.querySelectorAll('[data-animate-item="member"]');
        members.forEach((member, index) => {
            const delay = member.dataset.delay ? parseInt(member.dataset.delay) : (index * 150);
            
            setTimeout(() => {
                member.style.opacity = '1';
                member.style.transform = 'translateY(0)';
            }, 300 + delay);
        });
    }
    
    // Add hover effects for member photos
    const memberPhotos = document.querySelectorAll('.team-member .member-photo img');
    memberPhotos.forEach(photo => {
        photo.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05)';
            this.style.transition = 'transform 0.3s ease';
        });
        
        photo.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
    
    // Email click tracking (if analytics is available)
    const emailLinks = document.querySelectorAll('.member-email');
    emailLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const memberName = this.closest('.team-member').querySelector('.member-name')?.textContent || 'Unknown';
            
            // Log to console for debugging
            console.log('Team member email clicked:', memberName);
            
            // If Google Analytics is available
            if (typeof gtag !== 'undefined') {
                gtag('event', 'team_contact', {
                    'member_name': memberName,
                    'contact_method': 'email'
                });
            }
        });
    });
    
    // LinkedIn click tracking (if analytics is available)
    const linkedinLinks = document.querySelectorAll('.member-linkedin');
    linkedinLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const memberName = this.closest('.team-member').querySelector('.member-name')?.textContent || 'Unknown';
            
            // Log to console for debugging
            console.log('Team member LinkedIn clicked:', memberName);
            
            // If Google Analytics is available
            if (typeof gtag !== 'undefined') {
                gtag('event', 'team_contact', {
                    'member_name': memberName,
                    'contact_method': 'linkedin'
                });
            }
        });
    });
    
});