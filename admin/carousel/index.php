<?php
$page_title = "Galerie Carousel - Admin";
require_once '../../config/database.php';
require_once '../auth.php';

requireLogin();

// Get database connection
$database = new Database();
$db = $database->connect();

// Handle delete action
if (isset($_GET['delete']) && isAdmin()) {
    $id = intval($_GET['delete']);
    try {
        // Get image info to delete the file
        $stmt = $db->prepare("SELECT image_path FROM carousel_images WHERE id = ?");
        $stmt->execute([$id]);
        $image = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($image) {
            // Delete the image file if it exists
            if ($image['image_path'] && file_exists('../../' . $image['image_path'])) {
                unlink('../../' . $image['image_path']);
            }
            
            // Delete from database
            $stmt = $db->prepare("DELETE FROM carousel_images WHERE id = ?");
            $stmt->execute([$id]);
            
            header('Location: index.php?deleted=1');
            exit;
        }
    } catch (PDOException $e) {
        $error = "Erreur lors de la suppression: " . $e->getMessage();
    }
}

// Handle toggle active action
if (isset($_GET['toggle']) && isAdmin()) {
    $id = intval($_GET['toggle']);
    try {
        $stmt = $db->prepare("UPDATE carousel_images SET is_active = NOT is_active WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: index.php?updated=1');
        exit;
    } catch (PDOException $e) {
        $error = "Erreur lors de la mise à jour: " . $e->getMessage();
    }
}

// Handle reorder action
if (isset($_POST['reorder']) && isAdmin()) {
    try {
        foreach ($_POST['order'] as $id => $order) {
            $stmt = $db->prepare("UPDATE carousel_images SET display_order = ? WHERE id = ?");
            $stmt->execute([$order, $id]);
        }
        header('Location: index.php?updated=1');
        exit;
    } catch (PDOException $e) {
        $error = "Erreur lors de la réorganisation: " . $e->getMessage();
    }
}

// Get all carousel images
try {
    $images = $db->query("SELECT * FROM carousel_images ORDER BY display_order ASC, created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $images = [];
    $error = "Erreur lors de la récupération des images: " . $e->getMessage();
}

include '../includes/header.php';
?>

        <!-- Include sidebar -->
        <?php include '../includes/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Galerie Carousel</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="create.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Ajouter une image
                    </a>
                </div>
            </div>

            <?php if (isset($_GET['deleted'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Image supprimée avec succès.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['updated'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Mise à jour effectuée avec succès.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (empty($images)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Aucune image dans la galerie carousel. 
                    <a href="create.php">Ajouter votre première image</a>.
                </div>
            <?php else: ?>
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="index.php">
                            <input type="hidden" name="reorder" value="1">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Image</th>
                                            <th>Légende</th>
                                            <th>Ordre</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($images as $image): ?>
                                            <tr>
                                                <td>
                                                    <img src="../../<?php echo htmlspecialchars($image['image_path']); ?>" 
                                                         alt="<?php echo htmlspecialchars($image['caption'] ?? ''); ?>" 
                                                         style="max-width: 100px; max-height: 60px; object-fit: cover;">
                                                </td>
                                                <td><?php echo htmlspecialchars($image['caption'] ?? '-'); ?></td>
                                                <td>
                                                    <input type="number" name="order[<?php echo $image['id']; ?>]" 
                                                           value="<?php echo $image['display_order']; ?>" 
                                                           class="form-control" style="width: 70px;">
                                                </td>
                                                <td>
                                                    <?php if ($image['is_active']): ?>
                                                        <span class="badge bg-success">Active</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Inactive</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="edit.php?id=<?php echo $image['id']; ?>" 
                                                           class="btn btn-sm btn-outline-primary" title="Modifier">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="?toggle=<?php echo $image['id']; ?>" 
                                                           class="btn btn-sm btn-outline-secondary" title="Activer/Désactiver">
                                                            <i class="fas fa-power-off"></i>
                                                        </a>
                                                        <a href="?delete=<?php echo $image['id']; ?>" 
                                                           class="btn btn-sm btn-outline-danger" 
                                                           title="Supprimer"
                                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette image ?');">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <button type="submit" class="btn btn-secondary mt-3">
                                <i class="fas fa-sort"></i> Enregistrer l'ordre
                            </button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </main>

<?php include '../includes/footer.php'; ?>
