<?php
// Utility Functions

require_once __DIR__ . '/../config/db.php';

// Get all categories
function getCategories() {
    global $conn;
    $sql = "SELECT * FROM categories ORDER BY weight DESC, name ASC";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get category by ID
function getCategory($category_id) {
    global $conn;
    $sql = "SELECT * FROM categories WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Get complaint by ID
function getComplaint($complaint_id) {
    global $conn;
    $sql = "SELECT c.*, 
                   u.name AS complainant_name, u.email AS complainant_email, u.phone,
                   cat.name AS category_name,
                   a.name AS assigned_to_name, a.phone AS authority_phone
            FROM complaints c
            LEFT JOIN users u ON c.user_id = u.id
            LEFT JOIN categories cat ON c.category_id = cat.id
            LEFT JOIN users a ON c.assigned_to = a.id
            WHERE c.id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $complaint_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Get all complaints with filters
function getComplaints($filters = []) {
    global $conn;
    
    $sql = "SELECT c.*, 
                   u.name AS complainant_name,
                   cat.name AS category_name,
                   a.name AS assigned_to_name,
                   COUNT(DISTINCT v.id) AS vote_count
            FROM complaints c
            LEFT JOIN users u ON c.user_id = u.id
            LEFT JOIN categories cat ON c.category_id = cat.id
            LEFT JOIN users a ON c.assigned_to = a.id
            LEFT JOIN votes v ON c.id = v.complaint_id
            WHERE 1=1";
    
    $params = [];
    $types = "";
    
    if (!empty($filters['status'])) {
        $sql .= " AND c.status = ?";
        $params[] = $filters['status'];
        $types .= "s";
    }
    
    if (!empty($filters['category_id'])) {
        $sql .= " AND c.category_id = ?";
        $params[] = $filters['category_id'];
        $types .= "i";
    }
    
    if (!empty($filters['city'])) {
        $sql .= " AND (u.city = ? OR c.location_address LIKE ?)";
        $params[] = $filters['city'];
        $params[] = '%' . $filters['city'] . '%';
        $types .= "ss";
    }
    
    if (!empty($filters['user_id'])) {
        $sql .= " AND c.user_id = ?";
        $params[] = $filters['user_id'];
        $types .= "i";
    }
    
    if (!empty($filters['assigned_to'])) {
        $sql .= " AND c.assigned_to = ?";
        $params[] = $filters['assigned_to'];
        $types .= "i";
    }
    
    if (!empty($filters['search'])) {
        $sql .= " AND (c.title LIKE ? OR c.description LIKE ?)";
        $params[] = '%' . $filters['search'] . '%';
        $params[] = '%' . $filters['search'] . '%';
        $types .= "ss";
    }
    
    $sql .= " GROUP BY c.id";
    
    // Sorting
    $order_by = !empty($filters['sort_by']) ? $filters['sort_by'] : 'c.created_at';
    $order_dir = !empty($filters['sort_dir']) ? $filters['sort_dir'] : 'DESC';
    $sql .= " ORDER BY " . $order_by . " " . $order_dir;
    
    // Pagination
    if (!empty($filters['limit'])) {
        $offset = !empty($filters['offset']) ? $filters['offset'] : 0;
        $sql .= " LIMIT ?, ?";
        $params[] = $offset;
        $params[] = $filters['limit'];
        $types .= "ii";
    }
    
    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Get complaints count
function getComplaintsCount($status = null) {
    global $conn;
    
    if ($status) {
        $sql = "SELECT COUNT(*) AS count FROM complaints WHERE status = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $status);
    } else {
        $sql = "SELECT COUNT(*) AS count FROM complaints";
        $stmt = $conn->prepare($sql);
    }
    
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['count'];
}

// Get statistics for dashboard
function getDashboardStats() {
    global $conn;
    
    $stats = [];
    
    // Total complaints
    $sql = "SELECT COUNT(*) AS count FROM complaints";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $stats['total_complaints'] = $stmt->get_result()->fetch_assoc()['count'];
    
    // Pending
    $sql = "SELECT COUNT(*) AS count FROM complaints WHERE status = 'pending'";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $stats['pending'] = $stmt->get_result()->fetch_assoc()['count'];
    
    // In Progress
    $sql = "SELECT COUNT(*) AS count FROM complaints WHERE status = 'in_progress'";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $stats['in_progress'] = $stmt->get_result()->fetch_assoc()['count'];
    
    // Resolved
    $sql = "SELECT COUNT(*) AS count FROM complaints WHERE status = 'resolved'";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $stats['resolved'] = $stmt->get_result()->fetch_assoc()['count'];
    
    // Rejected
    $sql = "SELECT COUNT(*) AS count FROM complaints WHERE status = 'rejected'";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $stats['rejected'] = $stmt->get_result()->fetch_assoc()['count'];
    
    // Total votes
    $sql = "SELECT COUNT(*) AS count FROM votes";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $stats['total_votes'] = $stmt->get_result()->fetch_assoc()['count'];
    
    // Total users
    $sql = "SELECT COUNT(*) AS count FROM users WHERE status = 'active' AND role = 'citizen'";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $stats['total_citizens'] = $stmt->get_result()->fetch_assoc()['count'];
    
    // Complaints by category
    $sql = "SELECT cat.name, COUNT(c.id) AS count 
            FROM complaints c 
            LEFT JOIN categories cat ON c.category_id = cat.id 
            GROUP BY c.category_id 
            ORDER BY count DESC 
            LIMIT 5";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $stats['by_category'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    return $stats;
}

// Calculate priority score
function calculatePriorityScore($complaint_id) {
    global $conn;
    
    $complaint = getComplaint($complaint_id);
    if (!$complaint) return 0;
    
    // Get vote count
    $sql = "SELECT COUNT(*) AS vote_count FROM votes WHERE complaint_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $complaint_id);
    $stmt->execute();
    $votes = $stmt->get_result()->fetch_assoc()['vote_count'];
    
    // Calculate days old
    $created_time = strtotime($complaint['created_at']);
    $current_time = time();
    $days_old = ceil(($current_time - $created_time) / 86400);
    
    // Get category weight
    $category = getCategory($complaint['category_id']);
    $weight = $category['weight'] ?? 1;
    
    // Priority = (votes * 5) + (days_old * 2) + (weight * 3)
    $priority = ($votes * 5) + ($days_old * 2) + ($weight * 3);
    
    // Update priority in database
    $sql = "UPDATE complaints SET priority_score = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $priority, $complaint_id);
    $stmt->execute();
    
    return $priority;
}

// Get complaints near location
function getNearbyComplaints($lat, $lng, $distance_km = 5) {
    global $conn;
    
    // Using Haversine formula approximation
    $sql = "SELECT c.*, 
                   u.name AS complainant_name,
                   cat.name AS category_name,
                   (6371 * 2 * ASIN(SQRT(
                       POWER(SIN(RADIANS(? - c.location_lat) / 2), 2) +
                       COS(RADIANS(c.location_lat)) * COS(RADIANS(?)) *
                       POWER(SIN(RADIANS(? - c.location_lng) / 2), 2)
                   ))) AS distance
            FROM complaints c
            LEFT JOIN users u ON c.user_id = u.id
            LEFT JOIN categories cat ON c.category_id = cat.id
            WHERE c.location_lat IS NOT NULL AND c.location_lng IS NOT NULL
            HAVING distance <= ?
            ORDER BY distance ASC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("dddd", $lat, $lat, $lng, $distance_km);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Check if user has voted on complaint
function hasUserVoted($user_id, $complaint_id) {
    global $conn;
    
    $sql = "SELECT id FROM votes WHERE user_id = ? AND complaint_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $complaint_id);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

// Get remarks for complaint
function getRemarks($complaint_id) {
    global $conn;
    
    $sql = "SELECT r.*, u.name AS officer_name 
            FROM remarks r
            LEFT JOIN users u ON r.user_id = u.id
            WHERE r.complaint_id = ?
            ORDER BY r.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $complaint_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Create notification
function createNotification($user_id, $complaint_id, $message, $type = 'system') {
    global $conn;
    
    $sql = "INSERT INTO notifications (user_id, complaint_id, message, type) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiss", $user_id, $complaint_id, $message, $type);
    return $stmt->execute();
}

// Get user notifications
function getUserNotifications($user_id, $limit = 10) {
    global $conn;
    
    $sql = "SELECT n.*, c.title AS complaint_title
            FROM notifications n
            LEFT JOIN complaints c ON n.complaint_id = c.id
            WHERE n.user_id = ?
            ORDER BY n.created_at DESC
            LIMIT ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Format date
function formatDate($date) {
    return date('d M Y, h:i A', strtotime($date));
}

// Format file size
function formatFileSize($bytes) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= (1 << (10 * $pow));
    return round($bytes, 2) . ' ' . $units[$pow];
}

// Get status badge color
function getStatusBadgeClass($status) {
    switch ($status) {
        case 'pending':
            return 'badge-danger';
        case 'in_progress':
            return 'badge-warning';
        case 'resolved':
            return 'badge-success';
        case 'rejected':
            return 'badge-secondary';
        default:
            return 'badge-light';
    }
}
