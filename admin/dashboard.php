<?php
$page_title = "Tableau de bord - Admin";
require_once '../config/database.php';
require_once 'auth.php';

requireLogin();

// Get user info
$user = getUserById($_SESSION['user_id']);
if (!$user) {
    admin_redirect('logout.php');
}

// Get database connection for stats
$database = new Database();
$db = $database->connect();

// Get statistics
try {
    $stats = [
        'total_posts' => $db->query("SELECT COUNT(*) FROM posts")->fetchColumn(),
        'published_posts' => $db->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn(),
        'total_categories' => $db->query("SELECT COUNT(*) FROM categories")->fetchColumn(),
        'total_users' => $db->query("SELECT COUNT(*) FROM users")->fetchColumn(),
        'total_messages' => $db->query("SELECT COUNT(*) FROM messages")->fetchColumn(),
        'new_messages' => $db->query("SELECT COUNT(*) FROM messages WHERE status = 'new'")->fetchColumn(),
        'partnership_messages' => $db->query("SELECT COUNT(*) FROM messages WHERE type = 'partnership' AND status != 'archived'")->fetchColumn()
    ];
} catch (PDOException $e) {
    $stats = [
        'total_posts' => 0,
        'published_posts' => 0,
        'total_categories' => 0,
        'total_users' => 0,
        'total_messages' => 0,
        'new_messages' => 0,
        'partnership_messages' => 0
    ];
}

// Get recent messages
try {
    $recent_messages = $db->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $recent_messages = [];
}

include 'includes/header.php';
?>

        <!-- Include sidebar -->
        <?php include 'includes/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h2><i class="fas fa-home me-2" style="color: #E91E63;"></i>Tableau de bord</h2>
                <div>
                    <span class="text-muted">Bonjour, </span>
                    <strong><?= htmlspecialchars($user['first_name'] ?? $user['username']) ?></strong>
                </div>
            </div>
            
            <div class="container-fluid">
                <div class="row mb-4">
                    <div class="col">
                        <h1 class="section-title">Tableau de bord</h1>
                        <p class="text-muted">Gérez votre contenu et suivez vos statistiques</p>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-5">
                    <div class="col-md-3 mb-4">
                        <div class="stat-card">
                            <i class="fas fa-file-alt mb-3" style="font-size: 2.5rem; color: #E91E63;"></i>
                            <h3><?= $stats['total_posts'] ?></h3>
                            <p>Total Articles</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stat-card">
                            <i class="fas fa-check-circle mb-3" style="font-size: 2.5rem; color: #4CAF50;"></i>
                            <h3><?= $stats['published_posts'] ?></h3>
                            <p>Articles Publiés</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stat-card" style="position: relative;">
                            <i class="fas fa-envelope mb-3" style="font-size: 2.5rem; color: #FF9800;"></i>
                            <h3><?= $stats['total_messages'] ?></h3>
                            <p>Messages</p>
                            <?php if ($stats['new_messages'] > 0): ?>
                                <span class="badge bg-danger" style="position: absolute; top: 10px; right: 10px; font-size: 0.9rem;">
                                    <?= $stats['new_messages'] ?> non lu<?= $stats['new_messages'] > 1 ? 's' : '' ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stat-card">
                            <i class="fas fa-handshake mb-3" style="font-size: 2.5rem; color: #2196F3;"></i>
                            <h3><?= $stats['partnership_messages'] ?></h3>
                            <p>Partenariats</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions and Recent Messages -->
                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h3 class="card-title mb-4">Actions rapides</h3>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <a href="posts/create.php" class="btn btn-primary w-100">
                                            <i class="fas fa-plus me-2"></i>Nouvel article
                                        </a>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <a href="posts/index.php" class="btn btn-outline-primary w-100">
                                            <i class="fas fa-list me-2"></i>Gérer articles
                                        </a>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <a href="messages/index.php" class="btn btn-outline-primary w-100 position-relative">
                                            <i class="fas fa-envelope me-2"></i>Voir les messages
                                            <?php if ($stats['new_messages'] > 0): ?>
                                                <span class="badge bg-danger position-absolute" style="top: 5px; right: 10px;"><?= $stats['new_messages'] ?></span>
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                    <?php if (isAdmin()): ?>
                                    <div class="col-md-6 mb-3">
                                        <a href="users/index.php" class="btn btn-outline-primary w-100">
                                            <i class="fas fa-users me-2"></i>Gérer utilisateurs
                                        </a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Messages -->
                        <?php if (!empty($recent_messages)): ?>
                        <div class="card">
                            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="fas fa-envelope me-2" style="color: #E91E63;"></i>Messages Récents</h5>
                                <a href="messages/index.php" class="btn btn-sm btn-primary">Voir tous</a>
                            </div>
                            <div class="card-body p-0">
                                <div class="list-group list-group-flush">
                                    <?php foreach ($recent_messages as $msg): ?>
                                    <a href="messages/view.php?id=<?= $msg['id'] ?>" class="list-group-item list-group-item-action <?= $msg['status'] == 'new' ? 'bg-warning bg-opacity-10' : '' ?>">
                                        <div class="d-flex w-100 justify-content-between align-items-center">
                                            <div>
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <?php if ($msg['type'] == 'general'): ?>
                                                        <span class="badge bg-info">Message</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-success">Partenariat</span>
                                                    <?php endif; ?>
                                                    <?php if ($msg['status'] == 'new'): ?>
                                                        <span class="badge bg-danger">Nouveau</span>
                                                    <?php endif; ?>
                                                </div>
                                                <h6 class="mb-1"><?= htmlspecialchars($msg['first_name'] . ' ' . $msg['last_name']) ?></h6>
                                                <small class="text-muted">
                                                    <?php if ($msg['type'] == 'general'): ?>
                                                        <?= htmlspecialchars($msg['subject'] ?: 'Sans sujet') ?>
                                                    <?php else: ?>
                                                        <?= htmlspecialchars($msg['company_name'] . ' - ' . $msg['partnership_type']) ?>
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                            <small class="text-muted"><?= date('d/m/Y H:i', strtotime($msg['created_at'])) ?></small>
                                        </div>
                                    </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <h3 class="card-title mb-4">Votre profil</h3>
                                <div class="text-center mb-3">
                                    <i class="fas fa-user-circle" style="font-size: 4rem; color: #E91E63;"></i>
                                </div>
                                <h5 class="text-center mb-3"><?= htmlspecialchars($user['first_name'] ?? $user['username']) ?></h5>
                                <p class="text-center text-muted mb-2"><?= htmlspecialchars($user['email']) ?></p>
                                <p class="text-center mb-4">
                                    <span class="badge badge-primary"><?= ucfirst($user['role']) ?></span>
                                </p>
                                <div class="text-center">
                                    <a href="profile.php" class="btn btn-outline-primary">
                                        <i class="fas fa-user-edit me-2"></i>Modifier profil
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php include 'includes/footer.php'; ?>