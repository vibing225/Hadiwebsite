<?php
$page_title = "Modifier un Utilisateur - Admin";
require_once '../../config/database.php';
require_once '../auth.php';

requireLogin();
if ($_SESSION['role'] !== 'admin') {
    admin_redirect('dashboard.php');
}

// Get database connection
$database = new Database();
$db = $database->connect();

// Get user ID from URL
$userId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$userId) {
    header('Location: index.php');
    exit();
}

// Get the user (prevent editing own account if not admin)
$currentUserId = (int)$_SESSION['user_id'];
if ($userId == $currentUserId && $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

// Get the user
try {
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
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
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $role = $_POST['role'];
    $password = $_POST['password'];
    
    // Check if this is the current user and if they're trying to change their role
    if ($userId == $currentUserId && $role !== $_SESSION['role']) {
        $error = 'Vous ne pouvez pas changer votre propre rôle';
    } else {
        // Validate required fields
        if (empty($username) || empty($email)) {
            $error = 'Le nom d\'utilisateur et l\'email sont obligatoires';
        } else {
            try {
                // Check if another user with the same username/email exists (excluding current)
                $stmt = $db->prepare("SELECT * FROM users WHERE (username = ? OR email = ?) AND id != ?");
                $stmt->execute([$username, $email, $userId]);
                if ($stmt->rowCount() > 0) {
                    $error = 'Un utilisateur avec ce nom d\'utilisateur ou email existe déjà';
                } else {
                    if (!empty($password)) {
                        // Update with new password
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $db->prepare("UPDATE users SET username = ?, email = ?, first_name = ?, last_name = ?, role = ?, password = ? WHERE id = ?");
                        $stmt->execute([$username, $email, $first_name, $last_name, $role, $hashed_password, $userId]);
                    } else {
                        // Update without changing password
                        $stmt = $db->prepare("UPDATE users SET username = ?, email = ?, first_name = ?, last_name = ?, role = ? WHERE id = ?");
                        $stmt->execute([$username, $email, $first_name, $last_name, $role, $userId]);
                    }
                    
                    $success = 'Utilisateur mis à jour avec succès';
                    
                    // Refresh user data
                    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
                    $stmt->execute([$userId]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                }
            } catch (PDOException $e) {
                $error = 'Erreur lors de la mise à jour de l\'utilisateur: ' . $e->getMessage();
            }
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
                <h2><i class="fas fa-edit me-2" style="color: #E91E63;"></i>Modifier un Utilisateur</h2>
                <div>
                    <a href="index.php" class="btn btn-outline-primary me-2">
                        <i class="fas fa-arrow-left me-2"></i>Retour
                    </a>
                    <?php if ($userId != $currentUserId && $_SESSION['role'] === 'admin' && $user['role'] !== 'admin'): ?>
                        <a href="index.php?delete=<?= $user['id'] ?>" class="btn btn-danger" 
                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                            <i class="fas fa-trash me-2"></i>Supprimer
                        </a>
                    <?php endif; ?>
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

                <!-- Edit User Form -->
                <div class="form-container">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-4">
                                    <label for="username" class="form-label fw-bold">Nom d'utilisateur *</label>
                                    <input type="text" class="form-control" id="username" name="username" 
                                           value="<?= htmlspecialchars($user['username']) ?>" required>
                                </div>

                                <div class="mb-4">
                                    <label for="email" class="form-label fw-bold">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?= htmlspecialchars($user['email']) ?>" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="first_name" class="form-label fw-bold">Prénom</label>
                                            <input type="text" class="form-control" id="first_name" name="first_name" 
                                                   value="<?= htmlspecialchars($user['first_name'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="last_name" class="form-label fw-bold">Nom</label>
                                            <input type="text" class="form-control" id="last_name" name="last_name" 
                                                   value="<?= htmlspecialchars($user['last_name'] ?? '') ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="password" class="form-label fw-bold">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                                    <input type="password" class="form-control" id="password" name="password">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-user-tag me-2" style="color: #E91E63;"></i>Rôles</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="role" class="form-label fw-bold">Rôle</label>
                                            <select class="form-select" id="role" name="role">
                                                <option value="editor" <?= ($user['role'] == 'editor') ? 'selected' : '' ?>>Éditeur</option>
                                                <option value="admin" <?= ($user['role'] == 'admin') ? 'selected' : '' ?>>Administrateur</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-info-circle me-2" style="color: #E91E63;"></i>Informations</h5>
                                    </div>
                                    <div class="card-body">
                                        <p class="text-muted small">
                                            <strong>Identifiant:</strong> <?= $user['id'] ?>
                                        </p>
                                        <p class="text-muted small">
                                            <strong>Rôle actuel:</strong> <?= ucfirst($user['role']) ?>
                                        </p>
                                        <p class="text-muted small">
                                            <strong>Créé le:</strong> <?= date('d/m/Y H:i', strtotime($user['created_at'])) ?>
                                        </p>
                                        <?php if ($user['updated_at']): ?>
                                            <p class="text-muted small">
                                                <strong>Mis à jour:</strong> <?= date('d/m/Y H:i', strtotime($user['updated_at'])) ?>
                                            </p>
                                        <?php endif; ?>
                                        <?php if ($user['last_login']): ?>
                                            <p class="text-muted small">
                                                <strong>Dernière connexion:</strong> <?= date('d/m/Y H:i', strtotime($user['last_login'])) ?>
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
                                            <i class="fas fa-save me-2"></i>Mettre à jour l'utilisateur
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