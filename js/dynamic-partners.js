// Dynamic Partners Slider - Continuous sliding animation

console.log('[Partners] Script loaded');

function loadPartners() {
    console.log('[Partners] loadPartners() called');
    
    const sliderContainer = document.getElementById('partners-slider');
    
    if (!sliderContainer) {
        console.error('[Partners] partners-slider container not found in DOM');
        return;
    }
    
    console.log('[Partners] Loading partners from API...');
    
    // Use APP_CONFIG for dynamic API path
    const apiUrl = typeof APP_CONFIG !== 'undefined' 
        ? APP_CONFIG.apiPath + '/partners.php' 
        : '/api/partners.php';
    
    fetch(apiUrl)
        .then(response => {
            if (!response.ok) {
                throw new Error('API returned status ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            console.log('[Partners] API Response:', data);
            
            if (data.success && data.data && data.data.length > 0) {
                console.log('[Partners] Creating slider with', data.data.length, 'partners');
                createPartnersSlider(data.data);
            } else {
                console.log('[Partners] No partners found in API response');
                hidePartnersSection();
            }
        })
        .catch(error => {
            console.error('[Partners] Error loading partners:', error);
            hidePartnersSection();
        });
}

function createPartnersSlider(partners) {
    const sliderContainer = document.getElementById('partners-slider');
    
    if (!sliderContainer) {
        console.error('[Partners] Slider container not found');
        return;
    }
    
    console.log('[Partners] Building HTML for', partners.length, 'partners');
    
    // Create individual partner items
    let partnerHTML = '';
    
    partners.forEach((partner) => {
        const logo = partner.logo_url || partner.logo;
        const html = `
            <div class="partner-item">
                <div class="partner-content">
                    <img src="${logo}" alt="${partner.name}" class="partner-logo">
                    <div class="partner-name">${partner.name}</div>
                </div>
            </div>
        `;
        partnerHTML += html;
    });
    
    // Add partners multiple times for seamless loop
    const fullHTML = partnerHTML + partnerHTML + partnerHTML;
    
    console.log('[Partners] Setting innerHTML');
    sliderContainer.innerHTML = fullHTML;
    
    // Calculate animation duration based on number of partners
    const animationDuration = (partners.length * 5) + 's'; // 5 seconds per partner
    sliderContainer.style.setProperty('--animation-duration', animationDuration);
    
    console.log('[Partners] Animation duration set to:', animationDuration);
    console.log('[Partners] Slider created successfully!');
}

function hidePartnersSection() {
    const section = document.querySelector('.partners-section');
    if (section) {
        console.log('[Partners] Hiding partners section');
        section.style.display = 'none';
    }
}

// Execute immediately when script loads
console.log('[Partners] Scheduling loadPartners()');
loadPartners();

// Also bind to DOMContentLoaded as fallback
document.addEventListener('DOMContentLoaded', loadPartners);
            item.classList.add('active');
        }
        
        // Create row for partners in this slide
        const row = document.createElement('div');
        row.classList.add('row', 'g-4', 'justify-content-center', 'py-4');
        
        // Get partners for this slide
        const startIdx = slide * partnersPerSlide;
        const endIdx = Math.min(startIdx + partnersPerSlide, partners.length);
        
        for (let i = startIdx; i < endIdx; i++) {
            const partner = partners[i];
            const col = document.createElement('div');
            col.classList.add('col-12', 'col-sm-6', 'col-md-4', 'd-flex', 'align-items-center', 'justify-content-center');
            
            // Create partner card
            const card = document.createElement('div');
            card.classList.add('partner-card', 'text-center', 'p-4', 'h-100');
            card.style.backgroundColor = '#fff';
            card.style.borderRadius = '10px';
            card.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
            card.style.transition = 'all 0.3s ease';
            
            // Partner logo or fallback
            const logoContainer = document.createElement('div');
            logoContainer.style.marginBottom = '1rem';
            logoContainer.style.minHeight = '100px';
            logoContainer.style.display = 'flex';
            logoContainer.style.alignItems = 'center';
            logoContainer.style.justifyContent = 'center';
            
            if (partner.logo_url) {
                const img = document.createElement('img');
                img.src = partner.logo_url;
                img.alt = partner.name;
                img.style.maxWidth = '100px';
                img.style.maxHeight = '80px';
                img.style.objectFit = 'contain';
                logoContainer.appendChild(img);
            } else {
                const placeholder = document.createElement('div');
                placeholder.style.width = '100px';
                placeholder.style.height = '80px';
                placeholder.style.backgroundColor = '#f0f0f0';
                placeholder.style.borderRadius = '5px';
                placeholder.style.display = 'flex';
                placeholder.style.alignItems = 'center';
                placeholder.style.justifyContent = 'center';
                placeholder.style.color = '#999';
                placeholder.textContent = 'Logo';
                logoContainer.appendChild(placeholder);
            }
            
            card.appendChild(logoContainer);
            
            // Partner name
            const name = document.createElement('h5');
            name.textContent = partner.name;
            name.style.color = '#E91E63';
            name.style.marginBottom = '0.5rem';
            name.style.fontSize = '1.1rem';
            name.style.fontWeight = '600';
            card.appendChild(name);
            
            // Partner website link if available
            if (partner.website) {
                const link = document.createElement('a');
                link.href = partner.website;
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                link.textContent = 'Visiter';
                link.style.color = '#E91E63';
                link.style.textDecoration = 'none';
                link.style.fontSize = '0.9rem';
                link.style.display = 'inline-block';
                link.style.marginTop = '0.5rem';
                link.style.transition = 'color 0.3s ease';
                link.onmouseover = function() { this.style.color = '#CE93D8'; };
                link.onmouseout = function() { this.style.color = '#E91E63'; };
                card.appendChild(link);
            }
            
            col.appendChild(card);
            row.appendChild(col);
        }
        
        item.appendChild(row);
        carouselInner.appendChild(item);
    }
    
    // Add hover effect to partner cards
    addPartnerCardHoverEffect();
}

function addPartnerCardHoverEffect() {
    const cards = document.querySelectorAll('.partner-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.boxShadow = '0 8px 25px rgba(233, 30, 99, 0.2)';
            this.style.transform = 'translateY(-5px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
            this.style.transform = 'translateY(0)';
        });
    });
}

function showNoPartnersMessage() {
    const carouselInner = document.getElementById('partners-carousel-inner');
    const indicatorsContainer = document.getElementById('partners-indicators');
    
    if (carouselInner) {
        carouselInner.innerHTML = `
            <div class="carousel-item active">
                <div class="text-center py-5">
                    <i class="fas fa-handshake" style="font-size: 4rem; color: #dee2e6;"></i>
                    <h5 class="mt-3 text-muted">Aucun partenaire</h5>
                    <p class="text-muted">Les partenaires seront bientôt ajoutés.</p>
                </div>
            </div>
        `;
    }
    
    if (indicatorsContainer) {
        indicatorsContainer.innerHTML = '';
    }
}
