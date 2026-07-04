<?php
$page_title = "Ajouter Image Carousel - Admin";
require_once '../../config/database.php';
require_once '../auth.php';

requireLogin();

if (!isAdmin()) {
    admin_redirect('partners/index.php');
    exit;
}

$database = new Database();
$db = $database->connect();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $caption = trim($_POST['caption'] ?? '');
    $display_order = intval($_POST['display_order'] ?? 0);
    
    // Handle image upload
    if (empty($_FILES['image']['name'])) {
        $error = 'Veuillez sélectionner une image.';
    } else {
        $file_name = $_FILES['image']['name'];
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_size = $_FILES['image']['size'];
        $file_error = $_FILES['image']['error'];
        
        // Check file type
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $file_type = $_FILES['image']['type'];
        
        if (!in_array($file_type, $allowed_types)) {
            $error = 'Type de fichier non autorisé. Utilisez JPG, PNG, GIF ou WebP.';
        } elseif ($file_error !== UPLOAD_ERR_OK) {
            $error = 'Erreur lors du téléchargement du fichier.';
        } elseif ($file_size > 5 * 1024 * 1024) {
            $error = 'Le fichier est trop volumineux. Maximum 5MB.';
        } else {
            $upload_dir = '../../uploads/carousel/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
            $new_file_name = 'carousel_' . time() . '_' . uniqid() . '.' . $file_ext;
            $file_path = $upload_dir . $new_file_name;
            
            if (move_uploaded_file($file_tmp, $file_path)) {
                $image_path = 'uploads/carousel/' . $new_file_name;
                
                try {
                    $stmt = $db->prepare("INSERT INTO carousel_images (image_path, caption, display_order, is_active) VALUES (?, ?, ?, 1)");
                    $stmt->execute([$image_path, $caption, $display_order]);
                    
                    $success = 'Image ajoutée avec succès.';
                    header('Location: index.php?added=1');
                    exit;
                } catch (PDOException $e) {
                    $error = 'Erreur lors de l\'enregistrement: ' . $e->getMessage();
                    // Delete the uploaded file if database insert failed
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                }
            } else {
                $error = 'Erreur lors du téléchargement du fichier.';
            }
        }
    }
}

include '../includes/header.php';
?>

        <!-- Include sidebar -->
        <?php include '../includes/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Ajouter une Image au Carousel</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="image" class="form-label">Image *</label>
                            <input type="file" class="form-control" id="image" name="image" required accept="image/*">
                            <div class="form-text">Formats acceptés: JPG, PNG, GIF, WebP (Max 5MB)</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="caption" class="form-label">Légende</label>
                            <input type="text" class="form-control" id="caption" name="caption" 
                                   value="<?php echo htmlspecialchars($_POST['caption'] ?? ''); ?>" 
                                   placeholder="Légende de l'image (optionnel)">
                        </div>
                        
                        <div class="mb-3">
                            <label for="display_order" class="form-label">Ordre d'affichage</label>
                            <input type="number" class="form-control" id="display_order" name="display_order" 
                                   value="<?php echo htmlspecialchars($_POST['display_order'] ?? 0); ?>" 
                                   min="0" placeholder="0 pour la fin">
                            <div class="form-text">Plus le nombre est petit, plus l'image apparaîtra tôt</div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                        <a href="index.php" class="btn btn-secondary">Annuler</a>
                    </form>
                </div>
            </div>
        </main>

<?php include '../includes/footer.php'; ?>
