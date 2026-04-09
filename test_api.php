<?php
// Test script to check if the API is working
require_once 'config/db.php';
require_once 'includes/auth.php';

try {
    // Test the API query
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
        LIMIT 5
    ";

    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "API Test Results:\n";
    echo "Found " . count($complaints) . " complaints with location data\n\n";

    if (count($complaints) > 0) {
        echo "Sample complaint:\n";
        print_r($complaints[0]);
    } else {
        echo "No complaints with location data found. You may need to add some test data.\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>