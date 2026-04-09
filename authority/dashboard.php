<?php
// Authority Dashboard
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole('authority');

$page_title = "Authority Dashboard";
$user = getCurrentUser();

// Get assigned complaints count
$sql = "SELECT 
    COUNT(*) AS total,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending,
    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) AS in_progress,
    SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) AS resolved
FROM complaints WHERE assigned_to = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();

// Get assigned complaints
$assigned_complaints = getComplaints(['assigned_to' => $user['id'], 'limit' => 10]);

// Get notifications
$notifications = getUserNotifications($user['id'], 5);
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        
        <div class="col-md-9">
            <h1 class="mb-4"><i class="fas fa-tachometer-alt"></i> Authority Dashboard</h1>
            
            <!-- Statistics -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm border-left-primary">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-primary text-uppercase mb-1">Assigned</h6>
                                    <h2 class="mb-0"><?php echo $stats['total'] ?? 0; ?></h2>
                                </div>
                                <i class="fas fa-list text-primary" style="font-size: 40px; opacity: 0.1;"></i>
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
                <!-- Assigned Complaints -->
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-list-check"></i> Assigned Complaints</h5>
                        </div>
                        <div class="card-body p-0">
                            <?php if (empty($assigned_complaints)): ?>
                                <div class="p-4 text-center text-muted">
                                    <i class="fas fa-inbox" style="font-size: 50px; opacity: 0.3;"></i>
                                    <p class="mt-3">No complaints assigned yet</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Title</th>
                                                <th>Category</th>
                                                <th>Status</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($assigned_complaints as $complaint): ?>
                                                <tr style="cursor: pointer;" onclick="window.location='<?php echo BASE_URL; ?>citizen/view_complaint.php?id=<?php echo $complaint['id']; ?>'">
                                                    <td><?php echo htmlspecialchars(substr($complaint['title'], 0, 30)); ?></td>
                                                    <td><span class="badge bg-info"><?php echo htmlspecialchars($complaint['category_name']); ?></span></td>
                                                    <td>
                                                        <span class="badge badge-<?php echo getStatusBadgeClass($complaint['status']); ?>">
                                                            <?php echo ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                                                        </span>
                                                    </td>
                                                    <td><small><?php echo date('d M Y', strtotime($complaint['created_at'])); ?></small></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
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
                                        <div class="list-group-item">
                                            <small class="text-muted d-block"><?php echo $notif['complaint_title']; ?></small>
                                            <p class="mb-0"><small><?php echo htmlspecialchars(substr($notif['message'], 0, 50)); ?>...</small></p>
                                            <small class="text-muted"><?php echo date('d M H:i', strtotime($notif['created_at'])); ?></small>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
