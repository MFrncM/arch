<?php
session_start();

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

ini_set('display_errors', '0');

require_once ('resource/php/core/init.php');

/**
 * Document Request Processing
 * Handles document requests with validation and security
 */

try {
    // Check if user is logged in
    if (!isset($_SESSION['uname'])) {
        throw new Exception('Please log in to submit a document request.');
    }

    // Check if request method is POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method.');
    }

    // CSRF validation
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        throw new Exception('Invalid security token. Please refresh the page and try again.');
    }

    // Get and validate input data
    $fullname = $_POST['fullname'] ?? '';
    $yeargraduated = $_POST['yeargraduated'] ?? '';
    $lastenrolled = $_POST['lastenrolled'] ?? '';
    $course = $_POST['course'] ?? '';
    $document_type = $_POST['document_type'] ?? null;
    $notes = $_POST['notes'] ?? null;

    // Basic validation
    if (empty($fullname)) {
        throw new Exception('Full name is required.');
    }

    if (empty($course)) {
        throw new Exception('Course selection is required.');
    }

    // Create and process the request
    $request_documents = new request_documents(
        $fullname,
        $yeargraduated,
        $lastenrolled,
        $course,
        $document_type,
        $notes
    );
    
    // Process the request
    $result = $request_documents->process_request();
    
    if ($result) {
        // Set success message
        $_SESSION['success_message'] = 'Document request submitted successfully! You will be notified once processed.';
        
        // Log successful request
        error_log(sprintf(
            '[REQUEST SUCCESS] User: %s, Document for: %s, Course: %s, Time: %s',
            $_SESSION['name'] ?? 'Unknown',
            $fullname,
            $course,
            date('Y-m-d H:i:s')
        ));
    } else {
        throw new Exception('Failed to submit document request. Please try again.');
    }
    
} catch (Exception $e) {
    // Log the error
    error_log(sprintf(
        '[REQUEST ERROR] User: %s, Error: %s, Time: %s',
        $_SESSION['name'] ?? 'Unknown',
        $e->getMessage(),
        date('Y-m-d H:i:s')
    ));
    
    // Set error message
    $_SESSION['error_message'] = $e->getMessage();
}

// Redirect back to dashboard
if (isset($_SESSION['credentials']) && $_SESSION['credentials'] === '1') {
    header('Location: bdashboard.php');
} else {
    header('Location: dashboard.php');
}
exit();
?>
