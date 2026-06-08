<?php
/**
 * Data Reset Tool - For deployment preparation only
 * Wipes all test data: users, posts, messages, categories
 * After reset, database will be empty - use setup_admin.php to create first admin
 */
require_once '../config/database.php';
require_once 'auth.php';

// Only admins can reset data
requireAdmin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_reset'])) {
    $confirmation = $_POST['confirmation'] ?? '';
    
    if ($confirmation !== 'RESET') {
        $error = 'Vous devez taper RESET pour confirmer';
    } else {
        try {
            $database = new Database();
            $db = $database->connect();
            
            // Disable foreign key checks temporarily
            $db->exec("SET FOREIGN_KEY_CHECKS = 0");
            
            // Delete all data (preserve categories as they're system defaults)
            $db->exec("DELETE FROM messages");
            $db->exec("DELETE FROM post_categories");
            $db->exec("DELETE FROM posts");
            $db->exec("DELETE FROM users");
            
            // Reset auto-increment counters
            $db->exec("ALTER TABLE messages AUTO_INCREMENT = 1");
            $db->exec("ALTER TABLE post_categories AUTO_INCREMENT = 1");
            $db->exec("ALTER TABLE posts AUTO_INCREMENT = 1");
            $db->exec("ALTER TABLE users AUTO_INCREMENT = 1");
            
            // Re-enable foreign key checks
            $db->exec("SET FOREIGN_KEY_CHECKS = 1");
            
            // Log the action
            error_log("Data reset performed by admin: " . ($_SESSION['username'] ?? 'unknown'));
            
            $success = 'Données effacées avec succès ! Redirection vers la création du premier admin...';
            
            // Logout after reset
            session_destroy();
            
            // Redirect to setup admin page after 3 seconds
            header("Refresh: 3; URL=setup_admin.php");
            
        } catch (PDOException $e) {
            $error = 'Erreur lors de la suppression: ' . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<style>
.reset-container {
    max-width: 600px;
    margin: 50px auto;
}
.reset-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 30px rgba(0,0,0,0.1);
}
.reset-warning {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 5px;
}
.reset-danger {
    background: #f8d7da;
    border-left: 4px solid #dc3545;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 5px;
}
</style>

<div class="container">
    <div class="reset-container">
        <div class="card reset-card">
            <div class="card-body p-5">
                <h2 class="text-center mb-4">
                    <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                    Réinitialisation des Données
                </h2>
                
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-times-circle me-2"></i><?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
                
                <div class="reset-danger">
                    <h5><i class="fas fa-exclamation-circle me-2"></i>Attention ! Action irréversible</h5>
                    <p class="mb-0">Cette action va supprimer définitivement :</p>
                    <ul class="mb-0">
                        <li>Tous les utilisateurs</li>
                        <li>Tous les articles</li>
                        <li>Tous les messages</li>
                    </ul>
                    <p class="mb-0 mt-2"><strong>Les catégories seront conservées.</strong></p>
                </div>
                
                <form method="POST" action="" onsubmit="return confirm('Êtes-vous absolument sûr ? Cette action est irréversible !');">
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            Tapez "RESET" pour confirmer :
                        </label>
                        <input type="text" 
                               name="confirmation" 
                               class="form-control form-control-lg" 
                               placeholder="RESET"
                               autocomplete="off"
                               required>
                        <div class="form-text text-danger">
                            Cette action est irréversible. Toutes les données seront perdues.
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" name="confirm_reset" class="btn btn-danger btn-lg">
                            <i class="fas fa-trash-alt me-2"></i>Réinitialiser Tout
                        </button>
                        <a href="dashboard.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Retour au Tableau de Bord
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
