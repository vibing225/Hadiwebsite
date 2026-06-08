<?php
// social_stats.php - API endpoint to get social media follower counts
header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

require_once '../config/database.php';

try {
    $database = new Database();
    $db = $database->connect();
    
    // Get all social media stats
    $stmt = $db->query("SELECT platform, followers, profile_url, is_active FROM social_media WHERE is_active = 1");
    $social_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $data = [
        'tiktok' => 0,
        'instagram' => 0,
        'facebook' => 0
    ];
    
    foreach ($social_data as $row) {
        $platform = strtolower($row['platform']);
        if (isset($data[$platform])) {
            $data[$platform] = (int)$row['followers'];
        }
    }
    
    echo json_encode([
        'success' => true,
        'data' => $data
    ]);
    
} catch (PDOException $e) {
    // Return default values if database error
    echo json_encode([
        'success' => true,
        'data' => [
            'tiktok' => 0,
            'instagram' => 0,
            'facebook' => 0,
            'twitter' => 0,
            'youtube' => 0
        ]
    ]);
}
?>
