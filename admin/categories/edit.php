<?php
$page_title = "Modifier une Catégorie - Admin";
require_once '../../config/database.php';
require_once '../auth.php';

requireLogin();
if ($_SESSION['role'] !== 'admin') {
    admin_redirect('dashboard.php');
}

// Get database connection
$database = new Database();
$db = $database->connect();

// Get category ID from URL
$categoryId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$categoryId) {
    header('Location: index.php');
    exit();
}

// Get the category
try {
    $stmt = $db->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$categoryId]);
    $category = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$category) {
        header('Location: index.php');
        exit();
    }
} catch (PDOException $e) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    
    // Generate slug from name
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    
    // Validate required fields
    if (empty($name)) {
        $error = 'Le nom de la catégorie est obligatoire';
    } else {
        try {
            // Check if another category with the same name/slug exists (excluding current)
            $stmt = $db->prepare("SELECT * FROM categories WHERE (name = ? OR slug = ?) AND id != ?");
            $stmt->execute([$name, $slug, $categoryId]);
            if ($stmt->rowCount() > 0) {
                $error = 'Une catégorie avec ce nom ou slug existe déjà';
            } else {
                $stmt = $db->prepare("UPDATE categories SET name = ?, slug = ?, description = ? WHERE id = ?");
                $stmt->execute([$name, $slug, $description, $categoryId]);
                $success = 'Catégorie mise à jour avec succès';
                
                // Refresh category data
                $stmt = $db->prepare("SELECT * FROM categories WHERE id = ?");
                $stmt->execute([$categoryId]);
                $category = $stmt->fetch(PDO::FETCH_ASSOC);
            }
        } catch (PDOException $e) {
            $error = 'Erreur lors de la mise à jour de la catégorie: ' . $e->getMessage();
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
                <h2><i class="fas fa-edit me-2" style="color: #E91E63;"></i>Modifier une Catégorie</h2>
                <div>
                    <a href="index.php" class="btn btn-outline-primary me-2">
                        <i class="fas fa-arrow-left me-2"></i>Retour
                    </a>
                    <a href="index.php?delete=<?= $category['id'] ?>" class="btn btn-danger" 
                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?')">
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

                <!-- Edit Category Form -->
                <div class="form-container">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-4">
                                    <label for="name" class="form-label fw-bold">Nom de la catégorie *</label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?= htmlspecialchars($category['name']) ?>" required>
                                </div>

                                <div class="mb-4">
                                    <label for="description" class="form-label fw-bold">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="4" 
                                              placeholder="Description de la catégorie..."><?= htmlspecialchars($category['description']) ?></textarea>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-info-circle me-2" style="color: #E91E63;"></i>Informations</h5>
                                    </div>
                                    <div class="card-body">
                                        <p class="text-muted small">
                                            <strong>Nom:</strong> <?= htmlspecialchars($category['name']) ?>
                                        </p>
                                        <p class="text-muted small">
                                            <strong>Slug:</strong> <?= htmlspecialchars($category['slug']) ?>
                                        </p>
                                        <p class="text-muted small">
                                            <strong>Créé le:</strong> <?= date('d/m/Y', strtotime($category['created_at'])) ?>
                                        </p>
                                        <?php if ($category['updated_at']): ?>
                                            <p class="text-muted small">
                                                <strong>Mis à jour:</strong> <?= date('d/m/Y', strtotime($category['updated_at'])) ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-cog me-2" style="color: #E91E63;"></i>Paramètres</h5>
                                    </div>
                                    <div class="card-body">
                                        <hr>

                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-save me-2"></i>Mettre à jour la catégorie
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