<?php
// unarchive.php - Restore an archived message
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
        
        $stmt = $db->prepare("UPDATE messages SET status = 'read' WHERE id = ?");
        $stmt->execute([$message_id]);
        
        header('Location: view.php?id=' . $message_id . '&success=unarchived');
        exit();
    } catch (PDOException $e) {
        header('Location: view.php?id=' . $message_id . '&error=unarchive_failed');
        exit();
    }
}

header('Location: index.php');
exit();
?>
