<?php
// Footer Include
?>
    </div>
    
    <footer class="bg-dark text-white mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-city"></i> CivicConnect</h5>
                    <p class="text-muted">Making cities better, one complaint at a time.</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo BASE_URL; ?>index.php" class="text-decoration-none text-light">Home</a></li>
                        <li><a href="<?php echo BASE_URL; ?>citizen/add_complaint.php" class="text-decoration-none text-light">Report Issue</a></li>
                        <li><a href="<?php echo BASE_URL; ?>index.php?page=complaints" class="text-decoration-none text-light">View Complaints</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact</h5>
                    <p class="text-muted">
                        Email: support@civicconnect.com<br>
                        Phone: +91-9876543210<br>
                        Address: Civic Building, City Center
                    </p>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="text-center text-muted">
                <p>&copy; 2024 CivicConnect. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-..." crossorigin="anonymous"></script>
    
    <!-- Leaflet JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js" integrity="sha384-..." crossorigin="anonymous"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo BASE_URL; ?>assets/js/app.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/app.js'); ?>"></script>
</body>
</html>
