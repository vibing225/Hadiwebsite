<?php
$page_title = "Gestion des Utilisateurs - Admin";
require_once '../../config/database.php';
require_once '../auth.php';

requireLogin();
if ($_SESSION['role'] !== 'admin') {
    admin_redirect('dashboard.php');
}

// Get database connection
$database = new Database();
$db = $database->connect();

// Handle delete action (only for non-admin users)
if (isset($_GET['delete']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $userId = (int)$_GET['delete'];
    // Prevent deleting own account
    if ($userId != $_SESSION['user_id']) {
        try {
            $stmt = $db->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
            $stmt->execute([$userId]);
            $success = "Utilisateur supprimé avec succès";
        } catch (PDOException $e) {
            $error = "Erreur lors de la suppression";
        }
    } else {
        $error = "Vous ne pouvez pas supprimer votre propre compte";
    }
}

// Get all users (except current user for security)
try {
    $currentUserId = (int)$_SESSION['user_id'];
    $stmt = $db->prepare("SELECT * FROM users WHERE id != ? ORDER BY created_at DESC");
    $stmt->execute([$currentUserId]);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $users = [];
    $error = "Erreur lors du chargement des utilisateurs";
}

include '../includes/header.php';
?>

        <!-- Include sidebar -->
        <?php include '../includes/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h2><i class="fas fa-users me-2" style="color: #E91E63;"></i>Gestion des Utilisateurs</h2>
                <a href="create.php" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Nouvel Utilisateur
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

                <!-- Users Table -->
                <div class="card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-4">ID</th>
                                        <th>Nom d'utilisateur</th>
                                        <th>Email</th>
                                        <th>Rôle</th>
                                        <th>Date</th>
                                        <th class="pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td class="ps-4"><?= $user['id'] ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($user['username']) ?></strong>
                                            <div class="text-muted small">
                                                <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-muted"><?= htmlspecialchars($user['email']) ?></span>
                                        </td>
                                        <td>
                                            <?php 
                                            $roleClass = $user['role'] === 'admin' ? 'danger' : 'primary';
                                            $roleText = ucfirst($user['role']);
                                            ?>
                                            <span class="badge bg-<?= $roleClass ?>"><?= $roleText ?></span>
                                        </td>
                                        <td><?= date('d/m/Y H:i', strtotime($user['created_at'])) ?></td>
                                        <td class="pe-4">
                                            <a href="edit.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-primary me-2">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if ($user['role'] !== 'admin' && $_SESSION['role'] === 'admin'): ?>
                                                <a href="?delete=<?= $user['id'] ?>" class="btn btn-sm btn-outline-danger" 
                                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    
                                    <?php if (empty($users)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="fas fa-users mb-3" style="font-size: 3rem; color: #ccc;"></i>
                                            <p class="text-muted">Aucun utilisateur trouvé</p>
                                            <a href="create.php" class="btn btn-primary">Créer votre premier utilisateur</a>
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