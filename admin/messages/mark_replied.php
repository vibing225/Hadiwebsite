<?php
// mark_replied.php - Mark a message as replied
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
        
        $stmt = $db->prepare("UPDATE messages SET status = 'replied', replied_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$message_id]);
        
        header('Location: view.php?id=' . $message_id . '&success=replied');
        exit();
    } catch (PDOException $e) {
        header('Location: view.php?id=' . $message_id . '&error=mark_replied_failed');
        exit();
    }
}

header('Location: index.php');
exit();
?>
