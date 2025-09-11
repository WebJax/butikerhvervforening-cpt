// Frontend JavaScript for Profile Card Block
document.addEventListener('DOMContentLoaded', function() {
    // Function to adjust featured image dimensions
    function adjustFeaturedImages() {
        const profileCards = document.querySelectorAll('.bef-profile-card');
        
        profileCards.forEach(card => {
            const featuredImageContainer = card.querySelector('.bef-profile-card__featured-image');
            const featuredImage = featuredImageContainer?.querySelector('img');
            
            if (featuredImageContainer && featuredImage) {
                // Wait for image to load
                if (featuredImage.complete) {
                    adjustImageSize(card, featuredImageContainer, featuredImage);
                } else {
                    featuredImage.addEventListener('load', function() {
                        adjustImageSize(card, featuredImageContainer, featuredImage);
                    });
                }
            }
        });
    }
    
    function adjustImageSize(card, container, image) {
        const cardHeight = card.offsetHeight;
        const targetHeight = cardHeight * 0.3; // 30% of card height
        
        // Get original image dimensions
        const originalWidth = image.naturalWidth;
        const originalHeight = image.naturalHeight;
        
        if (originalHeight === 0) return; // Image not loaded yet
        
        // Calculate what width is needed to achieve target height
        const aspectRatio = originalWidth / originalHeight;
        const requiredWidth = targetHeight * aspectRatio;
        
        // Get container width
        const containerWidth = container.offsetWidth;

        // If required width is less than container width, we need to scale up
        if (requiredWidth < containerWidth) {
            // Calculate scale factor to make image fill height properly
            const scaleFactor = containerWidth / requiredWidth;
            const newHeight = targetHeight * scaleFactor;
            
            // Apply styles to ensure proper sizing
            image.style.width = containerWidth + 'px';
            image.style.height = newHeight + 'px';
            image.style.minWidth = '100%';
            image.style.objectFit = 'cover';
            image.style.objectPosition = 'center';
        } else {
            // Image is wide enough, use standard cover behavior
            image.style.width = 'auto';
            image.style.height = '100%';
            image.style.minWidth = '100%';
            image.style.objectFit = 'cover';
            image.style.objectPosition = 'center';
        }
        
        // Ensure container maintains 30% height
        container.style.height = '30%';
        container.style.minHeight = getMinHeight(card) + 'px';
    }
    
    function getMinHeight(card) {
        if (card.classList.contains('bef-profile-card--compact')) {
            return window.innerWidth <= 768 ? 80 : 90;
        } else if (card.classList.contains('bef-profile-card--detailed')) {
            return window.innerWidth <= 768 ? 120 : 150;
        } else {
            return window.innerWidth <= 768 ? 100 : 120;
        }
    }
    
    // Initial adjustment
    // adjustFeaturedImages();
    
    // Adjust on window resize
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        // resizeTimeout = setTimeout(adjustFeaturedImages, 250);
    });
    
    // Add click tracking for analytics if needed
    const profileCards = document.querySelectorAll('.bef-profile-card');
    
    profileCards.forEach(card => {
        const mainLink = card.querySelector('.bef-profile-card__link');
        const socialLinks = card.querySelectorAll('.bef-social-link');
        
        // Prevent main card link from interfering with social links
        socialLinks.forEach(socialLink => {
            socialLink.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });
        
        // Optional: Add keyboard navigation
        card.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                if (mainLink && e.target === card) {
                    e.preventDefault();
                    mainLink.click();
                }
            }
        });
    });
    
    // Optional: Add loading animation for dynamic content
    const lazyLoadCards = document.querySelectorAll('.bef-profile-card[data-lazy="true"]');
    
    if (lazyLoadCards.length > 0 && 'IntersectionObserver' in window) {
        const cardObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('bef-profile-card--loaded');
                    cardObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1
        });
        
        lazyLoadCards.forEach(card => {
            cardObserver.observe(card);
        });
    }
});
