<?php
$page_title = "Gestion des Articles - Admin";
require_once '../../config/database.php';
require_once '../auth.php';

requireLogin();

// Get database connection
$database = new Database();
$db = $database->connect();

// Handle delete action
if (isset($_GET['delete'])) {
    $postId = (int)$_GET['delete'];
    try {
        $stmt = $db->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->execute([$postId]);
        $success = "Article supprimé avec succès";
    } catch (PDOException $e) {
        $error = "Erreur lors de la suppression";
    }
}

// Get all posts
try {
    $stmt = $db->query("
        SELECT p.*, c.name as category_name, u.username as author_name 
        FROM posts p 
        LEFT JOIN categories c ON p.category_id = c.id 
        LEFT JOIN users u ON p.author_id = u.id 
        ORDER BY p.created_at DESC
    ");
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $posts = [];
    $error = "Erreur lors du chargement des articles";
}

include '../includes/header.php';
?>

        <!-- Include sidebar -->
        <?php include '../includes/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h2><i class="fas fa-file-alt me-2" style="color: #E91E63;"></i>Gestion des Articles</h2>
                <a href="create.php" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Nouvel Article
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

                <!-- Posts Table -->
                <div class="card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-4">ID</th>
                                        <th>Titre</th>
                                        <th>Catégorie</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th class="pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($posts as $post): ?>
                                    <tr>
                                        <td class="ps-4"><?= $post['id'] ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($post['title']) ?></strong>
                                            <?php if ($post['excerpt']): ?>
                                                <div class="text-muted small mt-1"><?= htmlspecialchars(substr($post['excerpt'], 0, 100)) ?>...</div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($post['category_name']): ?>
                                                <span class="badge bg-primary"><?= htmlspecialchars($post['category_name']) ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">Non catégorisé</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $statusClass = $post['status'] === 'published' ? 'success' : ($post['status'] === 'draft' ? 'secondary' : 'warning');
                                            $statusText = ucfirst($post['status'] === 'published' ? 'Publié' : ($post['status'] === 'draft' ? 'Brouillon' : 'Programmé'));
                                            ?>
                                            <span class="badge bg-<?= $statusClass ?>"><?= $statusText ?></span>
                                        </td>
                                        <td><?= date('d/m/Y H:i', strtotime($post['created_at'])) ?></td>
                                        <td class="pe-4">
                                            <a href="edit.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-outline-primary me-2">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="?delete=<?= $post['id'] ?>" class="btn btn-sm btn-outline-danger" 
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    
                                    <?php if (empty($posts)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="fas fa-file-alt mb-3" style="font-size: 3rem; color: #ccc;"></i>
                                            <p class="text-muted">Aucun article trouvé</p>
                                            <a href="create.php" class="btn btn-primary">Créer votre premier article</a>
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