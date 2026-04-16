<?php
session_start();

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

require_once('resource/php/core/init.php');

// Authentication check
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

    // Initialize database connection
    try {
        $config = new config();
        $con = $config->con();
    } catch (Exception $db_error) {
        throw new Exception('Database connection failed.');
    }

    // Get request details before deletion for logging
    $stmt = $con->prepare("SELECT id, fullname, rname, status FROM tbl_request WHERE id = ?");
    $stmt->execute([$request_id]);
    $request = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$request) {
        throw new Exception('Request not found.');
    }

    // Soft-delete the request
    $request_function = new request_function($request_id);
    $request_function->delete_item($_SESSION['uname']);
    $request_function->writeLog(
        $_SESSION['uname'],
        'DOCUMENT_DELETED',
        "Soft-deleted request ID: {$request_id}, Student: {$request['fullname']}, Requested by: {$request['rname']}"
    );

    $_SESSION['success_message'] = "Document request for {$request['fullname']} has been deleted successfully.";

} catch (InvalidArgumentException $e) {
    $_SESSION['error_message'] = 'Invalid request: ' . $e->getMessage();
} catch (Exception $e) {
    $_SESSION['error_message'] = 'Error deleting request: ' . $e->getMessage();
    error_log("Delete Process Error - User: " . ($_SESSION['uname'] ?? 'unknown') .
              ", ID: " . ($_POST['id'] ?? 'none') .
              ", Error: " . $e->getMessage());
}

header("Location: bdashboard.php");
exit();
?>
