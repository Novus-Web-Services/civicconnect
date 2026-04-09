<?php
// Admin - Assign Complaint
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole('admin');

$page_title = "Assign Complaint";

$complaint_id = intval($_GET['id'] ?? 0);

if ($complaint_id <= 0) {
    header('Location: ' . BASE_URL . 'admin/manage_complaints.php');
    exit();
}

$complaint = getComplaint($complaint_id);

if (!$complaint) {
    header('Location: ' . BASE_URL . 'admin/manage_complaints.php');
    exit();
}

// Get authorities
$sql = "SELECT id, name, district FROM users WHERE role = 'authority' AND status = 'active' ORDER BY name";
$stmt = $conn->prepare($sql);
$stmt->execute();
$authorities = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $authority_id = intval($_POST['authority_id'] ?? 0);
    
    if ($authority_id <= 0) {
        $error = 'Please select an authority.';
    } else {
        // Check if authority exists
        $sql = "SELECT id FROM users WHERE id = ? AND role = 'authority' AND status = 'active'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $authority_id);
        $stmt->execute();
        
        if ($stmt->get_result()->num_rows === 0) {
            $error = 'Invalid authority selected.';
        } else {
            // Update complaint assignment
            $sql = "UPDATE complaints SET assigned_to = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('ii', $authority_id, $complaint_id);
            
            if ($stmt->execute()) {
                // Create assignment record
                $user = getCurrentUser();
                $sql = "INSERT INTO assignments (complaint_id, authority_id, assigned_by) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('iii', $complaint_id, $authority_id, $user['id']);
                $stmt->execute();
                
                // Create notification
                $sql = "SELECT name FROM users WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('i', $authority_id);
                $stmt->execute();
                $authority = $stmt->get_result()->fetch_assoc();
                
                createNotification($authority_id, $complaint_id, "New complaint assigned: " . $complaint['title'], 'assignment');
                
                $message = 'Complaint assigned successfully to ' . $authority['name'];
            } else {
                $error = 'Failed to assign complaint.';
            }
        }
    }
}
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        
        <div class="col-md-9">
            <h1 class="mb-4"><i class="fas fa-hand-paper"></i> Assign Complaint</h1>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Complaint Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>ID:</strong> #<?php echo $complaint['id']; ?>
                                </div>
                                <div class="col-md-6">
                                    <strong>Status:</strong> <span class="badge badge-<?php echo getStatusBadgeClass($complaint['status']); ?>"><?php echo ucfirst(str_replace('_', ' ', $complaint['status'])); ?></span>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <strong>Title:</strong><br>
                                    <?php echo htmlspecialchars($complaint['title']); ?>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Category:</strong><br>
                                    <?php echo htmlspecialchars($complaint['category_name']); ?>
                                </div>
                                <div class="col-md-6">
                                    <strong>Reported By:</strong><br>
                                    <?php echo htmlspecialchars($complaint['complainant_name']); ?>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <strong>Description:</strong><br>
                                    <small><?php echo nl2br(htmlspecialchars(substr($complaint['description'], 0, 200))); ?>...</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Assignment Form -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Assign to Authority</h5>
                        </div>
                        <div class="card-body">
                            <?php if ($message): ?>
                                <div class="alert alert-success alert-dismissible fade show">
                                    <?php echo htmlspecialchars($message); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($error): ?>
                                <div class="alert alert-danger alert-dismissible fade show">
                                    <?php echo htmlspecialchars($error); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST">
                                <div class="mb-3">
                                    <label for="authority_id" class="form-label">Select Authority <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-lg" id="authority_id" name="authority_id" required>
                                        <option value="">-- Select Authority --</option>
                                        <?php foreach ($authorities as $auth): ?>
                                            <option value="<?php echo $auth['id']; ?>">
                                                <?php echo htmlspecialchars($auth['name']); ?> - <?php echo htmlspecialchars($auth['district']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if (empty($authorities)): ?>
                                        <small class="text-warning d-block mt-2"><i class="fas fa-exclamation-triangle"></i> No active authorities available</small>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success btn-lg" <?php echo empty($authorities) ? 'disabled' : ''; ?>>
                                        <i class="fas fa-check-circle"></i> Assign Now
                                    </button>
                                    <a href="<?php echo BASE_URL; ?>admin/manage_complaints.php" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left"></i> Back
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Current Assignment Info -->
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">Current Assignment</h5>
                        </div>
                        <div class="card-body">
                            <?php if ($complaint['assigned_to']): ?>
                                <div class="alert alert-info">
                                    <strong>Currently assigned to:</strong><br>
                                    <?php echo htmlspecialchars($complaint['assigned_to_name']); ?><br>
                                    <small><?php echo htmlspecialchars($complaint['authority_phone']); ?></small>
                                </div>
                                <p class="text-muted"><small>Reassigning will update the assignment record.</small></p>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle"></i> Not assigned yet
                                </div>
                            <?php endif; ?>
                            
                            <hr>
                            
                            <h6 class="mb-3">Available Authorities</h6>
                            <?php if (empty($authorities)): ?>
                                <p class="text-muted">No authorities available</p>
                            <?php else: ?>
                                <div class="list-group">
                                    <?php foreach ($authorities as $auth): ?>
                                        <div class="list-group-item py-2">
                                            <strong><?php echo htmlspecialchars($auth['name']); ?></strong><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($auth['district']); ?></small>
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
