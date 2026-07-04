<?php
// Secure session handling with enhanced security
if (session_status() == PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS
    ini_set('session.use_strict_mode', 1);
    session_start();
}

// Input sanitization functions
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Validate email
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Validate username
function validate_username($username) {
    return preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username);
}

/**
 * Web path to the admin folder (e.g. /admin or /Miss/admin).
 * Used so redirects and links work from admin/ subfolders when deployed online.
 * Now uses centralized configuration from config.php
 */
function admin_base_path() {
    return ADMIN_PATH;
}

/**
 * Redirect to a path under the admin root (always absolute from site root).
 */
function admin_redirect($relativePath) {
    $relativePath = ltrim(str_replace('\\', '/', $relativePath), '/');
    header('Location: ' . admin_base_path() . '/' . $relativePath);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        admin_redirect('login.php');
    }
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isEditor() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'editor';
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        admin_redirect('dashboard.php');
    }
}

function getCurrentUser() {
    if (isLoggedIn()) {
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'role' => $_SESSION['role']
        ];
    }
    return null;
}

// Function to get user by ID with validation
function getUserById($id) {
    if (!is_numeric($id) || $id <= 0) {
        return false;
    }
    
    require_once '../config/database.php';
    try {
        $database = new Database();
        $db = $database->connect();
        $stmt = $db->prepare("SELECT id, username, email, first_name, last_name, role, created_at, last_login FROM users WHERE id = ? LIMIT 1");
        $stmt->bindValue(1, (int)$id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return false;
    }
}

// Login function with enhanced security
function login($username, $password) {
    if (empty($username) || empty($password)) {
        return false;
    }
    
    // Sanitize inputs
    $username = sanitize_input($username);
    
    // Validate inputs
    if (!validate_username($username) && !validate_email($username)) {
        return false;
    }
    
    require_once '../config/database.php';
    try {
        $database = new Database();
        $db = $database->connect();
        $stmt = $db->prepare("SELECT * FROM users WHERE (username = ? OR email = ?) LIMIT 1");
        $stmt->bindValue(1, $username, PDO::PARAM_STR);
        $stmt->bindValue(2, $username, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            // Check if account is locked
            if (isset($user['locked_until']) && strtotime($user['locked_until']) > time()) {
                return false;
            }
            
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_activity'] = time();
            
            // Force session save
            session_write_close();
            
            // Reopen session
            session_start();
            
            // Update last login
            $updateStmt = $db->prepare("UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE id = ?");
            $updateStmt->bindValue(1, $user['id'], PDO::PARAM_INT);
            $updateStmt->execute();
            
            // Reset failed attempts
            $resetStmt = $db->prepare("UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?");
            $resetStmt->bindValue(1, $user['id'], PDO::PARAM_INT);
            $resetStmt->execute();
            
            return true;
        } else {
            // Record failed attempt
            record_failed_login($username);
            return false;
        }
    } catch (PDOException $e) {
        return false;
    }
}

// Record failed login attempt
function record_failed_login($username) {
    require_once '../config/database.php';
    try {
        $database = new Database();
        $db = $database->connect();
        
        // Get user ID
        $stmt = $db->prepare("SELECT id, failed_attempts FROM users WHERE username = ? OR email = ?");
        $stmt->bindValue(1, $username, PDO::PARAM_STR);
        $stmt->bindValue(2, $username, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            $failed_attempts = ($user['failed_attempts'] ?? 0) + 1;
            $locked_until = null;
            
            // Lock account after 5 failed attempts
            if ($failed_attempts >= 5) {
                $locked_until = date('Y-m-d H:i:s', strtotime('+30 minutes'));
            }
            
            $updateStmt = $db->prepare("UPDATE users SET failed_attempts = ?, locked_until = ? WHERE id = ?");
            $updateStmt->bindValue(1, $failed_attempts, PDO::PARAM_INT);
            $updateStmt->bindValue(2, $locked_until, PDO::PARAM_STR);
            $updateStmt->bindValue(3, $user['id'], PDO::PARAM_INT);
            $updateStmt->execute();
        }
    } catch (PDOException $e) {
        // Silently fail
    }
}

function logout() {
    // Unset all session variables
    $_SESSION = array();
    
    // Delete session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy the session
    session_destroy();
    admin_redirect('login.php');
}

// Auto-logout after 2 hours
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 7200)) {
    logout();
}
$_SESSION['last_activity'] = time();
?>