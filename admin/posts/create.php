<?php
$page_title = "Créer un Article - Admin";
require_once '../../config/database.php';
require_once '../auth.php';

requireLogin();

// Get database connection
$database = new Database();
$db = $database->connect();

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
    $author_id = $_SESSION['user_id'];
    
    // Handle image upload with security checks
    $featured_image = '';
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
                INSERT INTO posts (title, slug, content, excerpt, featured_image, category_id, status, author_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$title, $slug, $content, $excerpt, $featured_image, $category_id, $status, $author_id]);
            $success = 'Article créé avec succès';
            // Clear form data
            $_POST = [];
        } catch (PDOException $e) {
            $error = 'Erreur lors de la création de l\'article: ' . $e->getMessage();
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
                <h2><i class="fas fa-file-alt me-2" style="color: #E91E63;"></i>Créer un Article</h2>
                <a href="index.php" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>Retour aux Articles
                </a>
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

                <!-- Create Post Form -->
                <div class="form-container">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-4">
                                    <label for="title" class="form-label fw-bold">Titre de l'article *</label>
                                    <input type="text" class="form-control" id="title" name="title" 
                                           value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required>
                                </div>

                                <div class="mb-4">
                                    <label for="excerpt" class="form-label fw-bold">Extrait (résumé)</label>
                                    <textarea class="form-control" id="excerpt" name="excerpt" rows="3" 
                                              placeholder="Résumé de l'article..."><?= htmlspecialchars($_POST['excerpt'] ?? '') ?></textarea>
                                </div>

                                <div class="mb-4">
                                    <label for="content" class="form-label fw-bold">Contenu *</label>
                                    <textarea class="form-control" id="content" name="content" rows="15" 
                                              placeholder="Contenu de l'article..." required><?= htmlspecialchars($_POST['content'] ?? '') ?></textarea>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-image me-2" style="color: #E91E63;"></i>Image de Couverture</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="featured_image" class="form-label">Sélectionner une image</label>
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
                                                    <option value="<?= $category['id'] ?>" <?= (($_POST['category_id'] ?? '') == $category['id']) ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($category['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="status" class="form-label fw-bold">Statut</label>
                                            <select class="form-select" id="status" name="status">
                                                <option value="draft" <?= (($_POST['status'] ?? 'draft') == 'draft') ? 'selected' : '' ?>>Brouillon</option>
                                                <option value="published" <?= (($_POST['status'] ?? 'draft') == 'published') ? 'selected' : '' ?>>Publié</option>
                                                <option value="scheduled" <?= (($_POST['status'] ?? 'draft') == 'scheduled') ? 'selected' : '' ?>>Programmé</option>
                                            </select>
                                        </div>

                                        <hr>

                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-save me-2"></i>Enregistrer l'article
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