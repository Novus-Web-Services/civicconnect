<?php
// API: Add Complaint
header('Content-Type: application/json');

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole('citizen');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Only POST requests allowed']);
    exit();
}

$user = getCurrentUser();

try {
    $title = sanitizeInput($_POST['title'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0);
    $location_address = sanitizeInput($_POST['location_address'] ?? '');
    $location_lat = floatval($_POST['location_lat'] ?? 0);
    $location_lng = floatval($_POST['location_lng'] ?? 0);
    
    // Validation
    if (empty($title) || empty($description) || $category_id <= 0) {
        throw new Exception('Title, description, and category are required');
    }
    
    if (strlen($title) < 5 || strlen($title) > 200) {
        throw new Exception('Title must be between 5 and 200 characters');
    }
    
    if (strlen($description) < 10) {
        throw new Exception('Description must be at least 10 characters');
    }
    
    // Handle file upload
    $image_file = '';
    if (!empty($_FILES['image']['name'])) {
        $file = $_FILES['image'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($file['type'], $allowed_types)) {
            throw new Exception('Only JPEG, PNG, and GIF images are allowed');
        }
        
        if ($file['size'] > $max_size) {
            throw new Exception('File size must not exceed 5MB');
        }
        
        // Create uploads directory if not exists
        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0755, true);
        }
        
        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $image_file = 'complaint_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
        $upload_path = UPLOAD_DIR . $image_file;
        
        if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
            throw new Exception('Failed to upload image');
        }
    }
    
    // Insert complaint
    $sql = "INSERT INTO complaints (user_id, category_id, title, description, location_address, location_lat, location_lng, image, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iisssdds', 
        $user['id'], 
        $category_id, 
        $title, 
        $description, 
        $location_address, 
        $location_lat, 
        $location_lng, 
        $image_file
    );
    
    if (!$stmt->execute()) {
        throw new Exception('Failed to insert complaint: ' . $stmt->error);
    }
    
    $complaint_id = $stmt->insert_id;
    
    // Create notification for admins
    $admin_sql = "SELECT id FROM users WHERE role = 'admin'";
    $admin_result = $conn->query($admin_sql);
    
    while ($admin = $admin_result->fetch_assoc()) {
        createNotification($admin['id'], $complaint_id, "New complaint: " . $title, 'system');
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Complaint submitted successfully',
        'complaint_id' => $complaint_id,
        'redirect' => BASE_URL . 'citizen/view_complaint.php?id=' . $complaint_id
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
