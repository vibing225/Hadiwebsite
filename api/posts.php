<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../config/database.php';
require_once '../config/config.php';

try {
    $database = new Database();
    $db = $database->connect();
    
    // Get published posts
    $stmt = $db->prepare("
        SELECT p.*, c.name as category_name, u.first_name, u.last_name
        FROM posts p 
        LEFT JOIN categories c ON p.category_id = c.id 
        LEFT JOIN users u ON p.author_id = u.id 
        WHERE p.status = 'published'
        ORDER BY p.created_at DESC
    ");
    $stmt->execute();
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format the response
    $response = [
        'success' => true,
        'count' => count($posts),
        'posts' => []
    ];
    
    foreach ($posts as $post) {
        $response['posts'][] = [
            'id' => $post['id'],
            'title' => $post['title'],
            'excerpt' => $post['excerpt'],
            'content' => $post['content'],
            'featured_image' => $post['featured_image'] ? BASE_URL . '/' . $post['featured_image'] : null,
            'category' => $post['category_name'],
            'author' => trim($post['first_name'] . ' ' . $post['last_name']) ?: $post['first_name'] ?: 'Admin',
            'date' => date('d F Y', strtotime($post['created_at'])),
            'date_raw' => $post['created_at']
        ];
    }
    
    echo json_encode($response);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ]);
}
?>