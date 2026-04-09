<?php
// Admin - Reports & Analytics
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole('admin');

$page_title = "Reports";

// Get statistics
$stats = getDashboardStats();

// Get category-wise breakdown
$sql = "SELECT cat.name, COUNT(c.id) AS total, 
        SUM(CASE WHEN c.status = 'resolved' THEN 1 ELSE 0 END) AS resolved,
        SUM(CASE WHEN c.status = 'pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN c.status = 'in_progress' THEN 1 ELSE 0 END) AS in_progress
        FROM complaints c
        LEFT JOIN categories cat ON c.category_id = cat.id
        GROUP BY c.category_id
        ORDER BY total DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();
$category_breakdown = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get department performance
$sql = "SELECT u.name, COUNT(c.id) AS assigned, 
        SUM(CASE WHEN c.status = 'resolved' THEN 1 ELSE 0 END) AS resolved,
        SUM(CASE WHEN c.status = 'pending' THEN 1 ELSE 0 END) AS pending
        FROM complaints c
        JOIN users u ON c.assigned_to = u.id
        WHERE u.role = 'authority'
        GROUP BY c.assigned_to
        ORDER BY assigned DESC
        LIMIT 10";

$stmt = $conn->prepare($sql);
$stmt->execute();
$dept_performance = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Calculate resolution rate
$resolution_rate = $stats['total_complaints'] > 0 ? 
    round(($stats['resolved'] / $stats['total_complaints']) * 100, 1) : 0;
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        
        <div class="col-md-9">
            <h1 class="mb-4"><i class="fas fa-file-alt"></i> Reports & Analytics</h1>
            
            <!-- KPIs -->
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
                    <div class="card shadow-sm bg-success text-white">
                        <div class="card-body">
                            <h6 class="text-uppercase mb-1">Resolution Rate</h6>
                            <h2 class="mb-0"><?php echo $resolution_rate; ?>%</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm bg-warning text-white">
                        <div class="card-body">
                            <h6 class="text-uppercase mb-1">Avg Response Time</h6>
                            <h2 class="mb-0">2.5 days</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm bg-info text-white">
                        <div class="card-body">
                            <h6 class="text-uppercase mb-1">Total Votes</h6>
                            <h2 class="mb-0"><?php echo $stats['total_votes']; ?></h2>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Charts -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Status Overview</h5>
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
            
            <!-- Category Breakdown -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Category-wise Breakdown</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Category</th>
                                <th>Total</th>
                                <th>Resolved</th>
                                <th>Pending</th>
                                <th>In Progress</th>
                                <th>Resolution %</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($category_breakdown as $cat): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($cat['name'] ?: 'Unknown'); ?></strong></td>
                                    <td><?php echo $cat['total']; ?></td>
                                    <td><span class="badge bg-success"><?php echo $cat['resolved']; ?></span></td>
                                    <td><span class="badge bg-danger"><?php echo $cat['pending']; ?></span></td>
                                    <td><span class="badge bg-warning text-dark"><?php echo $cat['in_progress']; ?></span></td>
                                    <td>
                                        <?php
                                            $cat_rate = $cat['total'] > 0 ? round(($cat['resolved'] / $cat['total']) * 100, 1) : 0;
                                            echo $cat_rate . '%';
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Department Performance -->
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Officer Performance</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Officer Name</th>
                                <th>Assigned</th>
                                <th>Resolved</th>
                                <th>Pending</th>
                                <th>Resolution %</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dept_performance)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No data available</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($dept_performance as $dept): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($dept['name']); ?></strong></td>
                                        <td><?php echo $dept['assigned']; ?></td>
                                        <td><span class="badge bg-success"><?php echo $dept['resolved']; ?></span></td>
                                        <td><span class="badge bg-danger"><?php echo $dept['pending']; ?></span></td>
                                        <td>
                                            <?php
                                                $dept_rate = $dept['assigned'] > 0 ? round(($dept['resolved'] / $dept['assigned']) * 100, 1) : 0;
                                                echo $dept_rate . '%';
                                            ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Status Chart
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

// Category Chart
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
