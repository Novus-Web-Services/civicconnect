<?php
// Authority - Update Complaint Status
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole('authority');

$page_title = "Update Complaint";
$user = getCurrentUser();

$complaint_id = intval($_GET['id'] ?? 0);

if ($complaint_id <= 0) {
    header('Location: ' . BASE_URL . 'authority/assigned_complaints.php');
    exit();
}

$complaint = getComplaint($complaint_id);

if (!$complaint || $complaint['assigned_to'] !== $user['id']) {
    header('Location: ' . BASE_URL . 'authority/assigned_complaints.php');
    exit();
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_status = sanitizeInput($_POST['status'] ?? '');
    $remark = sanitizeInput($_POST['remark'] ?? '');
    
    $valid_statuses = ['pending', 'in_progress', 'resolved', 'rejected'];
    if (!in_array($new_status, $valid_statuses)) {
        $error = 'Invalid status selected.';
    } elseif (empty($remark)) {
        $error = 'Remark is required.';
    } else {
        // Handle before image
        $before_image = '';
        if (!empty($_FILES['before_image']['name'])) {
            $file = $_FILES['before_image'];
            if (!in_array($file['type'], ['image/jpeg', 'image/png', 'image/gif'])) {
                $error = 'Invalid before image format.';
            } else {
                $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $before_image = 'before_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
                if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $before_image)) {
                    $error = 'Failed to upload before image.';
                }
            }
        }
        
        // Handle after image
        $after_image = '';
        if (!empty($_FILES['after_image']['name'])) {
            $file = $_FILES['after_image'];
            if (!in_array($file['type'], ['image/jpeg', 'image/png', 'image/gif'])) {
                $error = 'Invalid after image format.';
            } else {
                $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $after_image = 'after_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
                if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $after_image)) {
                    $error = 'Failed to upload after image.';
                }
            }
        }
        
        if (empty($error)) {
            // Update complaint status
            $sql = "UPDATE complaints SET status = ?, updated_at = NOW() WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('si', $new_status, $complaint_id);
            
            if ($stmt->execute()) {
                // Add remark
                $sql = "INSERT INTO remarks (complaint_id, user_id, remark, before_image, after_image) VALUES (?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('iisss', $complaint_id, $user['id'], $remark, $before_image, $after_image);
                $stmt->execute();
                
                // Create notification
                createNotification($complaint['user_id'], $complaint_id, 
                    "Your complaint status updated to: " . ucfirst(str_replace('_', ' ', $new_status)), 'status_update');
                
                $message = 'Complaint status updated successfully!';
            } else {
                $error = 'Failed to update complaint.';
            }
        }
    }
}

$remarks = getRemarks($complaint_id);
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        
        <div class="col-md-9">
            <div class="row mb-4">
                <div class="col-md-8">
                    <h1><i class="fas fa-edit"></i> Update Complaint Status</h1>
                </div>
                <div class="col-md-4 text-end">
                    <a href="<?php echo BASE_URL; ?>citizen/view_complaint.php?id=<?php echo $complaint_id; ?>" class="btn btn-outline-info">
                        <i class="fas fa-arrow-right"></i> View Full Details
                    </a>
                </div>
            </div>
            
            <div class="row">
                <!-- Update Form -->
                <div class="col-md-8">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Complaint: <?php echo htmlspecialchars(substr($complaint['title'], 0, 50)); ?></h5>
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
                            
                            <form method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Update Status <span class="text-danger">*</span></label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="">-- Select Status --</option>
                                        <option value="pending" <?php echo $complaint['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="in_progress" <?php echo $complaint['status'] === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                        <option value="resolved" <?php echo $complaint['status'] === 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                        <option value="rejected" <?php echo $complaint['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="remark" class="form-label">Remark/Comment <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="remark" name="remark" rows="5" placeholder="Describe the action taken or update..." required></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="before_image" class="form-label">Before Image</label>
                                        <input type="file" class="form-control" id="before_image" name="before_image" accept="image/*">
                                        <small class="text-muted">Optional - Show the initial issue condition</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="after_image" class="form-label">After Image</label>
                                        <input type="file" class="form-control" id="after_image" name="after_image" accept="image/*">
                                        <small class="text-muted">Optional - Show the resolved condition</small>
                                    </div>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="fas fa-check-circle"></i> Update Status
                                    </button>
                                    <a href="<?php echo BASE_URL; ?>authority/assigned_complaints.php" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left"></i> Back
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Current Status & Info -->
                <div class="col-md-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">Current Status</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <p>
                                    <span class="badge badge-<?php echo getStatusBadgeClass($complaint['status']); ?>" style="font-size: 0.9rem; padding: 8px 12px;">
                                        <i class="fas fa-circle"></i> <?php echo ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                                    </span>
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <p><?php echo htmlspecialchars($complaint['category_name']); ?></p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Reported By</label>
                                <p>
                                    <strong><?php echo htmlspecialchars($complaint['complainant_name']); ?></strong><br>
                                    <small><?php echo htmlspecialchars($complaint['complainant_email']); ?></small>
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Date Reported</label>
                                <p><?php echo date('d M Y, h:i A', strtotime($complaint['created_at'])); ?></p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Location</label>
                                <p><?php echo htmlspecialchars($complaint['location_address']) ?: 'Not specified'; ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Previous Remarks -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">Previous Updates</h5>
                        </div>
                        <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                            <?php if (empty($remarks)): ?>
                                <p class="text-muted text-center">No previous updates</p>
                            <?php else: ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach (array_slice($remarks, 0, 3) as $remark): ?>
                                        <div class="list-group-item py-2">
                                            <small>
                                                <strong><?php echo htmlspecialchars($remark['officer_name']); ?></strong><br>
                                                <span class="text-muted"><?php echo date('d M, h:i A', strtotime($remark['created_at'])); ?></span>
                                            </small>
                                            <p class="mb-0 mt-1"><small><?php echo htmlspecialchars(substr($remark['remark'], 0, 50)); ?></small></p>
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
