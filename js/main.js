// Main JavaScript for Hadiatou Kaba Showcase Website

// DOM Ready Function
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all components
    initNavbar();
    initScrollAnimations();
    initCounterAnimation();
    initGalleryFilter();
    initLightbox();
    initFormValidation();
    initCarousel();
    initVideoBackground();
    
    // Add any additional initializations here
    console.log('Hadiatou Kaba Website Initialized');
});

// Navbar Scroll Effect
function initNavbar() {
    const navbar = document.querySelector('.navbar');
    
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }
}

// Scroll Animations with Intersection Observer
function initScrollAnimations() {
    // Check if user prefers reduced motion
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    
    // For mobile devices, use a simpler observer
    const isMobile = /Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
    
    // Fallback for older browsers
    if (!window.IntersectionObserver) {
        // Simply show all animated elements for older browsers
        document.querySelectorAll('.animate-fade-in, .animate-slide-up, .animate-slide-down, .scroll-reveal')
            .forEach(el => el.classList.add('visible'));
        return;
    }
    
    const observerOptions = {
        root: null,
        rootMargin: isMobile ? '0px' : '0px',
        threshold: isMobile ? 0.1 : 0.2
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Add slight delay for mobile to improve performance
                if (isMobile && !prefersReducedMotion) {
                    setTimeout(() => {
                        entry.target.classList.add('visible');
                    }, 50);
                } else {
                    entry.target.classList.add('visible');
                }
                observer.unobserve(entry.target); // Stop observing after animation
            }
        });
    }, observerOptions);
    
    // Observe all elements with animation classes
    document.querySelectorAll('.animate-fade-in, .animate-slide-up, .animate-slide-down, .scroll-reveal')
        .forEach(el => observer.observe(el));
}

// Counter Animation for Stats
function initCounterAnimation() {
    const statNumbers = document.querySelectorAll('.stat-number[data-target]');
    
    const animateValue = (element, start, end, duration) => {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            element.textContent = value;
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    };
    
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                const targetValue = parseInt(element.getAttribute('data-target'));
                animateValue(element, 0, targetValue, 2000);
                counterObserver.unobserve(element);
            }
        });
    }, { threshold: 0.5 });
    
    statNumbers.forEach(num => counterObserver.observe(num));
}

// Gallery Filtering
function initGalleryFilter() {
    const filterContainer = document.querySelector('.filters');
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    if (filterContainer && galleryItems.length > 0) {
        filterContainer.addEventListener('click', (e) => {
            if (e.target.classList.contains('filter-btn')) {
                // Remove active class from all buttons
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                
                // Add active class to clicked button
                e.target.classList.add('active');
                
                // Get filter category
                const filterValue = e.target.getAttribute('data-filter');
                
                // Show/hide gallery items based on filter
                galleryItems.forEach(item => {
                    if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.style.opacity = '1';
                        }, 50);
                    } else {
                        item.style.opacity = '0';
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 300);
                    }
                });
            }
        });
    }
}

// Lightbox Functionality
function initLightbox() {
    const galleryPhotos = document.querySelectorAll('.gallery-photo');
    let currentImageIndex = 0;
    const images = [];
    
    // Collect all gallery images
    galleryPhotos.forEach(photo => {
        const img = photo.querySelector('img');
        if (img) {
            images.push({
                src: img.src,
                alt: img.alt
            });
            
            // Add click event to open lightbox
            photo.addEventListener('click', () => {
                openLightbox(images, Array.from(galleryPhotos).indexOf(photo));
            });
        }
    });
    
    function openLightbox(imageArray, startIndex) {
        currentImageIndex = startIndex;
        
        // Create lightbox elements
        const lightbox = document.createElement('div');
        lightbox.className = 'lightbox';
        lightbox.innerHTML = `
            <div class="lightbox-overlay"></div>
            <div class="lightbox-content">
                <button class="lightbox-close">&times;</button>
                <button class="lightbox-prev">&#10094;</button>
                <img src="${imageArray[startIndex].src}" alt="${imageArray[startIndex].alt}" class="lightbox-image">
                <button class="lightbox-next">&#10095;</button>
                <div class="lightbox-counter">${startIndex + 1} / ${imageArray.length}</div>
            </div>
        `;
        
        // Add to body
        document.body.appendChild(lightbox);
        document.body.style.overflow = 'hidden'; // Prevent scrolling
        
        // Add animation class
        setTimeout(() => {
            lightbox.classList.add('lightbox-open');
        }, 10);
        
        // Event listeners
        const closeBtn = lightbox.querySelector('.lightbox-close');
        const prevBtn = lightbox.querySelector('.lightbox-prev');
        const nextBtn = lightbox.querySelector('.lightbox-next');
        const overlay = lightbox.querySelector('.lightbox-overlay');
        
        const closeLightbox = () => {
            lightbox.classList.remove('lightbox-open');
            setTimeout(() => {
                document.body.removeChild(lightbox);
                document.body.style.overflow = ''; // Restore scrolling
            }, 300);
        };
        
        // Close on escape key or overlay click
        closeBtn.addEventListener('click', closeLightbox);
        overlay.addEventListener('click', closeLightbox);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeLightbox();
        });
        
        // Navigation for prev/next
        prevBtn.addEventListener('click', () => {
            currentImageIndex = (currentImageIndex - 1 + imageArray.length) % imageArray.length;
            updateLightboxImage(imageArray[currentImageIndex]);
        });
        
        nextBtn.addEventListener('click', () => {
            currentImageIndex = (currentImageIndex + 1) % imageArray.length;
            updateLightboxImage(imageArray[currentImageIndex]);
        });
        
        // Touch swipe support for mobile
        let startX = 0;
        let endX = 0;
        
        const lightboxContent = lightbox.querySelector('.lightbox-content');
        
        lightboxContent.addEventListener('touchstart', (e) => {
            startX = e.changedTouches[0].screenX;
        }, { passive: true });
        
        lightboxContent.addEventListener('touchend', (e) => {
            endX = e.changedTouches[0].screenX;
            handleSwipe();
        }, { passive: true });
        
        function handleSwipe() {
            const swipeThreshold = 50; // Minimum distance for swipe
            
            if (startX - endX > swipeThreshold) {
                // Swipe left - next image
                nextBtn.click();
            } else if (endX - startX > swipeThreshold) {
                // Swipe right - previous image
                prevBtn.click();
            }
        }
        
        // Keyboard navigation (desktop)
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') prevBtn.click();
            if (e.key === 'ArrowRight') nextBtn.click();
        });
        
        function updateLightboxImage(imageData) {
            const img = lightbox.querySelector('.lightbox-image');
            img.style.opacity = '0';
            setTimeout(() => {
                img.src = imageData.src;
                img.alt = imageData.alt;
                lightbox.querySelector('.lightbox-counter').textContent = `${currentImageIndex + 1} / ${imageArray.length}`;
                img.style.opacity = '1';
            }, 150);
        }
    }
}

// Form Validation
function initFormValidation() {
    const contactForm = document.querySelector('.contact-form');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form fields
            const name = contactForm.querySelector('#name');
            const email = contactForm.querySelector('#email');
            const message = contactForm.querySelector('#message');
            
            // Simple validation
            let isValid = true;
            
            if (!name.value.trim()) {
                name.classList.add('is-invalid');
                isValid = false;
            } else {
                name.classList.remove('is-invalid');
            }
            
            if (!email.value.trim() || !isValidEmail(email.value)) {
                email.classList.add('is-invalid');
                isValid = false;
            } else {
                email.classList.remove('is-invalid');
            }
            
            if (!message.value.trim()) {
                message.classList.add('is-invalid');
                isValid = false;
            } else {
                message.classList.remove('is-invalid');
            }
            
            // If valid, submit form (in a real application, you would send the data to a server)
            if (isValid) {
                // Show success message
                alert('Merci pour votre message! Je vous répondrai dès que possible.');
                contactForm.reset();
            }
        });
        
        // Real-time validation
        const inputs = contactForm.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value.trim()) {
                    this.classList.remove('is-invalid');
                }
            });
        });
    }
}

// Email validation helper
function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Carousel Initialization
function initCarousel() {
    // Bootstrap carousels are automatically initialized
    // But we can add custom behavior if needed
    
    const carousels = document.querySelectorAll('.carousel');
    carousels.forEach(carousel => {
        carousel.addEventListener('slide.bs.carousel', function () {
            // Add any custom behavior when slide changes
        });
    });
}

// Utility Functions
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Mobile Menu Toggle (if needed)
function initMobileMenu() {
    const navbarToggle = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');
    
    if (navbarToggle && navbarCollapse) {
        navbarToggle.addEventListener('click', function() {
            navbarCollapse.classList.toggle('show');
        });
    }
}

// Video Background Initialization
function initVideoBackground() {
    const heroSection = document.querySelector('.hero-section');
    const video = heroSection.querySelector('.hero-video');
    
    if (video) {
        console.log('Video element found, attempting to initialize');
        
        // Log video properties for debugging
        console.log('Video src:', video.src);
        console.log('Video currentSrc:', video.currentSrc);
        console.log('Video networkState:', video.networkState);
        console.log('Video readyState:', video.readyState);
        
        // Check if video can play
        video.addEventListener('loadeddata', function() {
            // Video loaded successfully
            console.log('Hero video loaded successfully');
            console.log('Video networkState after load:', video.networkState);
            console.log('Video readyState after load:', video.readyState);
        });
        
        // Handle video errors
        video.addEventListener('error', function(e) {
            console.log('Hero video failed to load, using fallback image');
            console.log('Error event:', e);
            console.log('Video error code:', video.error ? video.error.code : 'No error object');
            // Add fallback class to use image background
            video.classList.add('fallback');
        });
        
        // Wait for metadata to load before playing
        video.addEventListener('loadedmetadata', function() {
            console.log('Video metadata loaded');
            console.log('Video duration:', video.duration);
            console.log('Video videoWidth:', video.videoWidth);
            console.log('Video videoHeight:', video.videoHeight);
            
            // Play the video
            video.play().then(function() {
                console.log('Video autoplay successful');
            }).catch(function(error) {
                console.log('Autoplay failed:', error);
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
            console.log('Timeout reached, checking video state');
            console.log('Video readyState:', video.readyState);
            console.log('Video networkState:', video.networkState);
            
            if (video.readyState < 2) { // HAVE_CURRENT_DATA
                console.log('Video taking too long to load, using fallback');
                video.classList.add('fallback');
            }
        }, 3000); // 3 second timeout
        
        // Also try to play immediately in case metadata is already loaded
        video.play().then(function() {
            console.log('Immediate video play successful');
        }).catch(function(error) {
            if (error.name === 'NotAllowedError') {
                // Autoplay prevented by browser, use fallback
                console.log('Autoplay not allowed, using fallback image');
                video.classList.add('fallback');
            } else {
                // Other error, still try to play when metadata loads
                console.log('Initial play failed:', error);
            }
        });
    } else {
        console.log('No video element found in hero section');
    }
}

// Video Lightbox Functionality
function initVideoLightbox() {
    const videoCards = document.querySelectorAll('.local-videos-section .video-card');
    const lightbox = document.getElementById('videoLightbox');
    const lightboxVideo = document.getElementById('lightboxVideo');
    const closeBtn = document.getElementById('closeLightbox');
    
    if (!lightbox || !lightboxVideo || !closeBtn) return;
    
    videoCards.forEach(card => {
        const videoElement = card.querySelector('video');
        const playButton = card.querySelector('.play-button') || videoElement;
        
        if (videoElement) {
            // Add click event to the entire card
            card.addEventListener('click', function(e) {
                // Don't trigger if clicking on links or buttons within the card
                if (e.target.tagName === 'A' || e.target.tagName === 'BUTTON') return;
                
                const source = videoElement.querySelector('source');
                if (source) {
                    lightboxVideo.src = source.src;
                    lightboxVideo.load();
                    lightbox.classList.add('active');
                    document.body.style.overflow = 'hidden';
                }
            });
        }
    });
    
    // Close lightbox
    closeBtn.addEventListener('click', function() {
        lightbox.classList.remove('active');
        lightboxVideo.pause();
        document.body.style.overflow = '';
    });
    
    // Close when clicking outside the video
    lightbox.addEventListener('click', function(e) {
        if (e.target === lightbox) {
            lightbox.classList.remove('active');
            lightboxVideo.pause();
            document.body.style.overflow = '';
        }
    });
    
    // Close with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && lightbox.classList.contains('active')) {
            lightbox.classList.remove('active');
            lightboxVideo.pause();
            document.body.style.overflow = '';
        }
    });
}

// Export functions that might be needed globally
window.initScrollAnimations = initScrollAnimations;
window.initCounterAnimation = initCounterAnimation;
window.initVideoLightbox = initVideoLightbox;