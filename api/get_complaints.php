<?php
require_once '../config/db.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');

try {
    // Get all complaints with location data
    $query = "
        SELECT
            c.id,
            c.title,
            c.description,
            c.status,
            c.location_lat as latitude,
            c.location_lng as longitude,
            c.created_at,
            c.image,
            cat.name as category_name,
            cat.id as category_id,
            u.name as complainant_name,
            COALESCE(v.vote_count, 0) as vote_count
        FROM complaints c
        LEFT JOIN categories cat ON c.category_id = cat.id
        LEFT JOIN users u ON c.user_id = u.id
        LEFT JOIN (
            SELECT complaint_id, COUNT(*) as vote_count
            FROM votes
            GROUP BY complaint_id
        ) v ON c.id = v.complaint_id
        WHERE c.location_lat IS NOT NULL AND c.location_lng IS NOT NULL
        ORDER BY c.created_at DESC
    ";

    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'complaints' => $complaints
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to load complaints: ' . $e->getMessage()
    ]);
}
?>