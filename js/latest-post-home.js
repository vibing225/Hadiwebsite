document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('latest-post-container');
    if (!container) return;

    fetch('api/posts.php')
        .then(response => response.json())
        .then(data => {
            if (!data.success || !data.posts || data.posts.length === 0) {
                return;
            }

            const latest = data.posts[0];
            let imagePath = 'images/article1.jpg';

            if (latest.featured_image) {
                imagePath = latest.featured_image.startsWith('/')
                    ? latest.featured_image.substring(1)
                    : latest.featured_image;
            }

            const textPreview = latest.excerpt
                ? latest.excerpt
                : (latest.content || '').substring(0, 170) + '...';

            container.innerHTML = `
                <div class="card border-0 shadow-lg">
                    <div class="row g-0 align-items-center">
                        <div class="col-md-4">
                            <img src="${imagePath}"
                                 class="img-fluid h-100 w-100 rounded-start"
                                 style="object-fit: cover; min-height: 260px;"
                                 alt="${latest.title}"
                                 onerror="this.src='images/article1.jpg'">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body p-4">
                                <small class="text-muted">${latest.date}</small>
                                <h3 class="card-title mt-2 mb-3">${latest.title}</h3>
                                <p class="card-text text-muted mb-4">${textPreview}</p>
                                <a href="actualites.html" class="btn btn-primary">
                                    Voir toutes les actualites
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        })
        .catch(error => {
            console.error('Erreur chargement derniere publication:', error);
        });
});
