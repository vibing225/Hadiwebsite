<?php
// setup_admin.php - First-time admin setup when no users exist
require_once '../config/database.php';
require_once 'auth.php';

try {
    $database = new Database();
    $db = $database->connect();
    
    // Check if any users exist
    $user_count = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    
    if ($user_count > 0) {
        admin_redirect('login.php');
    }
    
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $email = trim($_POST['email']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    
    // Validation
    if (strlen($username) < 3) {
        $error = "Le nom d'utilisateur doit contenir au moins 3 caractères";
    } elseif (strlen($password) < 8) {
        $error = "Le mot de passe doit contenir au moins 8 caractères";
    } elseif ($password !== $password_confirm) {
        $error = "Les mots de passe ne correspondent pas";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Adresse email invalide";
    } else {
        try {
            // Create the first admin user
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $db->prepare("INSERT INTO users (username, password, email, role, first_name, last_name, created_at) 
                                 VALUES (?, ?, ?, 'admin', ?, ?, CURRENT_TIMESTAMP)");
            $stmt->execute([$username, $password_hash, $email, $first_name, $last_name]);
            
            $success = true;
            
        } catch (PDOException $e) {
            $error = "Erreur lors de la création du compte : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuration Admin - Premier Compte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="admin-style.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #fce4ec 0%, #f8bbd0 50%, #f48fb1 100%);
            min-height: 100vh;
        }
        .setup-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(233, 30, 99, 0.2);
            max-width: 500px;
            margin: 50px auto;
            padding: 40px;
        }
        .setup-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .setup-header i {
            font-size: 4rem;
            color: #E91E63;
            margin-bottom: 15px;
        }
        .setup-header h2 {
            color: #333;
            font-weight: 600;
        }
        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px;
        }
        .form-control:focus {
            border-color: #E91E63;
            box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.2);
        }
        .btn-pink {
            background: linear-gradient(135deg, #E91E63 0%, #C2185B 100%);
            border: none;
            color: white;
            padding: 14px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            width: 100%;
        }
        .btn-pink:hover {
            background: linear-gradient(135deg, #C2185B 0%, #AD1457 100%);
            color: white;
        }
        .alert-box {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .success-box {
            background: #d4edda;
            border: 1px solid #28a745;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
        }
        .success-box i {
            font-size: 5rem;
            color: #28a745;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="setup-card">
            <?php if ($success): ?>
                <div class="success-box">
                    <i class="fas fa-check-circle"></i>
                    <h3 class="mb-3">Compte Admin Créé!</h3>
                    <p class="mb-4">Votre compte administrateur a été créé avec succès. Vous pouvez maintenant vous connecter.</p>
                    <a href="login.php" class="btn btn-pink">
                        <i class="fas fa-sign-in-alt me-2"></i>Se Connecter
                    </a>
                </div>
            <?php else: ?>
                <div class="setup-header">
                    <i class="fas fa-user-shield"></i>
                    <h2>Première Configuration</h2>
                    <p class="text-muted">Créez votre compte administrateur</p>
                </div>
                
                <div class="alert-box">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Bienvenue!</strong> C'est la première fois que vous configurez le site. Créez votre compte admin ci-dessous.
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Prénom</label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nom</label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nom d'utilisateur</label>
                        <input type="text" name="username" class="form-control" required minlength="3">
                        <small class="text-muted">Minimum 3 caractères</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mot de passe</label>
                        <input type="password" name="password" class="form-control" required minlength="8">
                        <small class="text-muted">Minimum 8 caractères</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirm" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-pink">
                        <i class="fas fa-user-plus me-2"></i>Créer le Compte Admin
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
