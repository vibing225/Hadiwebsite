<?php
$page_title = "Mon Profil - Admin";
require_once '../config/database.php';
require_once 'auth.php';

requireLogin();

// Get database connection
$database = new Database();
$db = $database->connect();

// Get current user
$userId = $_SESSION['user_id'];
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    admin_redirect('logout.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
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
                $update_fields = [];
                $update_params = [];
                
                // Check current password if changing password
                if (!empty($new_password)) {
                    if (empty($current_password)) {
                        $error = 'Veuillez entrer votre mot de passe actuel pour changer de mot de passe';
                    } elseif (!password_verify($current_password, $user['password'])) {
                        $error = 'Le mot de passe actuel est incorrect';
                    } elseif ($new_password !== $confirm_password) {
                        $error = 'Les nouveaux mots de passe ne correspondent pas';
                    } else {
                        // Add password to update
                        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                        $update_fields[] = "password = ?";
                        $update_params[] = $hashed_password;
                    }
                }
                
                if (empty($error)) {
                    // Add other fields to update (without updated_at since it doesn't exist)
                    $update_fields[] = "username = ?";
                    $update_fields[] = "email = ?";
                    $update_fields[] = "first_name = ?";
                    $update_fields[] = "last_name = ?";
                    
                    $update_params = array_merge($update_params, [$username, $email, $first_name, $last_name]);
                    
                    $sql = "UPDATE users SET " . implode(", ", $update_fields) . " WHERE id = ?";
                    $update_params[] = $userId;
                    
                    $stmt = $db->prepare($sql);
                    $stmt->execute($update_params);
                    
                    $success = 'Profil mis à jour avec succès';
                    
                    // Update session data
                    $_SESSION['username'] = $username;
                    $_SESSION['first_name'] = $first_name;
                    
                    // Refresh user data
                    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
                    $stmt->execute([$userId]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                }
            }
        } catch (PDOException $e) {
            $error = 'Erreur lors de la mise à jour du profil: ' . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

        <!-- Include sidebar -->
        <?php include 'includes/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h2><i class="fas fa-user me-2" style="color: #E91E63;"></i>Mon Profil</h2>
                <a href="dashboard.php" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>Retour au tableau de bord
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

                <!-- Profile Form -->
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

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="current_password" class="form-label fw-bold">Mot de passe actuel (pour changer de mot de passe)</label>
                                            <input type="password" class="form-control" id="current_password" name="current_password">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="new_password" class="form-label fw-bold">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                                            <input type="password" class="form-control" id="new_password" name="new_password">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="confirm_password" class="form-label fw-bold">Confirmer le nouveau mot de passe</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-user-circle me-2" style="color: #E91E63;"></i>Informations</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <i class="fas fa-user-circle mb-3" style="font-size: 4rem; color: #E91E63;"></i>
                                        <h5><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h5>
                                        <p class="text-muted"><?= htmlspecialchars($user['username']) ?></p>
                                        <p class="text-muted small">
                                            Rôle: <span class="badge bg-primary"><?= ucfirst($user['role']) ?></span>
                                        </p>
                                        <p class="text-muted small">
                                            Membre depuis: <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                                        </p>
                                        <?php if ($user['last_login']): ?>
                                            <p class="text-muted small">
                                                Dernière connexion: <?= date('d/m/Y H:i', strtotime($user['last_login'])) ?>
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
                                            <i class="fas fa-save me-2"></i>Mettre à jour le profil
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
<?php include 'includes/footer.php'; ?>