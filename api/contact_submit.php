<?php
// API endpoint for handling contact form submissions
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

require_once '../config/database.php';

// Get form data
$type = isset($_POST['type']) ? $_POST['type'] : '';
$first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
$last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Partnership specific fields
$company_name = isset($_POST['company_name']) ? trim($_POST['company_name']) : '';
$company_website = isset($_POST['company_website']) ? trim($_POST['company_website']) : '';
$partnership_type = isset($_POST['partnership_type']) ? trim($_POST['partnership_type']) : '';
$budget_range = isset($_POST['budget_range']) ? trim($_POST['budget_range']) : '';

// Validation
$errors = [];

if (empty($first_name)) {
    $errors[] = 'Le prénom est obligatoire';
}

if (empty($last_name)) {
    $errors[] = 'Le nom est obligatoire';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Une adresse email valide est obligatoire';
}

if (empty($message)) {
    $errors[] = 'Le message est obligatoire';
}

// Partnership specific validation
if ($type === 'partnership') {
    if (empty($phone)) {
        $errors[] = 'Le téléphone est obligatoire pour les partenariats';
    }
    if (empty($company_name)) {
        $errors[] = 'Le nom de l\'entreprise est obligatoire';
    }
    if (empty($partnership_type)) {
        $errors[] = 'Le type de partenariat est obligatoire';
    }
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    exit;
}

try {
    $database = new Database();
    $db = $database->connect();
    
    // Insert message into database
    $sql = "INSERT INTO messages (
        type, first_name, last_name, email, phone, subject, message,
        company_name, company_website, partnership_type, budget_range,
        status, created_at
    ) VALUES (
        :type, :first_name, :last_name, :email, :phone, :subject, :message,
        :company_name, :company_website, :partnership_type, :budget_range,
        'new', CURRENT_TIMESTAMP
    )";
    
    $stmt = $db->prepare($sql);
    $stmt->bindValue(':type', $type, PDO::PARAM_STR);
    $stmt->bindValue(':first_name', $first_name, PDO::PARAM_STR);
    $stmt->bindValue(':last_name', $last_name, PDO::PARAM_STR);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->bindValue(':phone', $phone, PDO::PARAM_STR);
    $stmt->bindValue(':subject', $subject, PDO::PARAM_STR);
    $stmt->bindValue(':message', $message, PDO::PARAM_STR);
    $stmt->bindValue(':company_name', $company_name, PDO::PARAM_STR);
    $stmt->bindValue(':company_website', $company_website, PDO::PARAM_STR);
    $stmt->bindValue(':partnership_type', $partnership_type, PDO::PARAM_STR);
    $stmt->bindValue(':budget_range', $budget_range, PDO::PARAM_STR);
    
    if ($stmt->execute()) {
        $success_message = $type === 'partnership' 
            ? 'Votre proposition de partenariat a été envoyée avec succès. Nous vous contacterons dans les plus brefs délais.'
            : 'Votre message a été envoyé avec succès. Merci de nous avoir contactés!';
        
        echo json_encode([
            'success' => true, 
            'message' => $success_message,
            'message_id' => $db->lastInsertId()
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement du message']);
    }
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Une erreur technique s\'est produite. Veuillez réessayer plus tard.']);
}
?>
