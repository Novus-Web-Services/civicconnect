<?php
// Admin - Manage Users
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole('admin');

$page_title = "Manage Users";

// Get filters
$role_filter = $_GET['role'] ?? '';
$status_filter = $_GET['status'] ?? '';

$sql = "SELECT id, name, email, role, phone, city, status, created_at FROM users WHERE 1=1";
$params = [];
$types = "";

if ($role_filter && $role_filter !== 'all') {
    $sql .= " AND role = ?";
    $params[] = $role_filter;
    $types .= "s";
}

if ($status_filter && $status_filter !== 'all') {
    $sql .= " AND status = ?";
    $params[] = $status_filter;
    $types .= "s";
}

$sql .= " ORDER BY created_at DESC LIMIT 100";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get statistics
$sql = "SELECT role, COUNT(*) AS count, 
        SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS active,
        SUM(CASE WHEN status = 'banned' THEN 1 ELSE 0 END) AS banned
        FROM users GROUP BY role";
$stmt = $conn->prepare($sql);
$stmt->execute();
$role_stats = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        
        <div class="col-md-9">
            <h1 class="mb-4"><i class="fas fa-users"></i> Manage Users</h1>
            
            <!-- Statistics -->
            <div class="row mb-4">
                <?php foreach ($role_stats as $stat): ?>
                    <div class="col-md-4 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase"><?php echo ucfirst($stat['role']); ?></h6>
                                <h2 class="mb-2"><?php echo $stat['count']; ?></h2>
                                <small class="text-success">
                                    <i class="fas fa-check"></i> <?php echo $stat['active']; ?> Active
                                </small>
                                <?php if ($stat['banned'] > 0): ?>
                                    <small class="text-danger ms-2">
                                        <i class="fas fa-ban"></i> <?php echo $stat['banned']; ?> Banned
                                    </small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <select class="form-select" name="role">
                                <option value="all">All Roles</option>
                                <option value="citizen" <?php echo $role_filter === 'citizen' ? 'selected' : ''; ?>>Citizens</option>
                                <option value="authority" <?php echo $role_filter === 'authority' ? 'selected' : ''; ?>>Authorities</option>
                                <option value="admin" <?php echo $role_filter === 'admin' ? 'selected' : ''; ?>>Admins</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" name="status">
                                <option value="all">All Status</option>
                                <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="banned" <?php echo $status_filter === 'banned' ? 'selected' : ''; ?>>Banned</option>
                                <option value="inactive" <?php echo $status_filter === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i> Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Users Table -->
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Phone</th>
                                <th>City</th>
                                <th>Status</th>
                                <th>Joined</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><small>#<?php echo $user['id']; ?></small></td>
                                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                                    <td><small><?php echo htmlspecialchars($user['email']); ?></small></td>
                                    <td><span class="badge bg-info"><?php echo ucfirst($user['role']); ?></span></td>
                                    <td><small><?php echo htmlspecialchars($user['phone'] ?: '-'); ?></small></td>
                                    <td><small><?php echo htmlspecialchars($user['city'] ?: '-'); ?></small></td>
                                    <td>
                                        <?php if ($user['status'] === 'active'): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php elseif ($user['status'] === 'banned'): ?>
                                            <span class="badge bg-danger">Banned</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><small><?php echo date('d M Y', strtotime($user['created_at'])); ?></small></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
