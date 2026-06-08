<?php
$page_title = "Créer une Catégorie - Admin";
require_once '../../config/database.php';
require_once '../auth.php';

requireLogin();
if ($_SESSION['role'] !== 'admin') {
    admin_redirect('dashboard.php');
}

// Get database connection
$database = new Database();
$db = $database->connect();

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
            $stmt = $db->prepare("SELECT * FROM categories WHERE name = ? OR slug = ?");
            $stmt->execute([$name, $slug]);
            if ($stmt->rowCount() > 0) {
                $error = 'Une catégorie avec ce nom ou slug existe déjà';
            } else {
                $stmt = $db->prepare("INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)");
                $stmt->execute([$name, $slug, $description]);
                $success = 'Catégorie créée avec succès';
                // Clear form data
                $_POST = [];
            }
        } catch (PDOException $e) {
            $error = 'Erreur lors de la création de la catégorie: ' . $e->getMessage();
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
                <h2><i class="fas fa-tags me-2" style="color: #E91E63;"></i>Créer une Catégorie</h2>
                <a href="index.php" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>Retour aux Catégories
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

                <!-- Create Category Form -->
                <div class="form-container">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-4">
                                    <label for="name" class="form-label fw-bold">Nom de la catégorie *</label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                                </div>

                                <div class="mb-4">
                                    <label for="description" class="form-label fw-bold">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="4" 
                                              placeholder="Description de la catégorie..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-info-circle me-2" style="color: #E91E63;"></i>Informations</h5>
                                    </div>
                                    <div class="card-body">
                                        <p class="text-muted small">
                                            <strong>*</strong> Champs obligatoires
                                        </p>
                                        <p class="text-muted small">
                                            Le slug sera généré automatiquement à partir du nom
                                        </p>
                                    </div>
                                </div>

                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-cog me-2" style="color: #E91E63;"></i>Paramètres</h5>
                                    </div>
                                    <div class="card-body">
                                        <hr>

                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-save me-2"></i>Enregistrer la catégorie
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