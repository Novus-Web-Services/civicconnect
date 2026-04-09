<?php
require_once 'config/db.php';
require_once 'includes/auth.php';

$hash = '$2y$10$8O.9Lja5DdP0eWDsWjB7d.EJ8rY8W7q1qF2N7mK3pP5w8H6X2K0q6';
$result = verifyPassword('password', $hash);
echo 'Password verification result: ' . ($result ? 'TRUE' : 'FALSE') . PHP_EOL;

// Test database connection
if ($conn->connect_error) {
    echo 'Database connection failed: ' . $conn->connect_error . PHP_EOL;
} else {
    echo 'Database connection successful' . PHP_EOL;
}

// Test user query
$sql = "SELECT * FROM users WHERE email = ? AND status = 'active'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email = 'patelayush349@gmail.com');
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo 'User found: ' . $user['name'] . ' (' . $user['email'] . ')' . PHP_EOL;
    echo 'Password hash: ' . $user['password'] . PHP_EOL;
} else {
    echo 'User not found' . PHP_EOL;
}
?>