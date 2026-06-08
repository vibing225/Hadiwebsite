<?php
$page_title = "Gestion des Catégories - Admin";
require_once '../../config/database.php';
require_once '../auth.php';

requireLogin();
if ($_SESSION['role'] !== 'admin') {
    admin_redirect('dashboard.php');
}

// Get database connection
$database = new Database();
$db = $database->connect();

// Handle delete action
if (isset($_GET['delete'])) {
    $categoryId = (int)$_GET['delete'];
    try {
        $stmt = $db->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$categoryId]);
        $success = "Catégorie supprimée avec succès";
    } catch (PDOException $e) {
        $error = "Erreur lors de la suppression";
    }
}

// Get all categories
try {
    $stmt = $db->query("SELECT * FROM categories ORDER BY name");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $categories = [];
    $error = "Erreur lors du chargement des catégories";
}

include '../includes/header.php';
?>

        <!-- Include sidebar -->
        <?php include '../includes/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h2><i class="fas fa-tags me-2" style="color: #E91E63;"></i>Gestion des Catégories</h2>
                <a href="create.php" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Nouvelle Catégorie
                </a>
            </div>

            <div class="container-fluid">
                <!-- Messages -->
                <?php if (isset($success)): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i><?= $success ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i><?= $error ?>
                    </div>
                <?php endif; ?>

                <!-- Categories Table -->
                <div class="card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-4">ID</th>
                                        <th>Nom</th>
                                        <th>Slug</th>
                                        <th>Description</th>
                                        <th>Date</th>
                                        <th class="pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td class="ps-4"><?= $category['id'] ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($category['name']) ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary"><?= htmlspecialchars($category['slug']) ?></span>
                                        </td>
                                        <td>
                                            <?php if ($category['description']): ?>
                                                <span class="text-muted small"><?= htmlspecialchars(substr($category['description'], 0, 50)) ?>...</span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($category['created_at'])) ?></td>
                                        <td class="pe-4">
                                            <a href="edit.php?id=<?= $category['id'] ?>" class="btn btn-sm btn-outline-primary me-2">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="?delete=<?= $category['id'] ?>" class="btn btn-sm btn-outline-danger" 
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    
                                    <?php if (empty($categories)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="fas fa-tags mb-3" style="font-size: 3rem; color: #ccc;"></i>
                                            <p class="text-muted">Aucune catégorie trouvée</p>
                                            <a href="create.php" class="btn btn-primary">Créer votre première catégorie</a>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php include '../includes/footer.php'; ?>