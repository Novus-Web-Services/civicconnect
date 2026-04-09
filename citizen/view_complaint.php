<?php
// View Single Complaint
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$complaint_id = intval($_GET['id'] ?? 0);

if ($complaint_id <= 0) {
    header('Location: ' . BASE_URL . 'index.php');
    exit();
}

$complaint = getComplaint($complaint_id);

if (!$complaint) {
    header('Location: ' . BASE_URL . 'index.php?page=complaints');
    exit();
}

$page_title = $complaint['title'];
$user = getCurrentUser();
$remarks = getRemarks($complaint_id);
$user_has_voted = hasUserVoted($user['id'], $complaint_id);
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container py-5">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Complaint Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <h2><?php echo htmlspecialchars($complaint['title']); ?></h2>
                            <p class="text-muted mb-0">
                                <small>Reported by <strong><?php echo htmlspecialchars($complaint['complainant_name']); ?></strong> on <?php echo date('d M Y, h:i A', strtotime($complaint['created_at'])); ?></small>
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <span class="badge badge-<?php echo getStatusBadgeClass($complaint['status']); ?>" style="font-size: 0.9rem; padding: 8px 12px;">
                                <i class="fas fa-circle"></i> <?php echo ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                            </span>
                        </div>
                    </div>
                    
                    <!-- Image -->
                    <?php if ($complaint['image']): ?>
                        <div class="mb-4">
                            <img src="<?php echo UPLOAD_URL . htmlspecialchars($complaint['image']); ?>" alt="Complaint Image" class="img-fluid rounded" style="max-height: 400px; object-fit: cover; width: 100%;">
                        </div>
                    <?php endif; ?>
                    
                    <!-- Information -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <h6 class="text-uppercase text-muted">Category</h6>
                            <p><?php echo htmlspecialchars($complaint['category_name']); ?></p>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-uppercase text-muted">Location</h6>
                            <p><?php echo htmlspecialchars($complaint['location_address']) ?: 'Not specified'; ?></p>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-uppercase text-muted">Assigned To</h6>
                            <p><?php echo $complaint['assigned_to_name'] ?: 'Unassigned'; ?></p>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <div class="mb-4">
                        <h6 class="text-uppercase text-muted">Description</h6>
                        <p><?php echo nl2br(htmlspecialchars($complaint['description'])); ?></p>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-flex gap-2">
                        <button class="btn btn-<?php echo $user_has_voted ? 'danger' : 'outline-primary'; ?> btn-lg" id="voteBtn" onclick="voteComplaint()">
                            <i class="fas fa-thumbs-up"></i> Upvote <span id="voteCount"><?php echo $complaint['votes'] ?? 0; ?></span>
                        </button>
                        <?php if (hasRole('authority') && $complaint['assigned_to'] == $user['id']): ?>
                            <a href="<?php echo BASE_URL; ?>authority/update_complaint.php?id=<?php echo $complaint['id']; ?>" class="btn btn-success btn-lg">
                                <i class="fas fa-edit"></i> Update Status
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Map Section -->
            <?php if ($complaint['location_lat'] && $complaint['location_lng']): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-map-location-dot"></i> Location</h5>
                    </div>
                    <div id="map" style="height: 300px;"></div>
                    <script>
                        const lat = <?php echo $complaint['location_lat']; ?>;
                        const lng = <?php echo $complaint['location_lng']; ?>;
                        const map = L.map('map').setView([lat, lng], 15);
                        
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '© OpenStreetMap',
                            maxZoom: 19
                        }).addTo(map);
                        
                        L.marker([lat, lng]).addTo(map).bindPopup('<?php echo htmlspecialchars($complaint['title']); ?>');
                    </script>
                </div>
            <?php endif; ?>
            
            <!-- Remarks Section -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-comments"></i> Updates & Remarks</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($remarks)): ?>
                        <p class="text-muted text-center py-4">No updates yet</p>
                    <?php else: ?>
                        <div class="timeline">
                            <?php foreach ($remarks as $remark): ?>
                                <div class="timeline-item mb-4">
                                    <div class="d-flex mb-2">
                                        <strong><?php echo htmlspecialchars($remark['officer_name']); ?></strong>
                                        <small class="text-muted ms-auto"><?php echo date('d M Y, h:i A', strtotime($remark['created_at'])); ?></small>
                                    </div>
                                    <p><?php echo nl2br(htmlspecialchars($remark['remark'])); ?></p>
                                    
                                    <?php if ($remark['before_image'] || $remark['after_image']): ?>
                                        <div class="row mt-3">
                                            <?php if ($remark['before_image']): ?>
                                                <div class="col-md-6">
                                                    <h6>Before</h6>
                                                    <img src="<?php echo UPLOAD_URL . htmlspecialchars($remark['before_image']); ?>" alt="Before" class="img-fluid rounded">
                                                </div>
                                            <?php endif; ?>
                                            <?php if ($remark['after_image']): ?>
                                                <div class="col-md-6">
                                                    <h6>After</h6>
                                                    <img src="<?php echo UPLOAD_URL . htmlspecialchars($remark['after_image']); ?>" alt="After" class="img-fluid rounded">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <hr>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Stats -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted">Statistics</h6>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Total Upvotes:</span>
                        <strong><?php echo $complaint['votes'] ?? 0; ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Priority Score:</span>
                        <strong><?php echo $complaint['priority_score'] ?? 0; ?></strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Days Active:</span>
                        <strong><?php echo ceil((time() - strtotime($complaint['created_at'])) / 86400); ?></strong>
                    </div>
                </div>
            </div>
            
            <!-- Status Timeline -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Status Timeline</h6>
                </div>
                <div class="card-body">
                    <div class="status-timeline">
                        <div class="step <?php echo in_array($complaint['status'], ['pending', 'in_progress', 'resolved', 'rejected']) ? 'active' : ''; ?>">
                            <div class="step-dot"></div>
                            <p>Pending</p>
                        </div>
                        <div class="step <?php echo in_array($complaint['status'], ['in_progress', 'resolved']) ? 'active' : ''; ?>">
                            <div class="step-dot"></div>
                            <p>In Progress</p>
                        </div>
                        <div class="step <?php echo $complaint['status'] === 'resolved' ? 'active' : ''; ?>">
                            <div class="step-dot"></div>
                            <p>Resolved</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Nearby Complaints -->
            <?php if ($complaint['location_lat'] && $complaint['location_lng']): ?>
                <?php
                    $nearby = getNearbyComplaints($complaint['location_lat'], $complaint['location_lng'], 5);
                    if (!empty($nearby)):
                ?>
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-map-pin"></i> Nearby Issues</h6>
                        </div>
                        <div class="card-body">
                            <small class="text-muted">Issues within 5 km radius</small>
                            <div class="list-group list-group-flush mt-2">
                                <?php foreach (array_slice($nearby, 0, 5) as $nearby_complaint): ?>
                                    <?php if ($nearby_complaint['id'] !== $complaint_id): ?>
                                        <a href="<?php echo BASE_URL; ?>citizen/view_complaint.php?id=<?php echo $nearby_complaint['id']; ?>" class="list-group-item list-group-item-action py-2">
                                            <small>
                                                <strong><?php echo htmlspecialchars(substr($nearby_complaint['title'], 0, 30)); ?></strong><br>
                                                <span class="badge bg-info"><?php echo htmlspecialchars($nearby_complaint['category_name']); ?></span>
                                                <span class="text-muted"><?php echo round($nearby_complaint['distance'], 2); ?> km away</span>
                                            </small>
                                        </a>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function voteComplaint() {
    const formData = new FormData();
    formData.append('complaint_id', <?php echo $complaint_id; ?>);
    
    fetch('<?php echo BASE_URL; ?>api/vote.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            document.getElementById('voteCount').textContent = data.vote_count;
            const btn = document.getElementById('voteBtn');
            if (data.has_voted) {
                btn.classList.remove('btn-outline-primary');
                btn.classList.add('btn-danger');
            } else {
                btn.classList.remove('btn-danger');
                btn.classList.add('btn-outline-primary');
            }
        } else {
            alert('Error: ' + (data.message || 'Failed to vote'));
        }
    })
    .catch(error => {
        console.error('Error voting:', error);
        alert('Error voting. Please try again.');
    });
}
</script>

<style>
.timeline-item {
    border-left: 4px solid  #3498db;
    padding-left: 15px;
}

.status-timeline {
    display: flex;
    justify-content: space-between;
}

.step {
    text-align: center;
    opacity: 0.5;
}

.step.active {
    opacity: 1;
}

.step-dot {
    width: 20px;
    height: 20px;
    background: #ddd;
    border-radius: 50%;
    margin: 0 auto 10px;
}

.step.active .step-dot {
    background: #27ae60;
}
</style>

<?php include __DIR__ . '/../includes/footer.php'; ?>
