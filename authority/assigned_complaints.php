<?php
// Authority - Assigned Complaints
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole('authority');

$page_title = "Assigned Complaints";
$user = getCurrentUser();

// Get filters
$status_filter = $_GET['status'] ?? '';

// Build filter
$filter = [
    'assigned_to' => $user['id'],
    'limit' => 20,
    'offset' => 0
];

if ($status_filter) {
    $filter['status'] = $status_filter;
}

$complaints = getComplaints($filter);
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        
        <div class="col-md-9">
            <h1 class="mb-4"><i class="fas fa-list-check"></i> Assigned Complaints</h1>
            
            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <select class="form-select" id="statusFilter" onchange="applyFilter()">
                                <option value="">All Statuses</option>
                                <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="in_progress" <?php echo $status_filter === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                <option value="resolved" <?php echo $status_filter === 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                <option value="rejected" <?php echo $status_filter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Complaints List -->
            <?php if (empty($complaints)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> No complaints assigned to you.
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($complaints as $complaint): ?>
                        <div class="col-md-6 mb-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title"><?php echo htmlspecialchars($complaint['title']); ?></h5>
                                        <span class="badge badge-<?php echo getStatusBadgeClass($complaint['status']); ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                                        </span>
                                    </div>
                                    
                                    <p class="card-text text-muted small">
                                        <?php echo substr(htmlspecialchars($complaint['description']), 0, 80); ?>...
                                    </p>
                                    
                                    <div class="mb-3">
                                        <small class="d-block text-muted">
                                            <strong>Category:</strong> <?php echo htmlspecialchars($complaint['category_name']); ?>
                                        </small>
                                        <small class="d-block text-muted">
                                            <strong>Reported by:</strong> <?php echo htmlspecialchars($complaint['complainant_name']); ?>
                                        </small>
                                        <small class="d-block text-muted">
                                            <strong>Date:</strong> <?php echo date('d M Y, h:i A', strtotime($complaint['created_at'])); ?>
                                        </small>
                                    </div>
                                    
                                    <div class="d-grid gap-2">
                                        <a href="<?php echo BASE_URL; ?>citizen/view_complaint.php?id=<?php echo $complaint['id']; ?>" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye"></i> View Details
                                        </a>
                                        <a href="<?php echo BASE_URL; ?>authority/update_complaint.php?id=<?php echo $complaint['id']; ?>" class="btn btn-success btn-sm">
                                            <i class="fas fa-edit"></i> Update Status
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function applyFilter() {
    const status = document.getElementById('statusFilter').value;
    let url = '<?php echo BASE_URL; ?>authority/assigned_complaints.php';
    if (status) url += '?status=' + status;
    window.location.href = url;
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
