<?php
$page_title = "Modifier un Article - Admin";
require_once '../../config/database.php';
require_once '../auth.php';

requireLogin();

// Get database connection
$database = new Database();
$db = $database->connect();

// Get post ID from URL
$postId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$postId) {
    header('Location: index.php');
    exit();
}

// Get the post
try {
    $stmt = $db->prepare("SELECT * FROM posts WHERE id = ?");
    $stmt->execute([$postId]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$post) {
        header('Location: index.php');
        exit();
    }
} catch (PDOException $e) {
    header('Location: index.php');
    exit();
}

// Get categories for dropdown
try {
    $stmt = $db->query("SELECT * FROM categories ORDER BY name");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $categories = [];
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $excerpt = trim($_POST['excerpt']);
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $status = $_POST['status'];
    
    // Handle image upload (if new image is uploaded)
    $featured_image = $post['featured_image']; // Keep existing image by default
    if (!empty($_FILES['featured_image']['name'])) {
        $target_dir = "../../uploads/posts/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        // Sanitize filename
        $file_extension = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        // Validate file extension
        if (!in_array($file_extension, $allowed_extensions)) {
            $error = 'Type de fichier non autorisé. Formats autorisés: JPG, PNG, GIF, WEBP';
        } else {
            // Validate file size (max 5MB)
            if ($_FILES['featured_image']['size'] > 5 * 1024 * 1024) {
                $error = 'Fichier trop volumineux. Maximum 5MB autorisé.';
            } else {
                // Validate file content by checking if it's a real image
                $check = getimagesize($_FILES['featured_image']['tmp_name']);
                if ($check === false) {
                    $error = 'Le fichier n\'est pas une image valide.';
                } else {
                    // Generate secure filename
                    $file_name = uniqid() . '_' . time() . '.' . $file_extension;
                    $target_file = $target_dir . $file_name;
                    
                    // Move uploaded file
                    if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $target_file)) {
                        // Delete old image if exists
                        if ($post['featured_image'] && file_exists('../../' . $post['featured_image'])) {
                            unlink('../../' . $post['featured_image']);
                        }
                        $featured_image = 'uploads/posts/' . $file_name;
                    } else {
                        $error = 'Erreur lors de l\'upload du fichier.';
                    }
                }
            }
        }
    }
    
    // Generate slug from title
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    
    // Validate required fields
    if (empty($title) || empty($content)) {
        $error = 'Le titre et le contenu sont obligatoires';
    } else {
        try {
            $stmt = $db->prepare("
                UPDATE posts 
                SET title = ?, slug = ?, content = ?, excerpt = ?, featured_image = ?, category_id = ?, status = ?
                WHERE id = ?
            ");
            $stmt->execute([$title, $slug, $content, $excerpt, $featured_image, $category_id, $status, $postId]);
            $success = 'Article mis à jour avec succès';
            
            // Refresh post data
            $stmt = $db->prepare("SELECT * FROM posts WHERE id = ?");
            $stmt->execute([$postId]);
            $post = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $error = 'Erreur lors de la mise à jour de l\'article: ' . $e->getMessage();
        }
    }
}

include '../includes/header.php';
?>

        <!-- Include sidebar -->
        <?php include '../includes/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h2><i class="fas fa-edit me-2" style="color: #E91E63;"></i>Modifier un Article</h2>
                <div>
                    <a href="index.php" class="btn btn-outline-primary me-2">
                        <i class="fas fa-arrow-left me-2"></i>Retour
                    </a>
                    <a href="index.php?delete=<?= $post['id'] ?>" class="btn btn-danger" 
                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">
                        <i class="fas fa-trash me-2"></i>Supprimer
                    </a>
                </div>
            </div>

            <div class="container-fluid">
                <!-- Messages -->
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i><?= $success ?>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i><?= $error ?>
                    </div>
                <?php endif; ?>

                <!-- Edit Post Form -->
                <div class="form-container">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-4">
                                    <label for="title" class="form-label fw-bold">Titre de l'article *</label>
                                    <input type="text" class="form-control" id="title" name="title" 
                                           value="<?= htmlspecialchars($post['title']) ?>" required>
                                </div>

                                <div class="mb-4">
                                    <label for="excerpt" class="form-label fw-bold">Extrait (résumé)</label>
                                    <textarea class="form-control" id="excerpt" name="excerpt" rows="3" 
                                              placeholder="Résumé de l'article..."><?= htmlspecialchars($post['excerpt']) ?></textarea>
                                </div>

                                <div class="mb-4">
                                    <label for="content" class="form-label fw-bold">Contenu *</label>
                                    <textarea class="form-control" id="content" name="content" rows="15" 
                                              placeholder="Contenu de l'article..." required><?= htmlspecialchars($post['content']) ?></textarea>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <?php if ($post['featured_image']): ?>
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-image me-2" style="color: #E91E63;"></i>Image Actuelle</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <img src="../../<?= htmlspecialchars($post['featured_image']) ?>" alt="Featured Image" class="existing-image" style="max-width: 100%; border-radius: 8px;">
                                    </div>
                                </div>
                                <?php endif; ?>
                                
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-image me-2" style="color: #E91E63;"></i>Changer Image</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="featured_image" class="form-label">Sélectionner une nouvelle image</label>
                                            <input type="file" class="form-control" id="featured_image" name="featured_image" accept="image/*">
                                            <div class="form-text">Formats acceptés: JPG, PNG, GIF, WEBP. Taille max: 5MB</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-cog me-2" style="color: #E91E63;"></i>Paramètres</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="category_id" class="form-label fw-bold">Catégorie</label>
                                            <select class="form-select" id="category_id" name="category_id">
                                                <option value="">Sélectionnez une catégorie</option>
                                                <?php foreach ($categories as $category): ?>
                                                    <option value="<?= $category['id'] ?>" <?= ($post['category_id'] == $category['id']) ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($category['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="status" class="form-label fw-bold">Statut</label>
                                            <select class="form-select" id="status" name="status">
                                                <option value="draft" <?= ($post['status'] == 'draft') ? 'selected' : '' ?>>Brouillon</option>
                                                <option value="published" <?= ($post['status'] == 'published') ? 'selected' : '' ?>>Publié</option>
                                                <option value="scheduled" <?= ($post['status'] == 'scheduled') ? 'selected' : '' ?>>Programmé</option>
                                            </select>
                                        </div>

                                        <hr>

                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-save me-2"></i>Mettre à jour l'article
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php include '../includes/footer.php'; ?>