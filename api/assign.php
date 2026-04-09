<?php
// API: Assign Complaint
header('Content-Type: application/json');

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Only POST requests allowed']);
    exit();
}

try {
    $user = getCurrentUser();
    $complaint_id = intval($_POST['complaint_id'] ?? 0);
    $authority_id = intval($_POST['authority_id'] ?? 0);
    
    if ($complaint_id <= 0 || $authority_id <= 0) {
        throw new Exception('Invalid complaint or authority ID');
    }
    
    // Check if complaint exists
    $sql = "SELECT id FROM complaints WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $complaint_id);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows === 0) {
        throw new Exception('Complaint not found');
    }
    
    // Check if authority exists
    $sql = "SELECT id FROM users WHERE id = ? AND role = 'authority' AND status = 'active'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $authority_id);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows === 0) {
        throw new Exception('Authority not found');
    }
    
    // Update complaint assignment
    $sql = "UPDATE complaints SET assigned_to = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $authority_id, $complaint_id);
    
    if (!$stmt->execute()) {
        throw new Exception('Failed to assign complaint');
    }
    
    // Create assignment record
    $sql = "INSERT INTO assignments (complaint_id, authority_id, assigned_by) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iii', $complaint_id, $authority_id, $user['id']);
    $stmt->execute();
    
    // Get authority info
    $sql = "SELECT name FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $authority_id);
    $stmt->execute();
    $authority = $stmt->get_result()->fetch_assoc();
    
    // Create notification for authority
    $complaint = getComplaint($complaint_id);
    createNotification($authority_id, $complaint_id, "New complaint assigned: " . $complaint['title'], 'assignment');
    
    echo json_encode([
        'success' => true,
        'message' => 'Complaint assigned successfully to ' . $authority['name']
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
