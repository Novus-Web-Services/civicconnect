<?php
// Sidebar include for admin/authority panels
require_once __DIR__ . '/../includes/auth.php';

$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="col-md-3">
    <div class="sidebar bg-light border-end" style="min-height: calc(100vh - 70px); padding: 20px 0;">
        <nav class="nav flex-column">
            <?php if (hasRole('admin')): ?>
            <a class="nav-link ps-3 <?php echo strpos($current_page, 'dashboard') !== false ? 'active' : ''; ?>" 
               href="<?php echo BASE_URL; ?>admin/dashboard.php">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a class="nav-link ps-3 <?php echo strpos($current_page, 'manage_complaints') !== false ? 'active' : ''; ?>" 
               href="<?php echo BASE_URL; ?>admin/manage_complaints.php">
                <i class="fas fa-tasks"></i> All Complaints
            </a>
            <a class="nav-link ps-3 <?php echo strpos($current_page, 'assign') !== false ? 'active' : ''; ?>" 
               href="<?php echo BASE_URL; ?>admin/assign_complaint.php">
                <i class="fas fa-hand-paper"></i> Assign Complaints
            </a>
            <a class="nav-link ps-3 <?php echo strpos($current_page, 'manage_users') !== false ? 'active' : ''; ?>" 
               href="<?php echo BASE_URL; ?>admin/manage_users.php">
                <i class="fas fa-users"></i> Manage Users
            </a>
            <a class="nav-link ps-3 <?php echo strpos($current_page, 'reports') !== false ? 'active' : ''; ?>" 
               href="<?php echo BASE_URL; ?>admin/reports.php">
                <i class="fas fa-file-alt"></i> Reports
            </a>
        <?php elseif (hasRole('authority')): ?>
            <a class="nav-link ps-3 <?php echo strpos($current_page, 'dashboard') !== false ? 'active' : ''; ?>" 
               href="<?php echo BASE_URL; ?>authority/dashboard.php">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a class="nav-link ps-3 <?php echo strpos($current_page, 'assigned') !== false ? 'active' : ''; ?>" 
               href="<?php echo BASE_URL; ?>authority/assigned_complaints.php">
                <i class="fas fa-list-check"></i> Assigned Complaints
            </a>
            <a class="nav-link ps-3 <?php echo strpos($current_page, 'update') !== false ? 'active' : ''; ?>" 
               href="<?php echo BASE_URL; ?>authority/assigned_complaints.php">
                <i class="fas fa-edit"></i> Update Status
            </a>
        <?php endif; ?>
    </nav>
    </div>
</div>
