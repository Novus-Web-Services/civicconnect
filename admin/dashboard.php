<?php
// Admin Dashboard
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole('admin');

$page_title = "Admin Dashboard";

// Get overall statistics
$stats = getDashboardStats();

// Get unassigned complaints
$unassigned = getComplaints(['limit' => 5]);
$unassigned = array_filter($unassigned, function($c) {
    return empty($c['assigned_to']);
});
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        
        <div class="col-md-9">
            <h1 class="mb-4"><i class="fas fa-chart-line"></i> Admin Dashboard</h1>
            
            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm bg-primary text-white">
                        <div class="card-body">
                            <h6 class="text-uppercase mb-1">Total Issues</h6>
                            <h2 class="mb-0"><?php echo $stats['total_complaints']; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm bg-danger text-white">
                        <div class="card-body">
                            <h6 class="text-uppercase mb-1">Pending</h6>
                            <h2 class="mb-0"><?php echo $stats['pending']; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm bg-warning text-white">
                        <div class="card-body">
                            <h6 class="text-uppercase mb-1">In Progress</h6>
                            <h2 class="mb-0"><?php echo $stats['in_progress']; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm bg-success text-white">
                        <div class="card-body">
                            <h6 class="text-uppercase mb-1">Resolved</h6>
                            <h2 class="mb-0"><?php echo $stats['resolved']; ?></h2>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Charts -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Status Distribution</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="statusChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Issues by Category</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="categoryChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Unassigned Complaints -->
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Unassigned Complaints (<?php echo count($unassigned); ?>)</h5>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($unassigned)): ?>
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-check-circle" style="font-size: 50px; opacity: 0.3;"></i>
                            <p class="mt-3">All complaints are assigned!</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Title</th>
                                        <th>Reported By</th>
                                        <th>Category</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($unassigned as $complaint): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars(substr($complaint['title'], 0, 30)); ?></td>
                                            <td><?php echo htmlspecialchars($complaint['complainant_name']); ?></td>
                                            <td><span class="badge bg-info"><?php echo htmlspecialchars($complaint['category_name']); ?></span></td>
                                            <td><small><?php echo date('d M Y', strtotime($complaint['created_at'])); ?></small></td>
                                            <td>
                                                <a href="<?php echo BASE_URL; ?>admin/assign_complaint.php?id=<?php echo $complaint['id']; ?>" class="btn btn-sm btn-primary">
                                                    Assign
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const statusCtx = document.getElementById('statusChart');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'In Progress', 'Resolved', 'Rejected'],
        datasets: [{
            data: [<?php echo $stats['pending']; ?>, <?php echo $stats['in_progress']; ?>, <?php echo $stats['resolved']; ?>, <?php echo $stats['rejected']; ?>],
            backgroundColor: ['#e74c3c', '#f39c12', '#27ae60', '#95a5a6']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

const categoryCtx = document.getElementById('categoryChart');
const categories = <?php echo json_encode($stats['by_category']); ?>;
const labels = categories.map(c => c.name);
const data = categories.map(c => c.count);

new Chart(categoryCtx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Issues',
            data: data,
            backgroundColor: '#3498db'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
