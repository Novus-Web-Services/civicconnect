<?php
require_once 'config/db.php';
require_once 'includes/auth.php';

// Get the hash from database
$sql = 'SELECT password FROM users WHERE email = ?';
$stmt = $conn->prepare($sql);
$email = 'patelayush349@gmail.com';
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    $hash = $user['password'];
    $verify = verifyPassword('password', $hash);
    echo 'Password verification: ' . ($verify ? 'SUCCESS' : 'FAILED') . PHP_EOL;
    echo 'Hash: ' . $hash . PHP_EOL;
} else {
    echo 'User not found' . PHP_EOL;
}
?>