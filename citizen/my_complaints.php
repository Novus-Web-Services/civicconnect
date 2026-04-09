<?php
// My Complaints Page
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole('citizen');

$page_title = "My Complaints";
$user = getCurrentUser();

// Get filters
$status_filter = $_GET['status'] ?? '';
$sort_by = $_GET['sort'] ?? 'created_at';
$sort_dir = $_GET['dir'] ?? 'DESC';

// Build filter
$filter = [
    'user_id' => $user['id'],
    'limit' => 20,
    'offset' => 0,
    'sort_by' => 'c.' . ($sort_by === 'votes' ? 'votes' : 'created_at'),
    'sort_dir' => $sort_dir
];

if ($status_filter) {
    $filter['status'] = $status_filter;
}

$complaints = getComplaints($filter);
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="fas fa-list"></i> My Complaints</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="<?php echo BASE_URL; ?>citizen/add_complaint.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Report New Issue
            </a>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <select class="form-select" id="statusFilter" onchange="applyFilter()">
                        <option value="">All Statuses</option>
                        <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="in_progress" <?php echo $status_filter === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                        <option value="resolved" <?php echo $status_filter === 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                        <option value="rejected" <?php echo $status_filter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select class="form-select" id="sortFilter" onchange="applyFilter()">
                        <option value="created_at" <?php echo $sort_by === 'created_at' ? 'selected' : ''; ?>>Newest First</option>
                        <option value="votes" <?php echo $sort_by === 'votes' ? 'selected' : ''; ?>>Most Votes</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select class="form-select" id="dirFilter" onchange="applyFilter()">
                        <option value="DESC" <?php echo $sort_dir === 'DESC' ? 'selected' : ''; ?>>Descending</option>
                        <option value="ASC" <?php echo $sort_dir === 'ASC' ? 'selected' : ''; ?>>Ascending</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Complaints List -->
    <div id="complaintsList">
        <?php if (empty($complaints)): ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-inbox"></i> No complaints found. <a href="<?php echo BASE_URL; ?>citizen/add_complaint.php">Report one now</a>
            </div>
        <?php else: ?>
            <?php foreach ($complaints as $complaint): ?>
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-1">
                                <?php if ($complaint['image']): ?>
                                    <img src="<?php echo UPLOAD_URL . htmlspecialchars($complaint['image']); ?>" alt="Issue" class="img-thumbnail" style="max-width: 100px;">
                                <?php else: ?>
                                    <div class="bg-light p-3 rounded text-center">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-7">
                                <h5 class="card-title"><?php echo htmlspecialchars($complaint['title']); ?></h5>
                                <p class="card-text text-muted">
                                    <?php echo substr(htmlspecialchars($complaint['description']), 0, 100); ?>...
                                </p>
                                <div class="d-flex gap-2">
                                    <span class="badge badge-<?php echo getStatusBadgeClass($complaint['status']); ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                                    </span>
                                    <span class="badge bg-info"><?php echo htmlspecialchars($complaint['category_name']); ?></span>
                                    <span class="text-muted"><i class="fas fa-thumbs-up"></i> <?php echo $complaint['vote_count'] ?? 0; ?></span>
                                </div>
                            </div>
                            <div class="col-md-4 text-end">
                                <small class="text-muted d-block mb-2">
                                    <?php echo date('d M Y, h:i A', strtotime($complaint['created_at'])); ?>
                                </small>
                                <?php if ($complaint['assigned_to_name']): ?>
                                    <small class="text-muted d-block mb-2">
                                        Assigned to: <strong><?php echo htmlspecialchars($complaint['assigned_to_name']); ?></strong>
                                    </small>
                                <?php endif; ?>
                                <a href="<?php echo BASE_URL; ?>citizen/view_complaint.php?id=<?php echo $complaint['id']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
function applyFilter() {
    const status = document.getElementById('statusFilter').value;
    const sort = document.getElementById('sortFilter').value;
    const dir = document.getElementById('dirFilter').value;
    
    let url = '<?php echo BASE_URL; ?>citizen/my_complaints.php';
    if (status) url += '?status=' + status;
    if (sort) url += (status ? '&' : '?') + 'sort=' + sort;
    if (dir) url += (status || sort ? '&' : '?') + 'dir=' + dir;
    
    window.location.href = url;
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
