<?php
$page_title = "Partenaires - Admin";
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
        // Get partner info to delete the logo file
        $stmt = $db->prepare("SELECT logo FROM partners WHERE id = ?");
        $stmt->execute([$id]);
        $partner = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($partner) {
            // Delete the logo file if it exists
            if ($partner['logo'] && file_exists('../' . $partner['logo'])) {
                unlink('../' . $partner['logo']);
            }
            
            // Delete from database
            $stmt = $db->prepare("DELETE FROM partners WHERE id = ?");
            $stmt->execute([$id]);
            
            header('Location: index.php?deleted=1');
            exit;
        }
    } catch (PDOException $e) {
        $error = "Erreur lors de la suppression: " . $e->getMessage();
    }
}

// Get all partners
try {
    $partners = $db->query("SELECT * FROM partners ORDER BY display_order ASC, created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $partners = [];
    $error = "Erreur lors de la récupération des partenaires: " . $e->getMessage();
}

include '../includes/header.php';
?>

        <!-- Include sidebar -->
        <?php include '../includes/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h2><i class="fas fa-handshake me-2" style="color: #E91E63;"></i>Partenaires</h2>
                <?php if (isAdmin()): ?>
                <a href="create.php" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Ajouter un partenaire
                </a>
                <?php endif; ?>
            </div>
            
            <div class="container-fluid">
                <?php if (isset($_GET['deleted'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Partenaire supprimé avec succès.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <?php if (empty($partners)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-handshake" style="font-size: 4rem; color: #dee2e6;"></i>
                                <h5 class="mt-3 text-muted">Aucun partenaire</h5>
                                <p class="text-muted">Commencez par ajouter votre premier partenaire.</p>
                                <?php if (isAdmin()): ?>
                                <a href="create.php" class="btn btn-primary mt-2">
                                    <i class="fas fa-plus me-2"></i>Ajouter un partenaire
                                </a>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Logo</th>
                                            <th>Nom</th>
                                            <th>Site web</th>
                                            <th>Statut</th>
                                            <th>Ordre</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($partners as $partner): ?>
                                        <tr>
                                            <td>
                                                <?php if ($partner['logo']): ?>
                                                    <img src="../<?= htmlspecialchars($partner['logo']) ?>" 
                                                         alt="<?= htmlspecialchars($partner['name']) ?>" 
                                                         style="max-width: 80px; max-height: 50px; object-fit: contain;">
                                                <?php else: ?>
                                                    <span class="text-muted">Pas de logo</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= htmlspecialchars($partner['name']) ?></td>
                                            <td>
                                                <?php if ($partner['website']): ?>
                                                    <a href="<?= htmlspecialchars($partner['website']) ?>" target="_blank" class="text-decoration-none">
                                                        <i class="fas fa-external-link-alt me-1"></i>
                                                        <?= htmlspecialchars(parse_url($partner['website'], PHP_URL_HOST)) ?>
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($partner['is_active']): ?>
                                                    <span class="badge bg-success">Actif</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Inactif</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $partner['display_order'] ?></td>
                                            <td>
                                                <?php if (isAdmin()): ?>
                                                <a href="edit.php?id=<?= $partner['id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="index.php?delete=<?= $partner['id'] ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce partenaire ?');">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php include '../includes/footer.php'; ?>
