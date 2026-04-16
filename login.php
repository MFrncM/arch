<?php
session_start();
require_once ('resource/php/core/init.php');

// Redirect if already logged in
if (isset($_SESSION['uname'])) {
    header("Location: dashboard.php");
    exit();
}

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle error/info messages
$error_message = '';
$info_message  = '';
if (isset($_SESSION['login_error'])) {
    $error_message = $_SESSION['login_error'];
    unset($_SESSION['login_error']);
}
if (isset($_GET['reason']) && $_GET['reason'] === 'timeout') {
    $info_message = 'Your session expired due to inactivity. Please sign in again.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="MM Archive System - Secure Login">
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
    <link rel="stylesheet" href="resource/css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <title>Login - MM Archive System</title>
</head>
<body>
    <!-- Background Elements -->
    <div class="bg-elements">
        <div class="bg-circle bg-circle-1"></div>
        <div class="bg-circle bg-circle-2"></div>
        <div class="bg-circle bg-circle-3"></div>
    </div>
    
    <div class="login-wrapper">
        <div class="container-fluid h-100">
            <div class="row h-100 align-items-center justify-content-center">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="login-card">
                        <!-- Logo and Header -->
                        <div class="login-header text-center mb-4">
                            <div class="logo-container mb-3">
                                <img src="resource/img/ceu_logo.jpg" alt="CEU Logo" class="login-logo">
                            </div>
                            <h1 class="login-title">Welcome Back</h1>
                            <p class="login-subtitle">Sign in to your MM Archive account</p>
                        </div>
                        
                        <!-- Session Timeout Alert -->
                        <?php if ($info_message): ?>
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="fas fa-clock me-2"></i>
                            <?php echo htmlspecialchars($info_message); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <!-- Error Alert -->
                        <?php if ($error_message): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?php echo htmlspecialchars($error_message); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Login Form -->
                <form id="loginForm" action="login_process.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                            
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="userName" name="uname" placeholder="Enter username" required autocomplete="username">
                                <label for="userName"><i class="fas fa-user me-2"></i>Username</label>
                            </div>
                            
                            <div class="form-floating mb-4">
                                <input type="password" class="form-control" id="userPassword" name="password" placeholder="Enter password" required autocomplete="current-password">
                                <label for="userPassword"><i class="fas fa-lock me-2"></i>Password</label>
                                <button type="button" class="password-toggle" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-login" id="loginBtn">
                                    <span class="btn-text"><i class="fas fa-sign-in-alt me-2"></i>Sign In</span>
                                    <span class="btn-loader d-none"><i class="fas fa-spinner fa-spin me-2"></i>Signing In...</span>
                                </button>
                            </div>
                            
                            <div class="text-center">
                                <small class="text-muted">
                                    <i class="fas fa-shield-alt me-1"></i>
                                    Your credentials are encrypted and secure
                                </small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="login-footer text-center">
        <small class="text-muted">
            &copy; <?php echo date('Y'); ?> MM Archive System. All rights reserved.
        </small>
    </footer>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="resource/js/login.js"></script>
</body>
</html>
