<?php
// API: Vote on Complaint
header('Content-Type: application/json');

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Only POST requests allowed']);
    exit();
}

try {
    $user = getCurrentUser();
    $complaint_id = intval($_POST['complaint_id'] ?? 0);
    
    if ($complaint_id <= 0) {
        throw new Exception('Invalid complaint ID');
    }
    
    // Check if complaint exists
    $sql = "SELECT id FROM complaints WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $complaint_id);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows === 0) {
        throw new Exception('Complaint not found');
    }
    
    // Check if already voted
    if (hasUserVoted($user['id'], $complaint_id)) {
        // Remove vote
        $sql = "DELETE FROM votes WHERE user_id = ? AND complaint_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ii', $user['id'], $complaint_id);
        $stmt->execute();
        
        $action = 'removed';
    } else {
        // Add vote
        $sql = "INSERT INTO votes (user_id, complaint_id) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ii', $user['id'], $complaint_id);
        
        if (!$stmt->execute()) {
            throw new Exception('Failed to add vote');
        }
        
        $action = 'added';
    }
    
    // Get updated vote count
    $sql = "SELECT COUNT(*) AS vote_count FROM votes WHERE complaint_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $complaint_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    // Update priority score
    calculatePriorityScore($complaint_id);
    
    // Update votes count in complaints table
    $sql = "UPDATE complaints SET votes = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $result['vote_count'], $complaint_id);
    $stmt->execute();
    
    echo json_encode([
        'success' => true,
        'message' => 'Vote ' . $action,
        'vote_count' => $result['vote_count'],
        'has_voted' => ($action === 'added')
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
