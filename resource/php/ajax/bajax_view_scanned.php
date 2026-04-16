<?php
session_start();

// Security check for admin
if (!isset($_SESSION['credentials']) || $_SESSION['credentials'] !== '1') {
    http_response_code(403);
    echo '<div class="alert alert-danger">Access denied. Admin privileges required.</div>';
    exit();
}

require_once('../core/init.php');

try {
    $bview = new bview_request();
    $bview->view_scanned();
} catch (Exception $e) {
    echo '<div class="alert alert-warning">Unable to load scanned documents. Please refresh the page.</div>';
    error_log('AJAX bajax_view_scanned error: ' . $e->getMessage());
}
?>
