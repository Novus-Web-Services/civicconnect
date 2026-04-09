<?php
// Citizen Dashboard
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole('citizen');

$page_title = "Citizen Dashboard";
$user = getCurrentUser();

// Get citizen's statistics
$sql = "SELECT 
    COUNT(*) AS total,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending,
    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) AS in_progress,
    SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) AS resolved,
    SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS rejected
FROM complaints WHERE user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();

// Get recent complaints
$complaints = getComplaints(['user_id' => $user['id'], 'limit' => 10]);

// Get notifications
$notifications = getUserNotifications($user['id'], 5);
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="fas fa-tachometer-alt"></i> Citizen Dashboard</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="<?php echo BASE_URL; ?>citizen/add_complaint.php" class="btn btn-primary btn-lg">
                <i class="fas fa-plus"></i> Report New Issue
            </a>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-left-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-primary text-uppercase mb-1">Total Issues</h6>
                            <h2 class="mb-0"><?php echo $stats['total'] ?? 0; ?></h2>
                        </div>
                        <i class="fas fa-tasks text-primary" style="font-size: 40px; opacity: 0.1;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-left-danger">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-danger text-uppercase mb-1">Pending</h6>
                            <h2 class="mb-0"><?php echo $stats['pending'] ?? 0; ?></h2>
                        </div>
                        <i class="fas fa-clock text-danger" style="font-size: 40px; opacity: 0.1;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-left-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-warning text-uppercase mb-1">In Progress</h6>
                            <h2 class="mb-0"><?php echo $stats['in_progress'] ?? 0; ?></h2>
                        </div>
                        <i class="fas fa-spinner text-warning" style="font-size: 40px; opacity: 0.1;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-left-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-success text-uppercase mb-1">Resolved</h6>
                            <h2 class="mb-0"><?php echo $stats['resolved'] ?? 0; ?></h2>
                        </div>
                        <i class="fas fa-check-circle text-success" style="font-size: 40px; opacity: 0.1;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Recent Issues -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-list"></i> Your Recent Issues</h5>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($complaints)): ?>
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-inbox" style="font-size: 50px; opacity: 0.3;"></i>
                            <p class="mt-3">No issues reported yet. <a href="<?php echo BASE_URL; ?>citizen/add_complaint.php">Report one now</a></p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Votes</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($complaints as $complaint): ?>
                                        <tr style="cursor: pointer;" onclick="window.location='<?php echo BASE_URL; ?>citizen/view_complaint.php?id=<?php echo $complaint['id']; ?>'">
                                            <td>
                                                <strong><?php echo htmlspecialchars(substr($complaint['title'], 0, 30)); ?></strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">
                                                    <?php echo htmlspecialchars($complaint['category_name']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php echo getStatusBadgeClass($complaint['status']); ?>">
                                                    <?php echo ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <i class="fas fa-thumbs-up text-warning"></i> <?php echo $complaint['vote_count'] ?? 0; ?>
                                            </td>
                                            <td class="text-muted">
                                                <small><?php echo date('d M Y', strtotime($complaint['created_at'])); ?></small>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer">
                            <a href="<?php echo BASE_URL; ?>citizen/my_complaints.php" class="btn btn-outline-primary">View All</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Notifications -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-bell"></i> Notifications</h5>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($notifications)): ?>
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-bell-slash" style="font-size: 40px; opacity: 0.3;"></i>
                            <p class="mt-2">No new notifications</p>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($notifications as $notif): ?>
                                <div class="list-group-item <?php echo !$notif['is_read'] ? 'bg-light' : ''; ?>">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <small class="text-muted"><?php echo $notif['complaint_title']; ?></small>
                                            <p class="mb-0"><small><?php echo htmlspecialchars($notif['message']); ?></small></p>
                                            <small class="text-muted"><?php echo date('d M H:i', strtotime($notif['created_at'])); ?></small>
                                        </div>
                                        <?php if (!$notif['is_read']): ?>
                                            <span class="badge bg-primary rounded-pill">New</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
