<?php
// Authentication functions
session_start();

require_once __DIR__ . '/../config/db.php';

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

// Get current user info
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    global $conn;
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT * FROM users WHERE id = ? AND status = 'active'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->num_rows > 0 ? $result->fetch_assoc() : null;
}

// Check user role
function hasRole($required_role) {
    if (!isLoggedIn()) {
        return false;
    }
    
    $current_user = getCurrentUser();
    if (!$current_user) {
        return false;
    }
    
    if (is_array($required_role)) {
        return in_array($current_user['role'], $required_role);
    }
    
    return $current_user['role'] === $required_role;
}

// Require login
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: ' . BASE_URL . 'login.php');
        exit();
    }
}

// Require specific role
function requireRole($role) {
    requireLogin();
    
    if (!hasRole($role)) {
        header('Location: ' . BASE_URL . 'index.php');
        exit();
    }
}

// Check session timeout
if (isLoggedIn()) {
    if (!isset($_SESSION['last_activity'])) {
        $_SESSION['last_activity'] = time();
    } else if ((time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
        session_destroy();
        header('Location: ' . BASE_URL . 'login.php?expired=1');
        exit();
    }
    $_SESSION['last_activity'] = time();
}

// Hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

// Verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Sanitize input
function sanitizeInput($input) {
    global $conn;
    return htmlspecialchars(trim($conn->real_escape_string($input)));
}
