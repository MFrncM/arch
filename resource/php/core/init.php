<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/arch/resource/php/core/func.php';

spl_autoload_register(function($class) {
    require_once $_SERVER['DOCUMENT_ROOT'].'/arch/resource/php/class/'.$class.'.php';
});

// Session timeout: 30 minutes of inactivity
if (isset($_SESSION['uname'])) {
    $session_timeout = 1800;
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $session_timeout) {
        session_unset();
        session_destroy();
        header("Location: /arch/login.php?reason=timeout");
        exit();
    }
    $_SESSION['last_activity'] = time();
}

