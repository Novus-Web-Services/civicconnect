<?php
// API: Update Complaint Status
header('Content-Type: application/json');

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole(['authority', 'admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Only POST requests allowed']);
    exit();
}

try {
    $user = getCurrentUser();
    $complaint_id = intval($_POST['complaint_id'] ?? 0);
    $new_status = sanitizeInput($_POST['status'] ?? '');
    $remark = sanitizeInput($_POST['remark'] ?? '');
    
    if ($complaint_id <= 0) {
        throw new Exception('Invalid complaint ID');
    }
    
    $valid_statuses = ['pending', 'in_progress', 'resolved', 'rejected'];
    if (!in_array($new_status, $valid_statuses)) {
        throw new Exception('Invalid status');
    }
    
    // Get complaint
    $complaint = getComplaint($complaint_id);
    if (!$complaint) {
        throw new Exception('Complaint not found');
    }
    
    // Check authorization for authority
    if (hasRole('authority') && $complaint['assigned_to'] !== $user['id']) {
        throw new Exception('You are not authorized to update this complaint');
    }
    
    // Handle proof images
    $before_image = '';
    $after_image = '';
    
    if (!empty($_FILES['before_image']['name'])) {
        $file = $_FILES['before_image'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        
        if (!in_array($file['type'], $allowed_types)) {
            throw new Exception('Invalid before image format');
        }
        
        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0755, true);
        }
        
        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $before_image = 'before_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
        move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $before_image);
    }
    
    if (!empty($_FILES['after_image']['name'])) {
        $file = $_FILES['after_image'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        
        if (!in_array($file['type'], $allowed_types)) {
            throw new Exception('Invalid after image format');
        }
        
        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0755, true);
        }
        
        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $after_image = 'after_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
        move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $after_image);
    }
    
    // Update complaint status
    $sql = "UPDATE complaints SET status = ?, updated_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('si', $new_status, $complaint_id);
    
    if (!$stmt->execute()) {
        throw new Exception('Failed to update complaint');
    }
    
    // Add remark if provided
    if (!empty($remark)) {
        $sql = "INSERT INTO remarks (complaint_id, user_id, remark, before_image, after_image) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('iisss', $complaint_id, $user['id'], $remark, $before_image, $after_image);
        $stmt->execute();
    }
    
    // Create notification for complainant
    $notification_message = "Complaint status updated to: " . ucfirst(str_replace('_', ' ', $new_status));
    createNotification($complaint['user_id'], $complaint_id, $notification_message, 'status_update');
    
    echo json_encode([
        'success' => true,
        'message' => 'Complaint status updated successfully'
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
