<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../config/config.php';

try {
    $database = new Database();
    $db = $database->connect();
    
    // Get active carousel images ordered by display_order
    $stmt = $db->query("SELECT * FROM carousel_images WHERE is_active = 1 ORDER BY display_order ASC, created_at DESC");
    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Add full URL to image path
    foreach ($images as &$image) {
        if ($image['image_path']) {
            $image['image_url'] = BASE_URL . '/' . $image['image_path'];
        } else {
            $image['image_url'] = null;
        }
    }
    
    echo json_encode([
        'success' => true,
        'data' => $images
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
