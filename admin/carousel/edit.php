<?php
$page_title = "Modifier Image Carousel - Admin";
require_once '../../config/database.php';
require_once '../auth.php';

requireLogin();

if (!isAdmin()) {
    admin_redirect('carousel/index.php');
    exit;
}

$database = new Database();
$db = $database->connect();

$id = intval($_GET['id'] ?? 0);

// Get image info
$stmt = $db->prepare("SELECT * FROM carousel_images WHERE id = ?");
$stmt->execute([$id]);
$image = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$image) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $caption = trim($_POST['caption'] ?? '');
    $display_order = intval($_POST['display_order'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Handle image upload if new image provided
    if (!empty($_FILES['image']['name'])) {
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
                // Delete old image file
                if ($image['image_path'] && file_exists('../../' . $image['image_path'])) {
                    unlink('../../' . $image['image_path']);
                }
                
                $image_path = 'uploads/carousel/' . $new_file_name;
                
                try {
                    $stmt = $db->prepare("UPDATE carousel_images SET image_path = ?, caption = ?, display_order = ?, is_active = ? WHERE id = ?");
                    $stmt->execute([$image_path, $caption, $display_order, $is_active, $id]);
                    
                    header('Location: index.php?updated=1');
                    exit;
                } catch (PDOException $e) {
                    $error = 'Erreur lors de la mise à jour: ' . $e->getMessage();
                    // Delete the uploaded file if database update failed
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                }
            } else {
                $error = 'Erreur lors du téléchargement du fichier.';
            }
        }
    } else {
        // Update without changing image
        try {
            $stmt = $db->prepare("UPDATE carousel_images SET caption = ?, display_order = ?, is_active = ? WHERE id = ?");
            $stmt->execute([$caption, $display_order, $is_active, $id]);
            
            header('Location: index.php?updated=1');
            exit;
        } catch (PDOException $e) {
            $error = 'Erreur lors de la mise à jour: ' . $e->getMessage();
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
                <h1 class="h2">Modifier l'Image du Carousel</h1>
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
                            <label for="current_image" class="form-label">Image actuelle</label>
                            <div>
                                <img src="../../<?php echo htmlspecialchars($image['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($image['caption'] ?? ''); ?>" 
                                     style="max-width: 300px; max-height: 200px; object-fit: cover; border: 1px solid #ddd;">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="image" class="form-label">Nouvelle image (laisser vide pour garder l'actuelle)</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <div class="form-text">Formats acceptés: JPG, PNG, GIF, WebP (Max 5MB)</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="caption" class="form-label">Légende</label>
                            <input type="text" class="form-control" id="caption" name="caption" 
                                   value="<?php echo htmlspecialchars($image['caption'] ?? ''); ?>" 
                                   placeholder="Légende de l'image (optionnel)">
                        </div>
                        
                        <div class="mb-3">
                            <label for="display_order" class="form-label">Ordre d'affichage</label>
                            <input type="number" class="form-control" id="display_order" name="display_order" 
                                   value="<?php echo $image['display_order']; ?>" 
                                   min="0" placeholder="0 pour la fin">
                            <div class="form-text">Plus le nombre est petit, plus l'image apparaîtra tôt</div>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                                   <?php echo $image['is_active'] ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_active">Image active</label>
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
