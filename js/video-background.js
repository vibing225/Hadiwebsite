// Video Background Initialization for Magazine and About pages
function initPageVideoBackground() {
    const heroSections = document.querySelectorAll('.hero-section');
    
    heroSections.forEach(heroSection => {
        const video = heroSection.querySelector('.hero-video');
        
        if (video) {
            console.log('Video element found in', heroSection.className);
            
            // Log video properties for debugging
            console.log('Video src:', video.src);
            console.log('Video currentSrc:', video.currentSrc);
            console.log('Video networkState:', video.networkState);
            console.log('Video readyState:', video.readyState);
            
            // Check if video can play
            video.addEventListener('loadeddata', function() {
                // Video loaded successfully
                console.log('Hero video loaded successfully in', heroSection.className);
                console.log('Video networkState after load:', video.networkState);
                console.log('Video readyState after load:', video.readyState);
            });
            
            // Handle video errors
            video.addEventListener('error', function(e) {
                console.log('Hero video failed to load in', heroSection.className, ', using fallback image');
                console.log('Error event:', e);
                console.log('Video error code:', video.error ? video.error.code : 'No error object');
                // Add fallback class to use image background
                video.classList.add('fallback');
            });
            
            // Wait for metadata to load before playing
            video.addEventListener('loadedmetadata', function() {
                console.log('Video metadata loaded in', heroSection.className);
                console.log('Video duration:', video.duration);
                console.log('Video videoWidth:', video.videoWidth);
                console.log('Video videoHeight:', video.videoHeight);
                
                // Play the video
                video.play().then(function() {
                    console.log('Video autoplay successful in', heroSection.className);
                }).catch(function(error) {
                    console.log('Autoplay failed in', heroSection.className, ':', error);
                    // Add fallback class to use image background
                    video.classList.add('fallback');
                });
            });
            
            // Add is-loaded class when video is ready to play
            video.addEventListener('canplay', function() {
                video.classList.add('is-loaded');
            });
            
            // Set a timeout to add fallback if video doesn't load in reasonable time
            setTimeout(function() {
                console.log('Timeout reached in', heroSection.className, ', checking video state');
                console.log('Video readyState:', video.readyState);
                console.log('Video networkState:', video.networkState);
                
                if (video.readyState < 2) { // HAVE_CURRENT_DATA
                    console.log('Video taking too long to load in', heroSection.className, ', using fallback');
                    video.classList.add('fallback');
                }
            }, 3000); // 3 second timeout
            
            // Also try to play immediately in case metadata is already loaded
            video.play().then(function() {
                console.log('Immediate video play successful in', heroSection.className);
            }).catch(function(error) {
                if (error.name === 'NotAllowedError') {
                    // Autoplay prevented by browser, use fallback
                    console.log('Autoplay not allowed in', heroSection.className, ', using fallback image');
                    video.classList.add('fallback');
                } else {
                    // Other error, still try to play when metadata loads
                    console.log('Initial play failed in', heroSection.className, ':', error);
                }
            });
        } else {
            console.log('No video element found in', heroSection.className);
        }
    });
}

// Initialize video backgrounds when DOM is loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPageVideoBackground);
} else {
    // DOM is already loaded
    initPageVideoBackground();
}