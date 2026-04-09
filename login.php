<?php
// Login Page
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = "Login";

// If already logged in, redirect
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . 'index.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Email and password are required.';
    } else {
        // Check user in database
        $sql = "SELECT * FROM users WHERE email = ? AND status = 'active'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (verifyPassword($password, $user['password'])) {
                // Ensure role-specific email constraints
                if ($user['role'] === 'admin' && $user['email'] !== 'patelayush349@gmail.com') {
                    $error = 'Invalid admin credentials.';
                } elseif ($user['role'] === 'authority' && $user['email'] !== 'novus.web.service@gmail.com') {
                    $error = 'Invalid authority credentials.';
                } else {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['user_name'] = $user['name'];
                    
                    // Redirect based on role
                    if (!empty($_SESSION['redirect_after_login'])) {
                        $redirect = $_SESSION['redirect_after_login'];
                        unset($_SESSION['redirect_after_login']);
                        header('Location: ' . $redirect);
                    } else {
                        if ($user['role'] === 'admin') {
                            header('Location: ' . BASE_URL . 'admin/dashboard.php');
                        } elseif ($user['role'] === 'authority') {
                            header('Location: ' . BASE_URL . 'authority/dashboard.php');
                        } else {
                            header('Location: ' . BASE_URL . 'citizen/dashboard.php');
                        }
                    }
                    exit();
                }
            } else {
                $error = 'Invalid email or password.';
            }
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

if (isset($_GET['expired']) && $_GET['expired'] == 1) {
    $success = 'Session expired. Please login again.';
}
?>

<?php include __DIR__ . '/includes/header.php'; ?>
<?php include __DIR__ . '/includes/navbar.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="card-title text-center mb-4">
                        <i class="fas fa-sign-in-alt"></i> Login to CivicConnect
                    </h2>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-info alert-dismissible fade show">
                            <?php echo htmlspecialchars($success); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>
                    </form>
                    
                    <div class="text-center">
                        <p class="text-muted">Don't have an account? 
                            <a href="<?php echo BASE_URL; ?>register.php" class="text-decoration-none">Register here</a>
                        </p>
                    </div>
                    
                    <hr class="my-4">
                    <h6 class="text-center mb-3">Demo Credentials</h6>
                    <div class="bg-light p-3 rounded">
                        <small class="d-block"><strong>Citizen:</strong> john@civicconnect.com / password</small>
                        <small class="d-block"><strong>Authority:</strong> novus.web.service@gmail.com / password</small>
                        <small class="d-block"><strong>Admin:</strong> patelayush349@gmail.com / password</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
