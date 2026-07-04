// Dynamic Carousel Gallery Loader

function loadCarouselImages() {
    console.log('[Carousel] Loading carousel images...');
    
    const apiUrl = typeof APP_CONFIG !== 'undefined' 
        ? APP_CONFIG.apiPath + '/carousel.php' 
        : '/Miss/api/carousel.php';
    
    console.log('[Carousel] API URL:', apiUrl);
    console.log('[Carousel] APP_CONFIG:', typeof APP_CONFIG !== 'undefined' ? APP_CONFIG : 'undefined');
    
    fetch(apiUrl)
        .then(response => {
            console.log('[Carousel] Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('[Carousel] API Response:', data);
            
            if (data.success && data.data && data.data.length > 0) {
                // Update gallery carousel in actualites.html
                updateGalleryCarousel(data.data);
                // Update personal gallery in about.html
                updatePersonalGallery(data.data);
            } else {
                console.log('[Carousel] No carousel images found');
            }
        })
        .catch(error => {
            console.error('[Carousel] Error loading carousel images:', error);
        });
}

function updateGalleryCarousel(images) {
    const carouselInner = document.querySelector('#galleryCarousel .carousel-inner');
    const carouselIndicators = document.querySelector('#galleryCarousel .carousel-indicators');
    
    if (!carouselInner || !carouselIndicators) {
        return;
    }
    
    // Clear existing content
    carouselInner.innerHTML = '';
    carouselIndicators.innerHTML = '';
    
    images.forEach((image, index) => {
        // Create carousel item
        const item = document.createElement('div');
        item.className = index === 0 ? 'carousel-item active' : 'carousel-item';
        
        const img = document.createElement('img');
        img.src = image.image_url;
        img.className = 'd-block w-100';
        img.alt = image.caption || 'Galerie ' + (index + 1);
        
        const caption = document.createElement('div');
        caption.className = 'carousel-caption d-none d-md-block';
        
        if (image.caption) {
            const h5 = document.createElement('h5');
            h5.textContent = image.caption;
            caption.appendChild(h5);
        }
        
        item.appendChild(img);
        item.appendChild(caption);
        carouselInner.appendChild(item);
        
        // Create indicator
        const indicator = document.createElement('button');
        indicator.type = 'button';
        indicator.setAttribute('data-bs-target', '#galleryCarousel');
        indicator.setAttribute('data-bs-slide-to', index);
        if (index === 0) {
            indicator.className = 'active';
            indicator.setAttribute('aria-current', 'true');
        }
        indicator.setAttribute('aria-label', 'Slide ' + (index + 1));
        carouselIndicators.appendChild(indicator);
    });
}

function updatePersonalGallery(images) {
    const carouselInner = document.querySelector('#personalGallery .carousel-inner');
    const carouselIndicators = document.querySelector('#personalGallery .carousel-indicators');
    
    if (!carouselInner || !carouselIndicators) {
        return;
    }
    
    // Clear existing content
    carouselInner.innerHTML = '';
    carouselIndicators.innerHTML = '';
    
    images.forEach((image, index) => {
        // Create carousel item
        const item = document.createElement('div');
        item.className = index === 0 ? 'carousel-item active' : 'carousel-item';
        
        const img = document.createElement('img');
        img.src = image.image_url;
        img.className = 'd-block w-100';
        img.alt = image.caption || 'Photo ' + (index + 1);
        
        item.appendChild(img);
        carouselInner.appendChild(item);
        
        // Create indicator
        const indicator = document.createElement('button');
        indicator.type = 'button';
        indicator.setAttribute('data-bs-target', '#personalGallery');
        indicator.setAttribute('data-bs-slide-to', index);
        if (index === 0) {
            indicator.className = 'active';
        }
        carouselIndicators.appendChild(indicator);
    });
}

// Load carousel images when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', loadCarouselImages);
} else {
    loadCarouselImages();
}
