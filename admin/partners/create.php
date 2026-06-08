<?php
$page_title = "Ajouter un partenaire - Admin";
require_once '../../config/database.php';
require_once '../auth.php';

requireLogin();

if (!isAdmin()) {
    header('Location: index.php');
    exit;
}

$database = new Database();
$db = $database->connect();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $website = trim($_POST['website'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $display_order = intval($_POST['display_order'] ?? 0);
    
    // Handle logo upload
    $logo = '';
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $file_type = $_FILES['logo']['type'];
        $file_size = $_FILES['logo']['size'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($file_type, $allowed_types)) {
            $error = 'Type de fichier non autorisé. Utilisez JPG, PNG, GIF ou WebP.';
        } elseif ($file_size > $max_size) {
            $error = 'Le fichier est trop volumineux. Maximum 5MB.';
        } else {
            $upload_dir = '../../uploads/partners/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_extension = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
            $file_name = 'partner_' . time() . '_' . uniqid() . '.' . $file_extension;
            $file_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $file_path)) {
                $logo = 'uploads/partners/' . $file_name;
            } else {
                $error = 'Erreur lors du téléchargement du fichier.';
            }
        }
    }
    
    if (empty($error)) {
        if (empty($name)) {
            $error = 'Le nom du partenaire est requis.';
        } else {
            try {
                $stmt = $db->prepare("INSERT INTO partners (name, logo, website, is_active, display_order) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$name, $logo, $website, $is_active, $display_order]);
                
                header('Location: index.php?created=1');
                exit;
            } catch (PDOException $e) {
                $error = 'Erreur lors de l\'ajout du partenaire: ' . $e->getMessage();
            }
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
                <h2><i class="fas fa-handshake me-2" style="color: #E91E63;"></i>Ajouter un partenaire</h2>
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour
                </a>
            </div>
            
            <div class="container-fluid">
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Nom du partenaire *</label>
                                        <input type="text" class="form-control" id="name" name="name" required
                                               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="website" class="form-label">Site web</label>
                                        <input type="url" class="form-control" id="website" name="website"
                                               placeholder="https://www.example.com"
                                               value="<?= htmlspecialchars($_POST['website'] ?? '') ?>">
                                        <div class="form-text">Laissez vide si le partenaire n'a pas de site web</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="display_order" class="form-label">Ordre d'affichage</label>
                                        <input type="number" class="form-control" id="display_order" name="display_order"
                                               value="<?= htmlspecialchars($_POST['display_order'] ?? 0) ?>" min="0">
                                        <div class="form-text">Les partenaires avec un ordre plus faible s'affichent en premier</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                                            <label class="form-check-label" for="is_active">
                                                Partenaire actif
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="logo" class="form-label">Logo</label>
                                        <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                                        <div class="form-text">Formats acceptés: JPG, PNG, GIF, WebP (max 5MB)</div>
                                    </div>
                                    
                                    <div id="logo-preview" class="mb-3" style="display: none;">
                                        <label class="form-label">Aperçu</label>
                                        <img id="preview-image" src="" alt="Aperçu du logo" 
                                             style="max-width: 100%; max-height: 200px; object-fit: contain;">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-end gap-2">
                                <a href="index.php" class="btn btn-outline-secondary">Annuler</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.getElementById('logo').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview-image').src = e.target.result;
                    document.getElementById('logo-preview').style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                document.getElementById('logo-preview').style.display = 'none';
            }
        });
    </script>
<?php include '../includes/footer.php'; ?>
