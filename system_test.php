<?php
// Comprehensive test script for CivicConnect
require_once 'config/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

echo "=== CivicConnect System Test ===\n\n";

// Test 1: Database Connection
echo "1. Database Connection: ";
try {
    $stmt = $conn->prepare("SELECT 1");
    $stmt->execute();
    echo "✓ PASSED\n";
} catch (Exception $e) {
    echo "✗ FAILED: " . $e->getMessage() . "\n";
}

// Test 2: PDO Connection
echo "2. PDO Connection: ";
try {
    $stmt = $pdo->prepare("SELECT 1");
    $stmt->execute();
    echo "✓ PASSED\n";
} catch (Exception $e) {
    echo "✗ FAILED: " . $e->getMessage() . "\n";
}

// Test 3: Categories
echo "3. Categories: ";
try {
    $categories = getCategories();
    echo "✓ PASSED (" . count($categories) . " categories)\n";
} catch (Exception $e) {
    echo "✗ FAILED: " . $e->getMessage() . "\n";
}

// Test 4: Dashboard Stats
echo "4. Dashboard Stats: ";
try {
    $stats = getDashboardStats();
    echo "✓ PASSED (Total: " . $stats['total_complaints'] . ")\n";
} catch (Exception $e) {
    echo "✗ FAILED: " . $e->getMessage() . "\n";
}

// Test 5: Complaints Query
echo "5. Complaints Query: ";
try {
    $complaints = getComplaints(['limit' => 5]);
    echo "✓ PASSED (" . count($complaints) . " complaints found)\n";
} catch (Exception $e) {
    echo "✗ FAILED: " . $e->getMessage() . "\n";
}

// Test 6: API Endpoint Test
echo "6. API Endpoint (get_complaints.php): ";
try {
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
    echo "✓ PASSED (" . count($complaints) . " complaints with location)\n";
} catch (Exception $e) {
    echo "✗ FAILED: " . $e->getMessage() . "\n";
}

// Test 7: Authentication Functions
echo "7. Authentication Functions: ";
try {
    $isLoggedIn = isLoggedIn();
    echo "✓ PASSED (isLoggedIn: " . ($isLoggedIn ? 'true' : 'false') . ")\n";
} catch (Exception $e) {
    echo "✗ FAILED: " . $e->getMessage() . "\n";
}

// Test 8: File Permissions
echo "8. File Permissions: ";
$criticalFiles = [
    'index.php',
    'login.php',
    'register.php',
    'config/db.php',
    'includes/auth.php',
    'includes/functions.php',
    'api/get_complaints.php'
];

$allReadable = true;
foreach ($criticalFiles as $file) {
    if (!is_readable($file)) {
        echo "✗ FAILED: $file not readable\n";
        $allReadable = false;
    }
}

if ($allReadable) {
    echo "✓ PASSED (All critical files readable)\n";
}

// Test 9: Directory Permissions
echo "9. Directory Permissions: ";
$criticalDirs = [
    'uploads/complaints',
    'assets/css',
    'assets/js',
    'api',
    'admin',
    'authority',
    'citizen'
];

$allWritable = true;
foreach ($criticalDirs as $dir) {
    if (!is_dir($dir) || !is_writable($dir)) {
        echo "✗ FAILED: $dir not writable or doesn't exist\n";
        $allWritable = false;
    }
}

if ($allWritable) {
    echo "✓ PASSED (All critical directories exist and writable)\n";
}

echo "\n=== Test Complete ===\n";
echo "If all tests passed, the system should be working correctly.\n";
echo "If any tests failed, check the error messages above.\n";
?>