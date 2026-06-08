<?php
// delete.php - Delete a message
require_once '../../config/database.php';
require_once '../auth.php';

requireLogin();
if (!isAdmin()) {
    admin_redirect('dashboard.php');
}

$message_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($message_id) {
    try {
        $database = new Database();
        $db = $database->connect();
        
        $stmt = $db->prepare("DELETE FROM messages WHERE id = ?");
        $stmt->execute([$message_id]);
        
        header('Location: index.php?success=deleted');
        exit();
    } catch (PDOException $e) {
        header('Location: index.php?error=delete_failed');
        exit();
    }
}

header('Location: index.php');
exit();
?>
