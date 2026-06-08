<?php
$page_title = "Créer un Utilisateur - Admin";
require_once '../../config/database.php';
require_once '../auth.php';

requireLogin();
if ($_SESSION['role'] !== 'admin') {
    admin_redirect('dashboard.php');
}

// Get database connection
$database = new Database();
$db = $database->connect();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    // Strict policy: accounts created from admin panel are editor-only
    $role = 'editor';
    
    // Validate required fields
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Le nom d\'utilisateur, l\'email et le mot de passe sont obligatoires';
    } elseif ($password !== $confirm_password) {
        $error = 'Les mots de passe ne correspondent pas';
    } else {
        try {
            // Check if username or email already exists
            $stmt = $db->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if ($stmt->rowCount() > 0) {
                $error = 'Un utilisateur avec ce nom d\'utilisateur ou email existe déjà';
            } else {
                // Hash the password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                $stmt = $db->prepare("INSERT INTO users (username, email, password, first_name, last_name, role) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$username, $email, $hashed_password, $first_name, $last_name, $role]);
                $success = 'Utilisateur créé avec succès';
                // Clear form data
                $_POST = [];
            }
        } catch (PDOException $e) {
            $error = 'Erreur lors de la création de l\'utilisateur: ' . $e->getMessage();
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
                <h2><i class="fas fa-user-plus me-2" style="color: #E91E63;"></i>Créer un Utilisateur</h2>
                <a href="index.php" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>Retour aux Utilisateurs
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

                <!-- Create User Form -->
                <div class="form-container">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-4">
                                    <label for="username" class="form-label fw-bold">Nom d'utilisateur *</label>
                                    <input type="text" class="form-control" id="username" name="username" 
                                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                                </div>

                                <div class="mb-4">
                                    <label for="email" class="form-label fw-bold">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="first_name" class="form-label fw-bold">Prénom</label>
                                            <input type="text" class="form-control" id="first_name" name="first_name" 
                                                   value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="last_name" class="form-label fw-bold">Nom</label>
                                            <input type="text" class="form-control" id="last_name" name="last_name" 
                                                   value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="password" class="form-label fw-bold">Mot de passe *</label>
                                            <input type="password" class="form-control" id="password" name="password" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="confirm_password" class="form-label fw-bold">Confirmer le mot de passe *</label>
                                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-user-tag me-2" style="color: #E91E63;"></i>Rôle</h5>
                                    </div>
                                    <div class="card-body">
                                        <p class="mb-0 text-muted">
                                            Les nouveaux comptes sont créés uniquement avec le rôle <strong>Éditeur</strong>.
                                        </p>
                                    </div>
                                </div>

                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-info-circle me-2" style="color: #E91E63;"></i>Informations</h5>
                                    </div>
                                    <div class="card-body">
                                        <p class="text-muted small">
                                            <strong>*</strong> Champs obligatoires
                                        </p>
                                        <p class="text-muted small">
                                            Les rôles permettent de contrôler les permissions
                                        </p>
                                    </div>
                                </div>

                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-cog me-2" style="color: #E91E63;"></i>Paramètres</h5>
                                    </div>
                                    <div class="card-body">
                                        <hr>

                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-user-plus me-2"></i>Créer l'utilisateur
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