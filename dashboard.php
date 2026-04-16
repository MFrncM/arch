<?php
session_start();

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

require_once ('resource/php/core/init.php');

// Authentication check
if (!isset($_SESSION['uname'])) {
    header("Location: login.php");
    exit();
}

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get user information
$user_name = htmlspecialchars($_SESSION['name'] ?? 'User', ENT_QUOTES, 'UTF-8');
$user_role = $_SESSION['user_role'] ?? 'user';
$current_time = date('F j, Y g:i A');

// Handle success/error messages
$success_message = '';
$error_message = '';
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="MM Archive Dashboard - Document Management System">
    <meta name="author" content="MM Archive">
    
    <!-- Security Headers -->
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <meta http-equiv="X-Frame-Options" content="DENY">
    <meta http-equiv="X-XSS-Protection" content="1; mode=block">
    
    <!-- Preload critical resources -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" as="style">
    
    <!-- Stylesheets -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.15.2/css/selectize.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="resource/css/dashboard.css">
    
    <title>Dashboard - MM Archive System</title>
</head>
<body>
    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="loading-overlay d-none">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
    
    <!-- Navigation Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo-container">
                <img src="resource/img/ceu_logo.jpg" alt="CEU Logo" class="nav-logo">
            </div>
            <h4 class="nav-title">MM Archive</h4>
            <p class="nav-subtitle">Document Management</p>
        </div>
        
        <div class="user-info">
            <div class="user-avatar">
                <i class="fas fa-user-circle"></i>
            </div>
            <div class="user-details">
                <h6 class="user-name">Welcome back,</h6>
                <p class="user-title"><?php echo $user_name; ?></p>
                <small class="text-muted"><?php echo $current_time; ?></small>
            </div>
        </div>
        
        <ul class="nav-menu">
            <li class="nav-item active">
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
        </ul>
        
        <div class="sidebar-footer">
            <a href="logout.php" class="logout-btn" onclick="return confirmLogout()">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle d-lg-none" id="mobileMenuToggle">
            <i class="fas fa-bars"></i>
        </button>
        
        <!-- Page Header -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title">Document Management</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </nav>
                </div>
                <div class="header-actions d-flex align-items-center gap-3">
                    <!-- Auto-refresh status card -->
                    <div class="auto-refresh-card">
                        <div class="d-flex align-items-center">
                            <div class="refresh-icon-container me-3">
                                <i class="fas fa-sync-alt refresh-icon" id="refresh-icon"></i>
                            </div>
                            <div class="refresh-info">
                                <div class="refresh-title" id="refresh-status">Auto-refresh enabled</div>
                                <div class="refresh-timer">Next refresh in <span class="countdown-badge" id="refresh-countdown">30s</span></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Request Document Button -->
                    <button class="btn btn-primary btn-lg shadow-sm request-btn" data-bs-toggle="modal" data-bs-target="#requestModal">
                        <i class="fas fa-plus me-2"></i>
                        <span>New Request</span>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Alert Messages -->
        <?php if ($success_message): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?php echo htmlspecialchars($success_message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <?php echo htmlspecialchars($error_message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>
        
        <!-- Dashboard Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card dashboard-card border-primary">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="card-title text-primary mb-0">Today's Requests</h6>
                                <h2 class="mt-2 mb-0" id="todayRequestsCount">-</h2>
                            </div>
                            <div class="flex-shrink-0">
                                <div class="dashboard-icon bg-primary">
                                    <i class="fas fa-file-alt text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card dashboard-card border-success">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="card-title text-success mb-0">Scanned Documents</h6>
                                <h2 class="mt-2 mb-0" id="scannedCount">-</h2>
                            </div>
                            <div class="flex-shrink-0">
                                <div class="dashboard-icon bg-success">
                                    <i class="fas fa-scanner text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card dashboard-card border-warning">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="card-title text-warning mb-0">Pending Requests</h6>
                                <h2 class="mt-2 mb-0" id="pendingCount">-</h2>
                            </div>
                            <div class="flex-shrink-0">
                                <div class="dashboard-icon bg-warning">
                                    <i class="fas fa-clock text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card dashboard-card border-info">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="card-title text-info mb-0">Total Documents</h6>
                                <h2 class="mt-2 mb-0" id="totalCount">-</h2>
                            </div>
                            <div class="flex-shrink-0">
                                <div class="dashboard-icon bg-info">
                                    <i class="fas fa-archive text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Data Tables -->
        <div class="row">
            <!-- Requested Documents -->
            <div class="col-12 mb-4">
                <div class="card data-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-list-alt me-2"></i>Today's Document Requests
                            </h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" id="requestedDocuments">
                            <?php
                                try {
                                    $view = new view_request();
                                    $view->view_requests();
                                } catch (Exception $e) {
                                    echo '<div class="alert alert-warning">Unable to load requested documents. Please refresh the page.</div>';
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Scanned Documents -->
            <div class="col-12 mb-4">
                <div class="card data-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-scanner me-2"></i>Scanned Documents
                            </h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" id="scannedDocuments">
                            <?php
                                try {
                                    $view = new view_request();
                                    $view->view_scanned();
                                } catch (Exception $e) {
                                    echo '<div class="alert alert-warning">Unable to load scanned documents. Please refresh the page.</div>';
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- Document Request Modal -->
    <div class="modal fade" id="requestModal" tabindex="-1" aria-labelledby="requestModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="requestModalLabel">
                        <i class="fas fa-plus-circle me-2"></i>Request Document
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="requestForm" action="request_docu_process.php" method="POST" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="fullName" class="form-label">
                                <i class="fas fa-user me-1"></i>Full Name *
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="fullName" 
                                   name="fullname" 
                                   placeholder="Last Name - First Name - Middle Name (if Married, Maiden Name)" 
                                   required>
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="yearGraduated" class="form-label">
                                        <i class="fas fa-graduation-cap me-1"></i>Year Graduated
                                    </label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="yearGraduated" 
                                           name="yeargraduated" 
                                           placeholder="e.g., 2020" 
                                           min="1950" 
                                           max="<?php echo date('Y'); ?>">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="lastEnrolled" class="form-label">
                                        <i class="fas fa-calendar me-1"></i>Last Enrolled
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="lastEnrolled" 
                                           name="lastenrolled" 
                                           placeholder="Be specific (e.g., 2019-2020 School Year)">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="courseSelect" class="form-label">
                                <i class="fas fa-book me-1"></i>Course *
                            </label>
                            <select class="form-select" id="courseSelect" name="course" required>
                                <option value="">Select a course...</option>
                                <?php
                                try {
                                    $course_selection = new course_selection();
                                    $course_selection->view_course();
                                } catch (Exception $e) {
                                    echo '<option value="" disabled>Error loading courses</option>';
                                }
                                ?>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="documentType" class="form-label">
                                <i class="fas fa-file-alt me-1"></i>Document Type
                            </label>
                            <select class="form-select" id="documentType" name="document_type">
                                <option value="">Select document type (optional)</option>
                                <option value="transcript">Transcript of Records</option>
                                <option value="diploma">Diploma</option>
                                <option value="certificate">Certificate</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">
                                <i class="fas fa-sticky-note me-1"></i>Additional Notes
                            </label>
                            <textarea class="form-control" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3" 
                                      placeholder="Any additional information or special requests..."></textarea>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" id="submitRequestBtn">
                            <span class="btn-text">
                                <i class="fas fa-paper-plane me-1"></i>Submit Request
                            </span>
                            <span class="btn-loader d-none">
                                <i class="fas fa-spinner fa-spin me-1"></i>Submitting...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.15.2/js/selectize.min.js"></script>
    
    <script>
        // Dashboard JavaScript
        $(document).ready(function() {
            // Initialize components with delay
            initializeDashboard();
            initializeForm();
            initializeMobileMenu();
            
            // Initialize DataTables after a delay to ensure DOM is ready
            setTimeout(function() {
                initializeDataTables();
                // Load initial counts from database
                updateCountsSilently();
            }, 1000);
            
            // Initialize auto-refresh system
            initializeAutoRefresh();
        });
        
        function initializeDashboard() {
            // Selectize for course dropdown
            $('#courseSelect').selectize({
                placeholder: 'Select a course...',
                sortField: 'text',
                searchField: 'text'
            });
            
            // Document type selectize
            $('#documentType').selectize({
                placeholder: 'Select document type (optional)'
            });
        }
        
        function initializeDataTables() {
            // Initialize DataTables with comprehensive configuration
            setTimeout(function() {
                // Initialize main requests table
                try {
                    if ($('#myTable').length > 0) {
                        if ($.fn.DataTable.isDataTable('#myTable')) {
                            $('#myTable').DataTable().destroy();
                        }
                        $('#myTable').DataTable({
                            "responsive": true,
                            "pageLength": 10,
                            "lengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                            "order": [[0, "desc"]],
                            "language": {
                                "search": "Search requests:",
                                "lengthMenu": "Show _MENU_ requests per page",
                                "info": "Showing _START_ to _END_ of _TOTAL_ requests",
                                "infoEmpty": "No requests found",
                                "infoFiltered": "(filtered from _MAX_ total requests)",
                                "zeroRecords": "No matching requests found",
                                "emptyTable": "No document requests available",
                                "paginate": {
                                    "first": "First",
                                    "last": "Last",
                                    "next": "Next",
                                    "previous": "Previous"
                                }
                            },
                            "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                            "processing": true
                        });
                        console.log('✓ DataTable #myTable initialized successfully');
                    }
                } catch (e) {
                    console.log('DataTable #myTable initialization error:', e.message);
                }
                
                // Initialize processed documents table
                try {
                    if ($('#myTable2').length > 0) {
                        if ($.fn.DataTable.isDataTable('#myTable2')) {
                            $('#myTable2').DataTable().destroy();
                        }
                        $('#myTable2').DataTable({
                            "responsive": true,
                            "pageLength": 10,
                            "lengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                            "order": [[0, "desc"]],
                            "language": {
                                "search": "Search processed documents:",
                                "lengthMenu": "Show _MENU_ documents per page",
                                "info": "Showing _START_ to _END_ of _TOTAL_ documents",
                                "infoEmpty": "No documents found",
                                "infoFiltered": "(filtered from _MAX_ total documents)",
                                "zeroRecords": "No matching documents found",
                                "emptyTable": "No processed documents available",
                                "paginate": {
                                    "first": "First",
                                    "last": "Last",
                                    "next": "Next",
                                    "previous": "Previous"
                                }
                            },
                            "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                            "processing": true
                        });
                        console.log('✓ DataTable #myTable2 initialized successfully');
                    }
                } catch (e) {
                    console.log('DataTable #myTable2 initialization error:', e.message);
                }
            }, 500); // Small delay to ensure tables are rendered
        }
        
        function initializeForm() {
            const requestForm = document.getElementById('requestForm');
            if (requestForm) {
                requestForm.addEventListener('submit', handleFormSubmit);
            }
        }
        
        function initializeMobileMenu() {
            const mobileToggle = document.getElementById('mobileMenuToggle');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobileOverlay');
            
            if (mobileToggle) {
                mobileToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                    overlay.classList.toggle('show');
                });
            }
            
            if (overlay) {
                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                });
            }
        }
        
        function handleFormSubmit(e) {
            e.preventDefault();
            
            // Validate form
            if (!validateForm()) {
                return;
            }
            
            // Show loading state
            showLoadingState(true);
            
            // Submit form
            setTimeout(() => {
                e.target.submit();
            }, 500);
        }
        
        function validateForm() {
            const form = document.getElementById('requestForm');
            const fullName = document.getElementById('fullName');
            const courseSelect = document.getElementById('courseSelect');
            const yearGraduated = document.getElementById('yearGraduated');
            
            let isValid = true;
            
            // Validate full name
            if (!fullName.value.trim()) {
                showFieldError(fullName, 'Full name is required');
                isValid = false;
            } else {
                clearFieldError(fullName);
            }
            
            // Validate course
            if (!courseSelect.value) {
                showFieldError(courseSelect, 'Please select a course');
                isValid = false;
            } else {
                clearFieldError(courseSelect);
            }
            
            // Validate year graduated if provided
            if (yearGraduated.value.trim()) {
                const year = parseInt(yearGraduated.value);
                const currentYear = new Date().getFullYear();
                if (isNaN(year) || year < 1950 || year > currentYear) {
                    showFieldError(yearGraduated, 'Please enter a valid graduation year');
                    isValid = false;
                } else {
                    clearFieldError(yearGraduated);
                }
            } else {
                clearFieldError(yearGraduated);
            }
            
            return isValid;
        }
        
        function showFieldError(field, message) {
            field.classList.add('is-invalid');
            const feedback = field.parentNode.querySelector('.invalid-feedback');
            if (feedback) {
                feedback.textContent = message;
            }
        }
        
        function clearFieldError(field) {
            field.classList.remove('is-invalid');
            const feedback = field.parentNode.querySelector('.invalid-feedback');
            if (feedback) {
                feedback.textContent = '';
            }
        }
        
        function showLoadingState(loading) {
            const btn = document.getElementById('submitRequestBtn');
            const btnText = btn.querySelector('.btn-text');
            const btnLoader = btn.querySelector('.btn-loader');
            
            if (loading) {
                btnText.classList.add('d-none');
                btnLoader.classList.remove('d-none');
                btn.disabled = true;
            } else {
                btnText.classList.remove('d-none');
                btnLoader.classList.add('d-none');
                btn.disabled = false;
            }
        }
        
        // Auto-refresh system variables
        let autoRefreshInterval;
        let countdownInterval;
        let refreshCountdown = 30; // seconds
        
        function initializeAutoRefresh() {
            console.log('🔄 Initializing auto-refresh system...');
            
            // Clear any existing intervals
            if (autoRefreshInterval) clearInterval(autoRefreshInterval);
            if (countdownInterval) clearInterval(countdownInterval);
            
            // Start auto-refresh
            startAutoRefresh();
            
            console.log('✅ Auto-refresh system initialized - refreshing every 30 seconds');
        }
        
        function startAutoRefresh() {
            // Reset countdown
            refreshCountdown = 30;
            updateCountdownDisplay();
            
            // Start countdown timer (updates every second)
            countdownInterval = setInterval(function() {
                refreshCountdown--;
                updateCountdownDisplay();
                
                if (refreshCountdown <= 0) {
                    performSilentRefresh();
                    refreshCountdown = 30; // Reset for next cycle
                }
            }, 1000);
        }
        
        function updateCountdownDisplay() {
            const minutes = Math.floor(refreshCountdown / 60);
            const seconds = refreshCountdown % 60;
            const timeDisplay = minutes > 0 ? `${minutes}:${seconds.toString().padStart(2, '0')}` : `${seconds}s`;
            
            $('#refresh-countdown').text(timeDisplay);
            
            // Update status text
            if (refreshCountdown > 5) {
                $('#refresh-status').text('Next refresh in');
                $('#refresh-icon').removeClass('spinning');
            } else if (refreshCountdown > 0) {
                $('#refresh-status').text('Refreshing in');
                $('#refresh-icon').addClass('spinning');
            } else {
                $('#refresh-status').text('Refreshing...');
                $('#refresh-icon').addClass('spinning');
            }
        }
        
        function performSilentRefresh() {
            console.log('🔄 Performing silent refresh...');
            
            // Show refreshing state
            $('#refresh-status').text('Refreshing...');
            $('#refresh-icon').addClass('spinning');
            
            // Perform all refresh operations
            try {
                silentRefreshRequests();
                silentRefreshScanned();
                updateCountsSilently();
                
                // Reset status after a short delay
                setTimeout(function() {
                    $('#refresh-status').text('Next refresh in');
                    $('#refresh-icon').removeClass('spinning');
                }, 2000);
                
                console.log('✅ Silent refresh completed');
            } catch (error) {
                console.warn('⚠️ Error during silent refresh:', error);
                $('#refresh-status').text('Next refresh in');
                $('#refresh-icon').removeClass('spinning');
            }
        }
        
        function silentRefreshRequests() {
            console.log('📄 Silent refresh: requests table...');
            
            try {
                // Destroy existing DataTable if it exists
                if ($.fn.DataTable.isDataTable('#myTable')) {
                    $('#myTable').DataTable().destroy();
                }
                
                $('#requestedDocuments').load('resource/php/ajax/ajax_view_request.php', function(response, status) {
                    if (status === 'success') {
                        console.log('✅ Silent refresh: requests loaded');
                        // Reinitialize DataTable
                        setTimeout(function() {
                            if ($('#myTable').length > 0) {
                                try {
                                    $('#myTable').DataTable({
                                        "responsive": true,
                                        "pageLength": 10,
                                        "lengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                                        "order": [[0, "desc"]],
                                        "language": {
                                            "search": "Search requests:",
                                            "lengthMenu": "Show _MENU_ requests per page",
                                            "info": "Showing _START_ to _END_ of _TOTAL_ requests",
                                            "infoEmpty": "No requests found",
                                            "infoFiltered": "(filtered from _MAX_ total requests)",
                                            "zeroRecords": "No matching requests found",
                                            "emptyTable": "No document requests available"
                                        },
                                        "processing": true
                                    });
                                } catch (dtError) {
                                    console.warn('⚠️ Silent DataTable init error:', dtError);
                                }
                            }
                        }, 300);
                    } else {
                        console.warn('⚠️ Silent refresh requests failed:', status);
                    }
                });
            } catch (error) {
                console.warn('⚠️ Error in silentRefreshRequests:', error);
            }
        }
        
        function silentRefreshScanned() {
            console.log('📁 Silent refresh: scanned table...');
            
            try {
                // Destroy existing DataTable if it exists
                if ($.fn.DataTable.isDataTable('#myTable2')) {
                    $('#myTable2').DataTable().destroy();
                }
                
                $('#scannedDocuments').load('resource/php/ajax/ajax_view_scanned.php', function(response, status) {
                    if (status === 'success') {
                        console.log('✅ Silent refresh: scanned loaded');
                        // Reinitialize DataTable
                        setTimeout(function() {
                            if ($('#myTable2').length > 0) {
                                try {
                                    $('#myTable2').DataTable({
                                        "responsive": true,
                                        "pageLength": 10,
                                        "lengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                                        "order": [[0, "desc"]],
                                        "language": {
                                            "search": "Search processed documents:",
                                            "lengthMenu": "Show _MENU_ documents per page",
                                            "info": "Showing _START_ to _END_ of _TOTAL_ documents",
                                            "infoEmpty": "No documents found",
                                            "infoFiltered": "(filtered from _MAX_ total documents)",
                                            "zeroRecords": "No matching documents found",
                                            "emptyTable": "No processed documents available"
                                        },
                                        "processing": true
                                    });
                                } catch (dtError) {
                                    console.warn('⚠️ Silent DataTable init error:', dtError);
                                }
                            }
                        }, 300);
                    } else {
                        console.warn('⚠️ Silent refresh scanned failed:', status);
                    }
                });
            } catch (error) {
                console.warn('⚠️ Error in silentRefreshScanned:', error);
            }
        }
        
        function updateCountsSilently() {
            console.log('🔢 Silent refresh: updating dashboard counts...');
            
            try {
                $.ajax({
                    url: 'resource/php/ajax/get_user_dashboard_counts.php',
                    method: 'GET',
                    dataType: 'json',
                    timeout: 10000,
                    success: function(data) {
                        if (data && typeof data === 'object') {
                            // Update today's requests count
                            if (data.today_requests !== undefined) {
                                $('#todayRequestsCount').text(data.today_requests);
                                console.log('✅ Updated today requests count:', data.today_requests);
                            }
                            
                            // Update scanned documents count
                            if (data.scanned_documents !== undefined) {
                                $('#scannedCount').text(data.scanned_documents);
                                console.log('✅ Updated scanned count:', data.scanned_documents);
                            }
                            
                            // Update pending requests count
                            if (data.pending_requests !== undefined) {
                                $('#pendingCount').text(data.pending_requests);
                                console.log('✅ Updated pending count:', data.pending_requests);
                            }
                            
                            // Update total documents count
                            if (data.total_documents !== undefined) {
                                $('#totalCount').text(data.total_documents);
                                console.log('✅ Updated total count:', data.total_documents);
                            }
                            
                            console.log('✅ Dashboard counts updated silently from database');
                        } else {
                            console.warn('⚠️ Invalid count data received');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.warn('⚠️ Silent count update failed:', error);
                        // Fallback to manual count update
                        updateDashboardCounts();
                    }
                });
            } catch (error) {
                console.warn('⚠️ Error in updateCountsSilently:', error);
                // Fallback to manual count update
                updateDashboardCounts();
            }
        }
        
        function updateDashboardCounts() {
            // Update dashboard card counts by counting table rows
            setTimeout(function() {
                // Count request rows
                const requestRows = $('#requestedDocuments table tbody tr').length || 0;
                $('#todayRequestsCount').text(requestRows);
                $('#pendingCount').text(requestRows);
                
                // Count scanned document rows
                const scannedRows = $('#scannedDocuments table tbody tr').length || 0;
                $('#scannedCount').text(scannedRows);
                
                // Calculate total
                const total = requestRows + scannedRows;
                $('#totalCount').text(total);
                
                console.log('Dashboard counts updated:', {
                    requests: requestRows,
                    scanned: scannedRows,
                    total: total
                });
            }, 1000); // Give time for tables to load
        }
        
        function showLoadingOverlay(show) {
            const overlay = document.getElementById('loadingOverlay');
            if (show) {
                overlay.classList.remove('d-none');
            } else {
                overlay.classList.add('d-none');
            }
        }
        
        function confirmLogout() {
            return confirm('Are you sure you want to logout?');
        }
        
        // Show success notification
        function showNotification(message, type = 'success') {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const icon = type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-triangle';
            
            const alert = $(`
                <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                    <i class="${icon} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `);
            
            $('.page-header').after(alert);
            
            // Auto-hide after 5 seconds
            setTimeout(() => {
                alert.alert('close');
            }, 5000);
        }
    </script>
</body>
</html>
