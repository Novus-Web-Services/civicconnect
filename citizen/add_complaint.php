<?php
// Add Complaint Form
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole('citizen');

$page_title = "Report Issue";
$categories = getCategories();
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="card-title mb-4">
                        <i class="fas fa-plus-circle text-primary"></i> Report a Civic Issue
                    </h2>
                    
                    <form id="complaintForm" method="POST" action="<?php echo BASE_URL; ?>api/add_complaint.php" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">Issue Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Brief title of the issue" required>
                            <small class="text-muted">5-200 characters</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Detailed Description <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="description" name="description" rows="5" placeholder="Describe the issue in detail..." required></textarea>
                            <small class="text-muted">At least 10 characters</small>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">-- Select Category --</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>">
                                            <?php echo htmlspecialchars($cat['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="image" class="form-label">Upload Photo</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                <small class="text-muted">Max 5MB (JPEG, PNG, GIF)</small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Location <span class="text-danger">*</span></label>
                            <div id="map" style="height: 300px; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 10px;"></div>
                            <input type="hidden" id="location_lat" name="location_lat">
                            <input type="hidden" id="location_lng" name="location_lng">
                        </div>
                        
                        <div class="mb-3">
                            <label for="location_address" class="form-label">Location Address</label>
                            <input type="text" class="form-control" id="location_address" name="location_address" list="location_suggestions" placeholder="Enter address or search on map">
                            <datalist id="location_suggestions"></datalist>
                            <small class="text-muted">Type an address and select a match; map will move to that location.</small>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            Click on the map to mark the issue location
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane"></i> Submit Complaint
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
window.addEventListener('load', function () {
    if (typeof L === 'undefined') {
        console.error('Leaflet is not loaded. Map cannot be initialized.');
        return;
    }

    // Initialize map
    let map = L.map('map').setView([20.5937, 78.9629], 5); // Center on India
    let marker = null;

    const locationLat = document.getElementById('location_lat');
    const locationLng = document.getElementById('location_lng');
    const locationAddress = document.getElementById('location_address');
    const locationSuggestions = document.getElementById('location_suggestions');
    const suggestionMap = new Map();

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    function setMarker(lat, lng, address) {
        if (marker) {
            marker.setLatLng([lat, lng]);
        } else {
            marker = L.marker([lat, lng]).addTo(map);
        }
        locationLat.value = Number(lat).toFixed(6);
        locationLng.value = Number(lng).toFixed(6);
        if (address) {
            locationAddress.value = address;
        }
        map.setView([lat, lng], 15);
    }

    function debounce(fn, wait) {
        let timeout;
        return function (...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => fn.apply(this, args), wait);
        };
    }

    // Map click sets location + reverse geocode
    map.on('click', function (e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;

        setMarker(lat, lng, '');

        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(response => {
                if (!response.ok) throw new Error('Reverse geocoding failed');
                return response.json();
            })
            .then(data => {
                const address = data.display_name || data.address?.road || data.address?.city || '';
                if (address) {
                    locationAddress.value = address;
                }
            })
            .catch(err => {
                console.warn('Reverse geocode error:', err);
            });
    });

    // Autocomplete search
    const performSearch = debounce(query => {
        if (!query || query.length < 3) {
            locationSuggestions.innerHTML = '';
            return;
        }

        fetch(`https://nominatim.openstreetmap.org/search?format=json&addressdetails=1&limit=6&q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(results => {
                locationSuggestions.innerHTML = '';
                suggestionMap.clear();

                results.forEach(item => {
                    const safeValue = item.display_name;
                    const option = document.createElement('option');
                    option.value = safeValue;
                    locationSuggestions.appendChild(option);
                    suggestionMap.set(safeValue, item);
                });
            })
            .catch(err => {
                console.warn('Search geocode error:', err);
            });
    }, 350);

    locationAddress.addEventListener('input', function () {
        performSearch(this.value);
    });

    function applyAddressSelection() {
        const selected = suggestionMap.get(locationAddress.value);
        if (selected) {
            setMarker(selected.lat, selected.lon, selected.display_name);
            return true;
        }
        return false;
    }

    locationAddress.addEventListener('change', applyAddressSelection);
    locationAddress.addEventListener('blur', function () {
        if (!locationLat.value || !locationLng.value) {
            applyAddressSelection();
        }
    });
    locationAddress.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !locationLat.value) {
            if (applyAddressSelection()) {
                e.preventDefault();
            }
        }
    });

    // Handle form submission
    document.getElementById('complaintForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        // Validation
        if (!locationLat.value || !locationLng.value) {
            alert('Please click on the map or select a valid address to mark the issue location');
            return;
        }

        const btn = document.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';

        fetch('<?php echo BASE_URL; ?>api/add_complaint.php', {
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
                    alert('Complaint submitted successfully!');
                    window.location.href = data.redirect;
                } else {
                    alert('Error: ' + (data.message || 'Unknown error occurred'));
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Complaint';
                }
            })
            .catch(error => {
                console.error('Error submitting complaint:', error);
                alert('Error submitting complaint. Please try again.');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Complaint';
            });
    });
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
