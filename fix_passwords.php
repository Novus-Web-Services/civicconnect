<?php
require_once 'config/db.php';

$correct_hash = password_hash('password', PASSWORD_BCRYPT);
echo "Generated hash: $correct_hash\n";
echo "Hash length: " . strlen($correct_hash) . "\n";

// Update all users with the correct hash
$sql = "UPDATE users SET password = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $correct_hash);

if ($stmt->execute()) {
    echo "Passwords updated successfully!\n";
} else {
    echo "Error updating passwords: " . $conn->error . "\n";
}

$stmt->close();
$conn->close();
?>