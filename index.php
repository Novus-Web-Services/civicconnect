<?php
// Home Page / Public Dashboard
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = "Home";

// Get page parameter
$page = $_GET['page'] ?? 'home';

// Get statistics
$stats = getDashboardStats();

?>

<?php include __DIR__ . '/includes/header.php'; ?>
<?php include __DIR__ . '/includes/navbar.php'; ?>

<main style="flex: 1;">
    <?php if ($page === 'home'): ?>
        <!-- Hero Section -->
        <div class="hero-card py-5">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <h1 class="fw-bold">Report Civic Issues</h1>
                        <p>A transparent platform for citizens to report local issues and track their resolution.</p>
                        <?php if (!isLoggedIn()): ?>
                            <a href="<?php echo BASE_URL; ?>register.php" class="btn btn-light btn-lg me-2">
                                <i class="fas fa-user-plus"></i> Register Now
                            </a>
                            <a href="<?php echo BASE_URL; ?>login.php" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        <?php else: ?>
                            <a href="<?php echo BASE_URL; ?>citizen/add_complaint.php" class="btn btn-light btn-lg me-2">
                                <i class="fas fa-plus"></i> Report Issue
                            </a>
                            <a href="<?php echo BASE_URL; ?>index.php?page=complaints" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-list"></i> View Issues
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-5">
                        <div class="lottie-animation text-center">
                            <i class="fas fa-city" style="font-size: 150px; opacity: 0.2;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Statistics Section -->
        <div class="container py-5">
            <h2 class="text-center mb-5">Platform Statistics</h2>
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="card text-center shadow-sm border-0 h-100">
                        <div class="card-body">
                            <i class="fas fa-tasks" style="color: #3498db; font-size: 40px; margin-bottom: 10px;"></i>
                            <h3 class="card-title"><?php echo $stats['total_complaints']; ?></h3>
                            <p class="card-text text-muted">Total Issues Reported</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card text-center shadow-sm border-0 h-100">
                        <div class="card-body">
                            <i class="fas fa-check-circle" style="color: #27ae60; font-size: 40px; margin-bottom: 10px;"></i>
                            <h3 class="card-title"><?php echo $stats['resolved']; ?></h3>
                            <p class="card-text text-muted">Issues Resolved</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card text-center shadow-sm border-0 h-100">
                        <div class="card-body">
                            <i class="fas fa-hourglass-end" style="color: #f39c12; font-size: 40px; margin-bottom: 10px;"></i>
                            <h3 class="card-title"><?php echo $stats['in_progress']; ?></h3>
                            <p class="card-text text-muted">In Progress</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card text-center shadow-sm border-0 h-100">
                        <div class="card-body">
                            <i class="fas fa-users" style="color: #9b59b6; font-size: 40px; margin-bottom: 10px;"></i>
                            <h3 class="card-title"><?php echo $stats['total_citizens']; ?></h3>
                            <p class="card-text text-muted">Active Citizens</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Charts Section -->
        <div class="container py-5 bg-light">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Status Distribution</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="statusChart" height="300"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Issues by Category</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="categoryChart" height="300"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Features Section -->
        <div class="container py-5">
            <h2 class="text-center mb-5">Why Use CivicConnect?</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <i class="fas fa-globe" style="font-size: 50px; color: #3498db; margin-bottom: 15px;"></i>
                        <h5>Transparent System</h5>
                        <p class="text-muted">Track every step of your complaint resolution</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <i class="fas fa-map-location-dot" style="font-size: 50px; color: #27ae60; margin-bottom: 15px;"></i>
                        <h5>Location Tracking</h5>
                        <p class="text-muted">Report issues with precise location on map</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <i class="fas fa-thumbs-up" style="font-size: 50px; color: #f39c12; margin-bottom: 15px;"></i>
                        <h5>Upvoting System</h5>
                        <p class="text-muted">Increase priority of important issues</p>
                    </div>
                </div>
            </div>
        </div>
        
    <?php elseif ($page === 'complaints'): ?>
        <!-- All Complaints Page -->
        <div class="container-fluid py-5">
            <div class="row">
                <!-- Map View -->
                <div class="col-lg-8">
                    <div class="card shadow">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fas fa-map"></i> Issues Map</h5>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-outline-primary active" id="markersView">
                                    <i class="fas fa-map-marker-alt"></i> Markers
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="heatmapView">
                                    <i class="fas fa-fire"></i> Heatmap
                                </button>
                            </div>
                        </div>
                        <div id="map" style="height: 600px;"></div>
                    </div>
                </div>
                
                <!-- Sidebar with Filters and List -->
                <div class="col-lg-4">
                    <div class="card shadow">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-filter"></i> Filters & Issues</h5>
                        </div>
                        <div class="card-body">
                            <!-- Filters -->
                            <div class="mb-3">
                                <input type="text" class="form-control mb-2" id="searchInput" placeholder="Search issues..." onkeyup="filterComplaints()">
                                <select class="form-select mb-2" id="categoryFilter" onchange="filterComplaints()">
                                    <option value="">All Categories</option>
                                    <?php
                                    $categories = getCategories();
                                    foreach ($categories as $cat):
                                    ?>
                                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select class="form-select mb-2" id="statusFilter" onchange="filterComplaints()">
                                    <option value="">All Statuses</option>
                                    <option value="pending">Pending</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="resolved">Resolved</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                                <select class="form-select" id="sortFilter" onchange="filterComplaints()">
                                    <option value="newest">Newest First</option>
                                    <option value="oldest">Oldest First</option>
                                    <option value="votes">Most Votes</option>
                                </select>
                            </div>
                            
                            <!-- Statistics -->
                            <div class="row text-center mb-3">
                                <div class="col-6">
                                    <div class="bg-light p-2 rounded">
                                        <div class="h5 mb-0"><?php echo $stats['total_complaints']; ?></div>
                                        <small class="text-muted">Total</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-light p-2 rounded">
                                        <div class="h5 mb-0"><?php echo $stats['resolved']; ?></div>
                                        <small class="text-muted">Resolved</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Complaints List -->
                    <div class="card shadow mt-3" style="max-height: 400px; overflow-y: auto;">
                        <div class="card-header">
                            <h6 class="mb-0">Recent Issues</h6>
                        </div>
                        <div id="complaintsList">
                            <?php
                            $filter = [
                                'limit' => 10,
                                'offset' => 0
                            ];
                            
                            if (!empty($_GET['search'])) {
                                $filter['search'] = $_GET['search'];
                            }
                            if (!empty($_GET['category'])) {
                                $filter['category_id'] = intval($_GET['category']);
                            }
                            if (!empty($_GET['status'])) {
                                $filter['status'] = $_GET['status'];
                            }
                            
                            $complaints = getComplaints($filter);
                            
                            if (empty($complaints)):
                            ?>
                                <div class="p-3 text-center text-muted">
                                    <i class="fas fa-info-circle"></i> No issues found.
                                </div>
                            <?php
                            else:
                                foreach ($complaints as $complaint):
                            ?>
                                <div class="p-3 border-bottom complaint-item" data-id="<?php echo $complaint['id']; ?>" onclick="focusComplaint(<?php echo $complaint['id']; ?>)">
                                    <div class="d-flex">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1"><?php echo htmlspecialchars($complaint['title']); ?></h6>
                                            <div class="d-flex gap-1 mb-1">
                                                <span class="badge badge-<?php echo getStatusBadgeClass($complaint['status']); ?> badge-sm">
                                                    <?php echo ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                                                </span>
                                                <span class="badge bg-info badge-sm"><?php echo htmlspecialchars($complaint['category_name']); ?></span>
                                            </div>
                                            <small class="text-muted">
                                                <i class="fas fa-thumbs-up"></i> <?php echo $complaint['vote_count']; ?> • 
                                                <?php echo date('M d', strtotime($complaint['created_at'])); ?>
                                            </small>
                                        </div>
                                        <div class="ms-2">
                                            <a href="<?php echo BASE_URL; ?>citizen/view_complaint.php?id=<?php echo $complaint['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php
                                endforeach;
                            endif;
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<script>
// Charts
const statusCtx = document.getElementById('statusChart');
if (statusCtx) {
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
}

const categoryCtx = document.getElementById('categoryChart');
if (categoryCtx) {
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
}

function filterComplaints() {
    const search = document.getElementById('searchInput')?.value || '';
    const category = document.getElementById('categoryFilter')?.value || '';
    const status = document.getElementById('statusFilter')?.value || '';
    const sort = document.getElementById('sortFilter')?.value || 'newest';
    
    let url = '<?php echo BASE_URL; ?>index.php?page=complaints';
    if (search) url += '&search=' + encodeURIComponent(search);
    if (category) url += '&category=' + encodeURIComponent(category);
    if (status) url += '&status=' + encodeURIComponent(status);
    
    window.location.href = url;
}

// Map functionality for complaints page
let map;
let allComplaints = [];
let currentMarkers = [];
let heatmapLayer = null;

document.addEventListener('DOMContentLoaded', function() {
    // Only initialize map if map div exists and we're on complaints page
    if (document.getElementById('map') && window.location.search.includes('page=complaints')) {
        // Initialize map
        map = L.map('map').setView([20.5937, 78.9629], 5); // Center on India
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        
        // Load complaints data
        loadComplaintsData();
        
        // Set up view toggle buttons with retry mechanism
        function setupButtons() {
            const markersBtn = document.getElementById('markersView');
            const heatmapBtn = document.getElementById('heatmapView');
            
            if (markersBtn && heatmapBtn) {
                markersBtn.addEventListener('click', function() {
                    this.classList.add('active');
                    heatmapBtn.classList.remove('active');
                    showMarkersView();
                });
                
                heatmapBtn.addEventListener('click', function() {
                    this.classList.add('active');
                    markersBtn.classList.remove('active');
                    showHeatmapView();
                });
            } else {
                // Retry after a short delay if buttons not found
                setTimeout(setupButtons, 100);
            }
        }
        
        setupButtons();
    }
});

function loadComplaintsData() {
    fetch('api/get_complaints.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                allComplaints = data.complaints;
                showMarkersView();
            }
        })
        .catch(error => console.error('Error loading complaints:', error));
}

function showMarkersView() {
    clearMap();
    
    const filteredComplaints = getFilteredComplaints();
    
    filteredComplaints.forEach(complaint => {
        if (complaint.latitude && complaint.longitude) {
            const marker = L.marker([complaint.latitude, complaint.longitude], {
                icon: getStatusIcon(complaint.status)
            }).addTo(map);
            
            marker.bindPopup(`
                <div class="popup-content">
                    <h6>${complaint.title}</h6>
                    <p class="mb-1">${complaint.description.substring(0, 100)}...</p>
                    <div class="mb-2">
                        <span class="badge badge-${getStatusBadgeClass(complaint.status)}">${complaint.status.replace('_', ' ')}</span>
                        <span class="badge bg-info">${complaint.category_name}</span>
                    </div>
                    <a href="citizen/view_complaint.php?id=${complaint.id}" class="btn btn-sm btn-primary">View Details</a>
                </div>
            `);
            
            currentMarkers.push(marker);
        }
    });
    
    if (filteredComplaints.length > 0) {
        const bounds = L.latLngBounds(filteredComplaints.map(c => [c.latitude, c.longitude]));
        map.fitBounds(bounds, { padding: [20, 20] });
    }
}

function showHeatmapView() {
    clearMap();
    
    const filteredComplaints = getFilteredComplaints();
    
    if (filteredComplaints.length > 0) {
        const heatmapData = filteredComplaints
            .filter(c => c.latitude && c.longitude)
            .map(c => [c.latitude, c.longitude, 1]);
        
        heatmapLayer = L.heatLayer(heatmapData, {
            radius: 25,
            blur: 15,
            maxZoom: 10,
            max: 1.0,
            gradient: {0.4: 'blue', 0.6: 'lime', 0.8: 'yellow', 1.0: 'red'}
        }).addTo(map);
        
        const bounds = L.latLngBounds(filteredComplaints.map(c => [c.latitude, c.longitude]));
        map.fitBounds(bounds, { padding: [20, 20] });
    }
}

function getFilteredComplaints() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const categoryId = document.getElementById('categoryFilter').value;
    const status = document.getElementById('statusFilter').value;
    const sortBy = document.getElementById('sortFilter').value;
    
    let filtered = allComplaints.filter(complaint => {
        const matchesSearch = !searchTerm || 
            complaint.title.toLowerCase().includes(searchTerm) || 
            complaint.description.toLowerCase().includes(searchTerm);
        const matchesCategory = !categoryId || complaint.category_id == categoryId;
        const matchesStatus = !status || complaint.status === status;
        
        return matchesSearch && matchesCategory && matchesStatus;
    });
    
    // Sort complaints
    filtered.sort((a, b) => {
        switch (sortBy) {
            case 'oldest':
                return new Date(a.created_at) - new Date(b.created_at);
            case 'votes':
                return b.vote_count - a.vote_count;
            default: // newest
                return new Date(b.created_at) - new Date(a.created_at);
        }
    });
    
    return filtered;
}

function filterComplaints() {
    const filteredComplaints = getFilteredComplaints();
    
    // Update list view
    const listContainer = document.getElementById('complaintsList');
    listContainer.innerHTML = '';
    
    if (filteredComplaints.length === 0) {
        listContainer.innerHTML = '<div class="p-3 text-center text-muted"><i class="fas fa-info-circle"></i> No issues found.</div>';
    } else {
        filteredComplaints.slice(0, 10).forEach(complaint => {
            const item = document.createElement('div');
            item.className = 'p-3 border-bottom complaint-item';
            item.setAttribute('data-id', complaint.id);
            item.onclick = () => focusComplaint(complaint.id);
            
            item.innerHTML = `
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <h6 class="mb-1">${complaint.title}</h6>
                        <div class="d-flex gap-1 mb-1">
                            <span class="badge badge-${getStatusBadgeClass(complaint.status)} badge-sm">${complaint.status.replace('_', ' ')}</span>
                            <span class="badge bg-info badge-sm">${complaint.category_name}</span>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-thumbs-up"></i> ${complaint.vote_count} • ${new Date(complaint.created_at).toLocaleDateString()}
                        </small>
                    </div>
                    <div class="ms-2">
                        <a href="citizen/view_complaint.php?id=${complaint.id}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
            `;
            
            listContainer.appendChild(item);
        });
    }
    
    // Update map view
    if (document.getElementById('markersView').classList.contains('active')) {
        showMarkersView();
    } else {
        showHeatmapView();
    }
}

function focusComplaint(complaintId) {
    const complaint = allComplaints.find(c => c.id == complaintId);
    if (complaint && complaint.latitude && complaint.longitude) {
        map.setView([complaint.latitude, complaint.longitude], 15);
        
        // Find and open the marker popup
        currentMarkers.forEach(marker => {
            const latlng = marker.getLatLng();
            if (latlng.lat === complaint.latitude && latlng.lng === complaint.longitude) {
                marker.openPopup();
            }
        });
    }
}

function clearMap() {
    currentMarkers.forEach(marker => map.removeLayer(marker));
    currentMarkers = [];
    
    if (heatmapLayer) {
        map.removeLayer(heatmapLayer);
        heatmapLayer = null;
    }
}

function getStatusIcon(status) {
    let color;
    switch (status) {
        case 'pending': color = 'red'; break;
        case 'in_progress': color = 'orange'; break;
        case 'resolved': color = 'green'; break;
        case 'rejected': color = 'gray'; break;
        default: color = 'blue';
    }
    
    return L.divIcon({
        className: 'custom-marker',
        html: `<div style="background-color: ${color}; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 4px rgba(0,0,0,0.3);"></div>`,
        iconSize: [20, 20],
        iconAnchor: [10, 10]
    });
}

function getStatusBadgeClass(status) {
    switch (status) {
        case 'pending': return 'danger';
        case 'in_progress': return 'warning';
        case 'resolved': return 'success';
        case 'rejected': return 'secondary';
        default: return 'primary';
    }
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
