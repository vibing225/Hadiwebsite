<?php
// sidebar.php - Shared admin sidebar (requires auth.php loaded first)
if (!isset($_SESSION['user_id'])) {
    admin_redirect('login.php');
}

$adminBase = admin_base_path();

$isAdminUser = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>

<div class="sidebar">
    <div class="sidebar-brand">
        <a href="<?php echo $adminBase; ?>/dashboard.php">
            <i class="fas fa-crown me-2"></i>Admin
        </a>
    </div>

    <div class="nav-links">

        <a href="<?php echo $adminBase; ?>/dashboard.php"
           class="<?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
            <i class="fas fa-home me-2"></i>Tableau de bord
        </a>

        <a href="<?php echo $adminBase; ?>/posts/index.php"
           class="<?php echo (strpos($_SERVER['SCRIPT_NAME'], '/posts/') !== false) ? 'active' : ''; ?>">
            <i class="fas fa-file-alt me-2"></i>Articles
        </a>

        <?php if ($isAdminUser): ?>
            <a href="<?php echo $adminBase; ?>/categories/index.php"
               class="<?php echo (strpos($_SERVER['SCRIPT_NAME'], '/categories/') !== false) ? 'active' : ''; ?>">
                <i class="fas fa-tags me-2"></i>Catégories
            </a>
        <?php endif; ?>

        <a href="<?php echo $adminBase; ?>/messages/index.php"
           class="<?php echo (strpos($_SERVER['SCRIPT_NAME'], '/messages/') !== false) ? 'active' : ''; ?>">
            <i class="fas fa-envelope me-2"></i>Messages

            <?php
            try {
                require_once __DIR__ . '/../../config/database.php';
                $database = new Database();
                $db = $database->connect();

                $unread_count = $db->query("SELECT COUNT(*) FROM messages WHERE status='new'")->fetchColumn();

                if ($unread_count > 0) {
                    echo '<span class="badge bg-danger ms-2">'.$unread_count.'</span>';
                }
            } catch (Exception $e) {}
            ?>
        </a>

        <?php if ($isAdminUser): ?>
            <a href="<?php echo $adminBase; ?>/users/index.php"
               class="<?php echo (strpos($_SERVER['SCRIPT_NAME'], '/users/') !== false) ? 'active' : ''; ?>">
                <i class="fas fa-users me-2"></i>Utilisateurs
            </a>
        <?php endif; ?>

        <?php if ($isAdminUser): ?>
            <a href="<?php echo $adminBase; ?>/social/index.php"
               class="<?php echo (strpos($_SERVER['SCRIPT_NAME'], '/social/') !== false) ? 'active' : ''; ?>">
                <i class="fas fa-share-alt me-2"></i>Réseaux Sociaux
            </a>
        <?php endif; ?>

        <?php if ($isAdminUser): ?>
            <a href="<?php echo $adminBase; ?>/partners/index.php"
               class="<?php echo (strpos($_SERVER['SCRIPT_NAME'], '/partners/') !== false) ? 'active' : ''; ?>">
                <i class="fas fa-handshake me-2"></i>Partenaires
            </a>
        <?php endif; ?>

        <?php if ($isAdminUser): ?>
            <a href="<?php echo $adminBase; ?>/carousel/index.php"
               class="<?php echo (strpos($_SERVER['SCRIPT_NAME'], '/carousel/') !== false) ? 'active' : ''; ?>">
                <i class="fas fa-images me-2"></i>Galerie Carousel
            </a>
        <?php endif; ?>

        <hr>

        <a href="<?php echo $adminBase; ?>/logout.php">
            <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
        </a>

    </div>
</div>
