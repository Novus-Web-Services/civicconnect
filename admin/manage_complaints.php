<?php
// Admin - Manage All Complaints
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole('admin');

$page_title = "Manage Complaints";

// Get filters
$status_filter = $_GET['status'] ?? '';
$category_filter = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';

$filter = [
    'limit' => 50,
    'offset' => 0
];

if ($status_filter) {
    $filter['status'] = $status_filter;
}
if ($category_filter) {
    $filter['category_id'] = $category_filter;
}
if ($search) {
    $filter['search'] = $search;
}

$complaints = getComplaints($filter);
$categories = getCategories();
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        
        <div class="col-md-9">
            <h1 class="mb-4"><i class="fas fa-tasks"></i> Manage All Complaints</h1>
            
            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <input type="text" class="form-control" name="search" placeholder="Search by title..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" name="status">
                                <option value="">All Statuses</option>
                                <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="in_progress" <?php echo $status_filter === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                <option value="resolved" <?php echo $status_filter === 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                <option value="rejected" <?php echo $status_filter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" name="category">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo $category_filter == $cat['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i> Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Complaints Table -->
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Reported By</th>
                                <th>Assigned To</th>
                                <th>Votes</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($complaints as $complaint): ?>
                                <tr>
                                    <td><small>#<?php echo $complaint['id']; ?></small></td>
                                    <td><?php echo htmlspecialchars(substr($complaint['title'], 0, 30)); ?></td>
                                    <td><span class="badge bg-info"><?php echo htmlspecialchars($complaint['category_name']); ?></span></td>
                                    <td>
                                        <span class="badge badge-<?php echo getStatusBadgeClass($complaint['status']); ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars(substr($complaint['complainant_name'], 0, 20)); ?></td>
                                    <td>
                                        <?php if ($complaint['assigned_to_name']): ?>
                                            <span class="badge bg-success"><?php echo htmlspecialchars(substr($complaint['assigned_to_name'], 0, 15)); ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">Unassigned</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><i class="fas fa-thumbs-up text-warning"></i> <?php echo $complaint['vote_count'] ?? 0; ?></td>
                                    <td><small><?php echo date('d M Y', strtotime($complaint['created_at'])); ?></small></td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>citizen/view_complaint.php?id=<?php echo $complaint['id']; ?>" class="btn btn-sm btn-outline-primary" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if (!$complaint['assigned_to']): ?>
                                            <a href="<?php echo BASE_URL; ?>admin/assign_complaint.php?id=<?php echo $complaint['id']; ?>" class="btn btn-sm btn-outline-success" title="Assign">
                                                <i class="fas fa-hand-paper"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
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
