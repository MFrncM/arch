<?php
session_start();

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

require_once('resource/php/core/init.php');

// Authentication and admin check
if (!isset($_SESSION['uname'])) {
    $_SESSION['error_message'] = 'Authentication required.';
    header("Location: login.php");
    exit();
}

// Admin access check
if (!isset($_SESSION['credentials']) || $_SESSION['credentials'] !== '1') {
    $_SESSION['error_message'] = 'Admin access required.';
    header("Location: dashboard.php");
    exit();
}

try {
    // Enforce POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method.');
    }

    // CSRF validation
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        throw new Exception('Invalid security token.');
    }

    // Validate ID parameter
    if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
        throw new InvalidArgumentException('Invalid request ID.');
    }

    $request_id = (int)$_POST['id'];
    
    // Initialize database connection with better error handling
    try {
        $config = new config();
        $con = $config->con();
    } catch (Exception $db_error) {
        throw new Exception('Database connection failed. Please ensure WAMP/MySQL is running and the database exists.');
    }
    
    // Check if request exists and is valid for pulling
    $stmt = $con->prepare("SELECT id, fullname, status, remarks2 FROM tbl_request WHERE id = ? AND status = 'PENDING'");
    $stmt->execute([$request_id]);
    $request = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$request) {
        throw new Exception('Request not found or already processed.');
    }
    
    // Check if already pulled
    if ($request['remarks2'] === 'PULLED') {
        $_SESSION['error_message'] = 'Document has already been pulled.';
        header("Location: bdashboard.php");
        exit();
    }
    
    // Try to use the existing request_function class if available
    if (class_exists('request_function')) {
        try {
            $request_function = new request_function($request_id);
            $request_function->pulled_item();
        } catch (Exception $rf_error) {
            // Fall back to direct database update
            $update_stmt = $con->prepare("
                UPDATE tbl_request 
                SET remarks2 = 'PULLED', 
                    date_pulled = CURRENT_TIMESTAMP,
                    remarks = 'Document pulled for processing'
                WHERE id = ?
            ");
            
            if (!$update_stmt->execute([$request_id])) {
                throw new Exception('Failed to update document status: ' . $rf_error->getMessage());
            }
        }
    } else {
        // Update request status to pulled directly
        $update_stmt = $con->prepare("
            UPDATE tbl_request 
            SET remarks2 = 'PULLED', 
                date_pulled = CURRENT_TIMESTAMP,
                remarks = 'Document pulled for processing'
            WHERE id = ?
        ");
        
        if (!$update_stmt->execute([$request_id])) {
            throw new Exception('Failed to update document status.');
        }
    }
    
    // Audit log
    $rf_log = new request_function($request_id);
    $rf_log->writeLog($_SESSION['uname'], 'DOCUMENT_PULLED',
        "Pulled request ID: {$request_id}, Student: {$request['fullname']}");
    
    $_SESSION['success_message'] = "Document for {$request['fullname']} has been marked as pulled successfully.";
    
} catch (InvalidArgumentException $e) {
    $_SESSION['error_message'] = 'Invalid request: ' . $e->getMessage();
} catch (Exception $e) {
    $_SESSION['error_message'] = 'Error processing request: ' . $e->getMessage();
    
    // Log error
    error_log("Pulled Process Error - User: " . ($_SESSION['uname'] ?? 'unknown') .
              ", ID: " . ($_POST['id'] ?? 'none') .
              ", Error: " . $e->getMessage());
}

// Redirect back to admin dashboard
header("Location: bdashboard.php");
exit();
?>
