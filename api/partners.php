<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../config/config.php';

try {
    $database = new Database();
    $db = $database->connect();
    
    // Get active partners ordered by display_order
    $stmt = $db->query("SELECT * FROM partners WHERE is_active = 1 ORDER BY display_order ASC, created_at DESC");
    $partners = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Add full URL to logo path using BASE_URL from config
    foreach ($partners as &$partner) {
        if ($partner['logo']) {
            $partner['logo_url'] = BASE_URL . '/' . $partner['logo'];
        } else {
            $partner['logo_url'] = null;
        }
    }
    
    echo json_encode([
        'success' => true,
        'data' => $partners
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
