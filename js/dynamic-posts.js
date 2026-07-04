document.addEventListener('DOMContentLoaded', function() {
    const postsContainer = document.getElementById('dynamic-posts-container');
    if (!postsContainer) return;
    
    // Use APP_CONFIG for dynamic API path
    const apiUrl = typeof APP_CONFIG !== 'undefined' 
        ? APP_CONFIG.apiPath + '/posts.php' 
        : '/api/posts.php';
    
    fetch(apiUrl)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.posts.length > 0) {
                postsContainer.innerHTML = '';
                data.posts.forEach(post => {
                    // Process image path
                    let imagePath = 'images/article1.jpg'; // default fallback
                    if (post.featured_image) {
                        // Remove leading slash if present
                        imagePath = post.featured_image.startsWith('/') ? 
                                   post.featured_image.substring(1) : 
                                   post.featured_image;
                    }
                    
                    const postElement = document.createElement('div');
                    postElement.className = 'col-md-6 col-lg-4 mb-4';
                    postElement.innerHTML = `
                        <div class="card h-100">
                            <img src="${imagePath}" 
                                 class="card-img-top" 
                                 alt="${post.title}" 
                                 style="height: 200px; object-fit: cover;"
                                 onerror="this.src='images/article1.jpg'">
                            <div class="card-body">
                                <h4 class="card-title">${post.title}</h4>
                                <p class="card-text">${post.excerpt || post.content.substring(0, 120) + '...'}</p>
                                <div class="mt-2">
                                    <small class="text-muted">${post.date}</small>
                                </div>
                            </div>
                        </div>
                    `;
                    postsContainer.appendChild(postElement);
                });
            }
        })
        .catch(error => console.error('Error:', error));
});