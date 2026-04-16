<?php
session_start();

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

require_once ('resource/php/core/init.php');

// Authentication and admin check
if (!isset($_SESSION['uname'])) {
    header("Location: login.php");
    exit();
}

// Admin access check
if (!isset($_SESSION['credentials']) || $_SESSION['credentials'] !== '1') {
    header("Location: dashboard.php");
    exit();
}

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get user information
$user_name = htmlspecialchars($_SESSION['name'] ?? 'Admin', ENT_QUOTES, 'UTF-8');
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
    <meta name="description" content="MM Archive Admin Dashboard - Document Management System">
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="resource/css/bdashboard.css">
    
    <!-- Additional inline styles for enhanced table buttons -->
    <style>
        .btn-group-vertical .btn {
            font-size: 0.75rem;
            padding: 0.375rem 0.5rem;
            line-height: 1.2;
        }
        .function_btn {
            min-width: 80px;
        }
        .table td {
            vertical-align: middle;
        }
        .td_text {
            font-size: 0.875rem;
        }
        .th_text {
            font-weight: 600;
            font-size: 0.875rem;
        }
        .badge {
            font-size: 0.75rem;
        }
        .table-responsive {
            border-radius: 0.375rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .data-card {
            transition: all 0.3s ease;
        }
        .data-card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        
        /* Auto-refresh card */
        .auto-refresh-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(248, 250, 252, 0.8));
            border: 1px solid rgba(59, 130, 246, 0.15);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .auto-refresh-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #3b82f6, #4f46e5);
            border-radius: 12px 12px 0 0;
        }
        
        .auto-refresh-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 12px -1px rgba(0, 0, 0, 0.15), 0 4px 6px -1px rgba(0, 0, 0, 0.08);
            border-color: rgba(59, 130, 246, 0.25);
        }
        
        .refresh-icon-container {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.3);
            flex-shrink: 0;
        }
        
        .refresh-icon {
            color: white;
            font-size: 1rem;
            transition: transform 0.3s ease;
        }
        
        .refresh-icon.spinning {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .refresh-info {
            flex: 1;
            min-width: 0;
        }
        
        .refresh-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 2px;
            line-height: 1.2;
        }
        
        .refresh-timer {
            font-size: 0.75rem;
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .countdown-badge {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: white;
            padding: 2px 8px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.75rem;
            box-shadow: 0 1px 2px rgba(79, 70, 229, 0.3);
            min-width: 28px;
            text-align: center;
        }
        
        /* Override admin page-header styles for auto-refresh positioning */
        .page-header .auto-refresh-card {
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            flex-shrink: 0;
        }
        
        .page-header .d-flex.justify-content-between {
            align-items: center;
            gap: 2rem;
        }
        
        /* Ensure auto-refresh card is visible */
        .auto-refresh-card {
            z-index: 10;
            position: relative;
            display: flex !important;
            visibility: visible !important;
            opacity: 1 !important;
        }
        
        /* Mobile responsiveness for admin dashboard */
        @media (max-width: 768px) {
            .page-header .d-flex.justify-content-between {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .auto-refresh-card {
                width: 100%;
                max-width: 320px;
            }
        }
    </style>
    
    <title>Admin Dashboard - MM Archive System</title>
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
            <p class="nav-subtitle">Admin Dashboard</p>
        </div>
        
        <div class="user-info">
            <div class="user-avatar">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="user-details">
                <h6 class="user-name">Administrator</h6>
                <p class="user-title"><?php echo $user_name; ?></p>
                <small class="text-muted"><?php echo $current_time; ?></small>
            </div>
        </div>
        
        <ul class="nav-menu">
            <li class="nav-item active">
                <a href="bdashboard.php" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="users.php" class="nav-link">
                    <i class="fas fa-users-cog"></i>
                    <span>User Management</span>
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
                    <h1 class="page-title">Admin Dashboard</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item active">Administration</li>
                        </ol>
                    </nav>
                </div>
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
                                <h6 class="card-title text-primary mb-0">Total Requests</h6>
                                <h2 class="mt-2 mb-0" id="totalRequestsCount">-</h2>
                                <small class="text-muted">All time</small>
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
                                <h6 class="card-title text-success mb-0">Processed Today</h6>
                                <h2 class="mt-2 mb-0" id="processedCount">-</h2>
                                <small class="text-muted">Scanned documents</small>
                            </div>
                            <div class="flex-shrink-0">
                                <div class="dashboard-icon bg-success">
                                    <i class="fas fa-check-circle text-white"></i>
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
                                <h6 class="card-title text-warning mb-0">Pending Items</h6>
                                <h2 class="mt-2 mb-0" id="pendingCount">-</h2>
                                <small class="text-muted">Awaiting processing</small>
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
                                <h6 class="card-title text-info mb-0">System Status</h6>
                                <h2 class="mt-2 mb-0">
                                    <i class="fas fa-circle text-success" style="font-size: 1.5rem;"></i>
                                </h2>
                                <small class="text-muted">Online</small>
                            </div>
                            <div class="flex-shrink-0">
                                <div class="dashboard-icon bg-info">
                                    <i class="fas fa-server text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Data Tables -->
        <div class="row">
            <!-- All Document Requests -->
            <div class="col-12 mb-4">
                <div class="card data-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-list-alt me-2"></i>All Document Requests
                            </h5>
                            <div class="btn-group" role="group">
                                <a href="export_csv.php?filter=pending" class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-download me-1"></i>Export CSV
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" id="requestedDocuments">
                            <?php
                                try {
                                    $bview_request = new bview_request();
                                    $bview_request->view_requests();
                                } catch (Exception $e) {
                                    echo '<div class="alert alert-warning">Unable to load requested documents. Please refresh the page.</div>';
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Processed Documents -->
            <div class="col-12 mb-4">
                <div class="card data-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-check-square me-2"></i>Processed Documents
                            </h5>
                            <div class="btn-group" role="group">
                                <button class="btn btn-outline-info btn-sm" onclick="openStatsModal()">
                                    <i class="fas fa-chart-line me-1"></i>Stats
                                </button>
                                <a href="export_csv.php?filter=scanned" class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-download me-1"></i>Export CSV
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" id="scannedDocuments">
                            <?php
                                try {
                                    $bview_request = new bview_request();
                                    $bview_request->view_scanned();
                                } catch (Exception $e) {
                                    echo '<div class="alert alert-warning">Unable to load processed documents. Please refresh the page.</div>';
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

    <!-- Request Detail Modal -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background:linear-gradient(135deg,#8b5cf6,#7c3aed);color:white;">
                    <h5 class="modal-title"><i class="fas fa-file-alt me-2"></i>Request Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detailModalBody">
                    <div class="text-center py-4"><div class="spinner-border text-primary"></div></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Modal -->
    <div class="modal fade" id="statsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background:linear-gradient(135deg,#8b5cf6,#7c3aed);color:white;">
                    <h5 class="modal-title"><i class="fas fa-chart-line me-2"></i>System Statistics</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="statsModalBody">
                    <div class="text-center py-4"><div class="spinner-border text-primary"></div></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        // Admin Dashboard JavaScript
        let autoRefreshInterval;
        let autoRefreshCountdown;
        let refreshTimeRemaining = 30; // 30 seconds
        const REFRESH_INTERVAL = 30000; // 30 seconds in milliseconds
        
        $(document).ready(function() {
            // Initialize components
            initializeMobileMenu();
            
            // Initialize DataTables
            initializeDataTables();
            
            // Load initial counts by counting table rows (like user dashboard)
            setTimeout(function() {
                updateCountsSilently();
                console.log('📊 [ADMIN] Loading dashboard counts by counting table rows...');
            }, 3000); // Longer delay to ensure tables are fully loaded
            
            // Initialize automatic refresh system
            initializeAutoRefresh();
            
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
        
        function initializeDataTables() {
            // Initialize DataTables with delay to ensure DOM is ready
            setTimeout(function() {
                // Initialize main requests table
                if ($('#myTable').length > 0) {
                    $('#myTable').DataTable({
                        "responsive": true,
                        "pageLength": 10,
                        "lengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                        "order": [[0, "desc"]],
                        "columnDefs": [
                            { "orderable": false, "targets": -1 } // Disable sorting on Actions column
                        ],
                        "language": {
                            "search": "Search requests:",
                            "lengthMenu": "Show _MENU_ requests per page",
                            "info": "Showing _START_ to _END_ of _TOTAL_ requests",
                            "infoEmpty": "No requests found",
                            "infoFiltered": "(filtered from _MAX_ total requests)",
                            "zeroRecords": "No matching requests found",
                            "emptyTable": "No document requests available"
                        }
                    });
                }
                
                // Initialize processed documents table
                if ($('#myTable2').length > 0) {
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
                        }
                    });
                }
            }, 1500); // Delay to ensure tables are loaded via AJAX
        }
        
        function initializeAutoRefresh() {
            console.log('⚙️ Initializing automatic refresh system...');
            
            // Start the refresh interval
            autoRefreshInterval = setInterval(function() {
                console.log('🔄 Automatic refresh triggered');
                performAutoRefresh();
            }, REFRESH_INTERVAL);
            
            // Start the countdown timer
            startCountdownTimer();
            
            console.log('✅ Auto-refresh enabled: Every 30 seconds');
        }
        
        function startCountdownTimer() {
            refreshTimeRemaining = 30;
            updateCountdownDisplay();
            
            autoRefreshCountdown = setInterval(function() {
                refreshTimeRemaining--;
                updateCountdownDisplay();
                
                if (refreshTimeRemaining <= 0) {
                    refreshTimeRemaining = 30;
                }
            }, 1000);
        }
        
        function updateCountdownDisplay() {
            const minutes = Math.floor(refreshTimeRemaining / 60);
            const seconds = refreshTimeRemaining % 60;
            const timeDisplay = minutes > 0 ? `${minutes}:${seconds.toString().padStart(2, '0')}` : `${seconds}s`;
            
            $('#refresh-countdown').text(timeDisplay);
            
            // Update status text
            if (refreshTimeRemaining > 5) {
                $('#refresh-status').text('Auto-refresh enabled');
                $('#refresh-icon').removeClass('spinning');
            } else if (refreshTimeRemaining > 0) {
                $('#refresh-status').text('Refreshing in');
                $('#refresh-icon').addClass('spinning');
            } else {
                $('#refresh-status').text('Refreshing...');
                $('#refresh-icon').addClass('spinning');
            }
        }
        
        function performAutoRefresh() {
            console.log('🔄 Performing admin auto-refresh...');
            
            // Show refreshing state
            $('#refresh-status').text('Refreshing...');
            $('#refresh-icon').addClass('spinning');
            
            try {
                // Perform silent refresh without loading overlay
                silentRefreshRequests();
                silentRefreshScanned();
                updateCountsSilently();
                
                // Reset countdown
                refreshTimeRemaining = 30;
                
                // Update status after refresh
                setTimeout(function() {
                    $('#refresh-status').text('Auto-refresh enabled');
                    $('#refresh-icon').removeClass('spinning');
                }, 2000);
                
                console.log('✅ Admin auto-refresh completed');
            } catch (error) {
                console.error('❌ Auto-refresh error:', error);
                $('#refresh-status').text('Auto-refresh enabled');
                $('#refresh-icon').removeClass('spinning');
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
        
        function updateDashboardCounts() {
            setTimeout(function() {
                try {
                    const requestRows = $('#requestedDocuments table tbody tr').length || 0;
                    $('#totalRequestsCount').text(requestRows);
                    $('#pendingCount').text(requestRows);
                    
                    const processedRows = $('#scannedDocuments table tbody tr').length || 0;
                    $('#processedCount').text(processedRows);
                } catch (error) {
                    console.error('Error updating counts:', error);
                }
            }, 1000);
        }
        
        function refreshData() {
            console.log('🔄 Starting full data refresh...');
            showLoadingOverlay(true);
            
            try {
                refreshRequests();
                refreshScanned();
                
                setTimeout(function() {
                    updateDashboardCounts();
                    showLoadingOverlay(false);
                    showNotification('Data refreshed successfully!', 'success');
                    console.log('✅ Full data refresh completed');
                }, 1500);
            } catch (error) {
                console.error('❌ Error during refresh:', error);
                showLoadingOverlay(false);
                showNotification('Error refreshing data. Please try again.', 'error');
            }
        }
        
        function refreshRequests() {
            console.log('📄 Refreshing requests table...');
            
            try {
                // Destroy existing DataTable if it exists
                if ($.fn.DataTable.isDataTable('#myTable')) {
                    $('#myTable').DataTable().destroy();
                    console.log('🗜️ Destroyed existing requests DataTable');
                }
                
                $('#requestedDocuments').load('resource/php/ajax/bajax_view_request.php', function(response, status, xhr) {
                    if (status === 'success') {
                        console.log('✅ Requests data loaded successfully');
                        // Reinitialize DataTable for the main table
                        setTimeout(function() {
                            if ($('#myTable').length > 0) {
                                try {
                                    $('#myTable').DataTable({
                                        "responsive": true,
                                        "pageLength": 10,
                                        "lengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                                        "order": [[0, "desc"]],
                                        "columnDefs": [
                                            { "orderable": false, "targets": -1 }
                                        ],
                                        "language": {
                                            "search": "Search requests:",
                                            "lengthMenu": "Show _MENU_ requests per page",
                                            "info": "Showing _START_ to _END_ of _TOTAL_ requests",
                                            "infoEmpty": "No requests found",
                                            "infoFiltered": "(filtered from _MAX_ total requests)",
                                            "zeroRecords": "No matching requests found",
                                            "emptyTable": "No document requests available"
                                        }
                                    });
                                    console.log('📋 Requests DataTable reinitialized');
                                } catch (dtError) {
                                    console.error('❌ DataTable initialization error:', dtError);
                                }
                            } else {
                                console.warn('⚠️ myTable not found for reinitialization');
                            }
                            updateDashboardCounts();
                        }, 500);
                    } else {
                        console.error('❌ Failed to refresh requests data:', status, xhr.statusText);
                        if (xhr.status === 403) {
                            showNotification('Access denied. Please check your permissions.', 'error');
                        } else {
                            showNotification('Failed to refresh requests. Please try again.', 'error');
                        }
                    }
                });
            } catch (error) {
                console.error('❌ Error in refreshRequests:', error);
                showNotification('Error refreshing requests table.', 'error');
            }
        }
        
        function refreshScanned() {
            console.log('📁 Refreshing scanned documents table...');
            
            try {
                // Destroy existing DataTable if it exists
                if ($.fn.DataTable.isDataTable('#myTable2')) {
                    $('#myTable2').DataTable().destroy();
                    console.log('🗜️ Destroyed existing scanned DataTable');
                }
                
                $('#scannedDocuments').load('resource/php/ajax/bajax_view_scanned.php', function(response, status, xhr) {
                    if (status === 'success') {
                        console.log('✅ Scanned documents data loaded successfully');
                        // Reinitialize DataTable for the processed documents table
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
                                        }
                                    });
                                    console.log('📋 Scanned documents DataTable reinitialized');
                                } catch (dtError) {
                                    console.error('❌ DataTable initialization error:', dtError);
                                }
                            } else {
                                console.warn('⚠️ myTable2 not found for reinitialization');
                            }
                            updateDashboardCounts();
                        }, 500);
                    } else {
                        console.error('❌ Failed to refresh scanned data:', status, xhr.statusText);
                        if (xhr.status === 403) {
                            showNotification('Access denied. Please check your permissions.', 'error');
                        } else {
                            showNotification('Failed to refresh scanned documents. Please try again.', 'error');
                        }
                    }
                });
            } catch (error) {
                console.error('❌ Error in refreshScanned:', error);
                showNotification('Error refreshing scanned documents table.', 'error');
            }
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
            return confirm('Are you sure you want to logout from the admin dashboard?');
        }
        
        // Silent refresh functions for auto-refresh (no loading overlays)
        function silentRefreshRequests() {
            console.log('📄 Silent refresh: requests table...');
            
            try {
                // Destroy existing DataTable if it exists
                if ($.fn.DataTable.isDataTable('#myTable')) {
                    $('#myTable').DataTable().destroy();
                }
                
                $('#requestedDocuments').load('resource/php/ajax/bajax_view_request.php', function(response, status) {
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
                                        "columnDefs": [{ "orderable": false, "targets": -1 }],
                                        "language": {
                                            "search": "Search requests:",
                                            "lengthMenu": "Show _MENU_ requests per page",
                                            "info": "Showing _START_ to _END_ of _TOTAL_ requests",
                                            "infoEmpty": "No requests found",
                                            "infoFiltered": "(filtered from _MAX_ total requests)",
                                            "zeroRecords": "No matching requests found",
                                            "emptyTable": "No document requests available"
                                        }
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
                
                $('#scannedDocuments').load('resource/php/ajax/bajax_view_scanned.php', function(response, status) {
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
                                        }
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
            fetch('get_stats.php')
                .then(r => r.json())
                .then(data => {
                    if (data.error) return;
                    $('#totalRequestsCount').text(data.total);
                    $('#pendingCount').text(data.pending);
                    $('#processedCount').text(data.today_scn);
                })
                .catch(() => {
                    // Fallback: count visible rows
                    setTimeout(function() {
                        const requestRows = $('#requestedDocuments table tbody tr').length || 0;
                        $('#totalRequestsCount').text(requestRows);
                        $('#pendingCount').text(requestRows);
                        const processedRows = $('#scannedDocuments table tbody tr').length || 0;
                        $('#processedCount').text(processedRows);
                    }, 1500);
                });
        }

        // ── Request Detail Modal ───────────────────────────────────────────────
        $(document).on('click', '.clickable-row', function(e) {
            if ($(e.target).closest('button, a, form').length) return;
            const id = $(this).data('request-id');
            if (!id) return;
            const modal = new bootstrap.Modal(document.getElementById('detailModal'));
            $('#detailModalBody').html('<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>');
            modal.show();
            fetch('get_request_detail.php?id=' + id)
                .then(r => r.json())
                .then(d => {
                    if (d.error) { $('#detailModalBody').html('<div class="alert alert-danger">' + d.error + '</div>'); return; }
                    const badge = s => {
                        if (s === 'PENDING') return "<span class='td_requested'>PENDING</span>";
                        if (s === 'SCANNED') return "<span class='td_scanned'>SCANNED</span>";
                        return s;
                    };
                    const row = (label, val) => val ? `<tr><th style="width:35%">${label}</th><td>${val}</td></tr>` : '';
                    const logsHtml = d.logs.length ? d.logs.map(l =>
                        `<div class="d-flex align-items-start gap-2 mb-2">
                            <span class="badge bg-secondary" style="font-size:.7rem;white-space:nowrap;">${l.action}</span>
                            <div>
                                <small class="text-muted">${l.user_id} &mdash; ${l.timestamp}</small><br>
                                <small>${l.details}</small>
                            </div>
                        </div>`).join('') : '<p class="text-muted mb-0">No audit entries yet.</p>';

                    $('#detailModalBody').html(`
                        <div class="row g-3">
                            <div class="col-md-6">
                                <h6 class="fw-bold text-muted text-uppercase" style="font-size:.75rem;letter-spacing:.05em;">Request Info</h6>
                                <table class="table table-sm table-borderless">
                                    ${row('Request ID', '#' + d.id)}
                                    ${row('Requested By', d.rname)}
                                    ${row('Status', badge(d.status))}
                                    ${row('Date Requested', d.timestamp)}
                                    ${row('Document Type', d.document_type)}
                                    ${row('Notes', d.notes)}
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold text-muted text-uppercase" style="font-size:.75rem;letter-spacing:.05em;">Student Info</h6>
                                <table class="table table-sm table-borderless">
                                    ${row('Full Name', d.fullname)}
                                    ${row('Course', d.course)}
                                    ${row('Year Graduated', d.year_graduated)}
                                    ${row('Last Enrolled', d.last_enrolled)}
                                </table>
                                <h6 class="fw-bold text-muted text-uppercase mt-3" style="font-size:.75rem;letter-spacing:.05em;">Workflow Dates</h6>
                                <table class="table table-sm table-borderless">
                                    ${row('Pulled', d.date_pulled || '—')}
                                    ${row('Returned', d.date_returned || '—')}
                                    ${row('Scanned', d.date_scanned || '—')}
                                </table>
                            </div>
                        </div>
                        <hr>
                        <h6 class="fw-bold text-muted text-uppercase" style="font-size:.75rem;letter-spacing:.05em;">Audit Trail</h6>
                        <div class="p-2 bg-light rounded">${logsHtml}</div>
                    `);
                })
                .catch(() => $('#detailModalBody').html('<div class="alert alert-danger">Failed to load details.</div>'));
        });

        // ── Statistics Modal ───────────────────────────────────────────────────
        function openStatsModal() {
            const modal = new bootstrap.Modal(document.getElementById('statsModal'));
            $('#statsModalBody').html('<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>');
            modal.show();
            fetch('get_stats.php')
                .then(r => r.json())
                .then(d => {
                    const typeMap = { transcript:'Transcript', diploma:'Diploma', certificate:'Certificate', other:'Other' };
                    const typeRows = Object.entries(d.by_type).map(([k,v]) =>
                        `<tr><td>${typeMap[k]||k}</td><td class="text-end fw-bold">${v}</td></tr>`).join('');
                    const courseRows = (d.by_course || []).map(r =>
                        `<tr><td>${r.course || '—'}</td><td class="text-end fw-bold">${r.cnt}</td></tr>`).join('');
                    const logRows = (d.recent_logs || []).map(l =>
                        `<tr><td>${l.user_id}</td><td><span class="badge bg-secondary" style="font-size:.7rem">${l.action}</span></td><td class="text-muted" style="font-size:.8rem">${l.timestamp}</td></tr>`).join('') || '<tr><td colspan="3" class="text-muted">No logs yet</td></tr>';

                    $('#statsModalBody').html(`
                        <div class="row g-3 mb-4">
                            ${[['Total Requests', d.total, 'primary'], ['Pending', d.pending, 'warning'],
                               ['Scanned', d.scanned, 'success'], ['Deleted (Soft)', d.deleted, 'danger'],
                               ['Requested Today', d.today_req, 'info'], ['Scanned Today', d.today_scn, 'secondary']]
                              .map(([l,v,c]) => `<div class="col-6 col-md-4">
                                <div class="p-3 rounded text-center border border-${c} border-opacity-25 bg-${c} bg-opacity-10">
                                    <div style="font-size:1.75rem;font-weight:800;color:var(--bs-${c})">${v}</div>
                                    <div style="font-size:.75rem;color:#6b7280;font-weight:600;text-transform:uppercase">${l}</div>
                                </div></div>`).join('')}
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <h6 class="fw-bold text-muted text-uppercase" style="font-size:.75rem">By Document Type</h6>
                                <table class="table table-sm table-striped">${typeRows || '<tr><td class="text-muted">No data</td></tr>'}</table>
                            </div>
                            <div class="col-md-4">
                                <h6 class="fw-bold text-muted text-uppercase" style="font-size:.75rem">Top Courses</h6>
                                <table class="table table-sm table-striped">${courseRows || '<tr><td class="text-muted">No data</td></tr>'}</table>
                                ${d.avg_hours !== null ? `<p class="mt-2 text-muted" style="font-size:.8rem"><i class="fas fa-clock me-1"></i>Avg. processing time: <strong>${d.avg_hours}h</strong></p>` : ''}
                            </div>
                            <div class="col-md-4">
                                <h6 class="fw-bold text-muted text-uppercase" style="font-size:.75rem">Recent Activity</h6>
                                <table class="table table-sm" style="font-size:.8rem">
                                    <thead><tr><th>User</th><th>Action</th><th>Time</th></tr></thead>
                                    <tbody>${logRows}</tbody>
                                </table>
                            </div>
                        </div>
                    `);
                })
                .catch(() => $('#statsModalBody').html('<div class="alert alert-danger">Failed to load statistics.</div>'));
        }
        
        
        // Confirmation functions
        function confirmDelete(studentName) {
            return confirm(`Are you sure you want to delete the request for ${studentName}?\n\nThis action cannot be undone.`);
        }
        
        // Notification system
        function showNotification(message, type = 'success') {
            const alertClass = type === 'success' ? 'alert-success' : 
                             type === 'info' ? 'alert-info' : 
                             type === 'warning' ? 'alert-warning' : 'alert-danger';
            const icon = type === 'success' ? 'fas fa-check-circle' : 
                        type === 'info' ? 'fas fa-info-circle' :
                        type === 'warning' ? 'fas fa-exclamation-triangle' : 'fas fa-times-circle';
            
            const alert = $(`
                <div class="alert ${alertClass} alert-dismissible fade show position-fixed" role="alert" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                    <i class="${icon} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `);
            
            $('body').append(alert);
            
            // Auto-hide after 4 seconds
            setTimeout(() => {
                alert.alert('close');
            }, 4000);
        }
    </script>
</body>
</html>
