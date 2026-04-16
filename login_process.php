<?php
session_start();

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

ini_set('display_errors', '0');

require_once ('resource/php/core/init.php');

/**
 * Secure Login Processing
 * Handles user authentication with security measures
 */

try {
    // Check if request method is POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Ensure we have a CSRF token for future requests
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    
    // CSRF validation
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        throw new Exception('Invalid security token. Please refresh the page and try again.');
    }

    // Rate limiting check (basic implementation)
    $max_attempts = 5;
    $lockout_time = 300; // 5 minutes
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $current_time = time();
    
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = [];
    }
    
    // Clean old attempts
    $_SESSION['login_attempts'] = array_filter($_SESSION['login_attempts'], function($attempt) use ($current_time, $lockout_time) {
        return ($current_time - $attempt) < $lockout_time;
    });
    
    // Check if too many attempts
    if (count($_SESSION['login_attempts']) >= $max_attempts) {
        throw new Exception('Too many login attempts. Please try again in 5 minutes.');
    }

    // Validate and sanitize input
    if (!isset($_POST['uname']) || !isset($_POST['password'])) {
        throw new Exception('Please fill in all required fields.');
    }

    $username = trim($_POST['uname']);
    $password = $_POST['password'];

    // Basic validation
    if (empty($username)) {
        throw new Exception('Username is required.');
    }

    if (empty($password)) {
        throw new Exception('Password is required.');
    }


    // Log the login attempt for security monitoring
    error_log(sprintf('[LOGIN ATTEMPT] Username: %s, IP: %s, Time: %s', $username, $ip_address, date('Y-m-d H:i:s')));

    // Process login using the existing login class
    $login = new login($username, $password);
    $result = $login->process_login();

    // If we reach this point and no exception was thrown, login was successful
    // Clear failed attempts on successful login
    unset($_SESSION['login_attempts']);
    unset($_SESSION['csrf_token']); // Generate new token after successful login
    
    // Log successful login
    error_log(sprintf('[LOGIN SUCCESS] Username: %s, IP: %s, Time: %s', $username, $ip_address, date('Y-m-d H:i:s')));
    
    // Regenerate session ID for security
    session_regenerate_id(true);
    
    // Redirect to appropriate dashboard
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
        header('Location: bdashboard.php');
    } else {
        header('Location: dashboard.php');
    }
    exit();

} catch (Exception $e) {
    // Record failed attempt
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = [];
    }
    $_SESSION['login_attempts'][] = time();
    
    // Log the error for security monitoring
    error_log(sprintf('[LOGIN FAILED] Error: %s, IP: %s, Username: %s, Time: %s', 
        $e->getMessage(), 
        $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0', 
        $_POST['uname'] ?? 'N/A', 
        date('Y-m-d H:i:s')
    ));
    
    // Store error message in session
    $_SESSION['login_error'] = $e->getMessage();
    
    // Redirect back to login page
    header('Location: login.php');
    exit();
}
?>
