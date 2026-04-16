<?php
ini_set('display_errors', '0');
session_start();
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

require_once('resource/php/core/init.php');

function jsonError(string $msg, int $code = 400): void {
    http_response_code($code);
    echo json_encode(['success' => false, 'message' => $msg]);
    exit();
}

function jsonOk(string $msg, array $extra = []): void {
    echo json_encode(array_merge(['success' => true, 'message' => $msg], $extra));
    exit();
}

// Auth checks
if (!isset($_SESSION['uname']))             jsonError('Authentication required.', 401);
if ($_SESSION['credentials'] !== '1')       jsonError('Admin access required.', 403);
if ($_SERVER['REQUEST_METHOD'] !== 'POST')  jsonError('Invalid request method.');

// CSRF
if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    jsonError('Invalid security token.');
}

$action = trim($_POST['action'] ?? '');
$config = new config();
$con    = $config->con();

// Helper: write audit log
function auditLog($con, string $user, string $action, string $details): void {
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $s  = $con->prepare("INSERT INTO tbl_logs (user_id, action, details, ip_address, timestamp)
                              VALUES (?, ?, ?, ?, NOW())");
        $s->execute([$user, $action, $details, $ip]);
    } catch (Exception $e) { error_log('Audit log failed: ' . $e->getMessage()); }
}

// ── ADD USER ─────────────────────────────────────────────────────────────────
if ($action === 'add') {
    $uname       = trim($_POST['uname'] ?? '');
    $name        = trim($_POST['name'] ?? '');
    $password    = $_POST['password'] ?? '';
    $credentials = trim($_POST['credentials'] ?? '2');

    if (empty($uname) || empty($name) || empty($password))
        jsonError('Username, full name, and password are required.');
    if (strlen($uname) < 3 || strlen($uname) > 50)
        jsonError('Username must be 3–50 characters.');
    if (strlen($password) < 8)
        jsonError('Password must be at least 8 characters.');
    if (!in_array($credentials, ['1', '2'], true))
        jsonError('Invalid role.');

    // Check duplicate username
    $check = $con->prepare("SELECT id FROM tbl_account WHERE uname = ?");
    $check->execute([$uname]);
    if ($check->fetch()) jsonError('Username already exists.');

    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    $stmt = $con->prepare("INSERT INTO tbl_account (uname, password, name, credentials, status, date_created)
                           VALUES (?, ?, ?, ?, 1, NOW())");
    $stmt->execute([$uname, $hash, $name, $credentials]);
    $newId = $con->lastInsertId();

    auditLog($con, $_SESSION['uname'], 'USER_CREATED',
        "Created account ID:{$newId} uname:{$uname} role:" . ($credentials === '1' ? 'admin' : 'staff'));

    jsonOk("Account '{$uname}' created successfully.");
}

// ── EDIT USER ─────────────────────────────────────────────────────────────────
if ($action === 'edit') {
    $user_id     = (int)($_POST['user_id'] ?? 0);
    $name        = trim($_POST['name'] ?? '');
    $credentials = trim($_POST['credentials'] ?? '2');
    $password    = $_POST['password'] ?? '';

    if (!$user_id || empty($name)) jsonError('User ID and full name are required.');
    if (!in_array($credentials, ['1', '2'], true)) jsonError('Invalid role.');

    // Prevent demoting self
    if ($user_id === (int)$_SESSION['id'] && $credentials !== '1')
        jsonError('You cannot change your own role.');

    if (!empty($password)) {
        if (strlen($password) < 8) jsonError('Password must be at least 8 characters.');
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = $con->prepare("UPDATE tbl_account SET name = ?, credentials = ?, password = ? WHERE id = ?");
        $stmt->execute([$name, $credentials, $hash, $user_id]);
    } else {
        $stmt = $con->prepare("UPDATE tbl_account SET name = ?, credentials = ? WHERE id = ?");
        $stmt->execute([$name, $credentials, $user_id]);
    }

    auditLog($con, $_SESSION['uname'], 'USER_UPDATED',
        "Updated account ID:{$user_id} name:{$name}" . (!empty($password) ? ' (password changed)' : ''));

    jsonOk('Account updated successfully.');
}

// ── TOGGLE STATUS ─────────────────────────────────────────────────────────────
if ($action === 'toggle_status') {
    $user_id = (int)($_POST['user_id'] ?? 0);
    if (!$user_id) jsonError('Invalid user ID.');

    // Prevent deactivating self
    if ($user_id === (int)$_SESSION['id'])
        jsonError('You cannot deactivate your own account.');

    $row = $con->prepare("SELECT status, uname FROM tbl_account WHERE id = ?");
    $row->execute([$user_id]);
    $user = $row->fetch();
    if (!$user) jsonError('User not found.');

    $newStatus = $user['status'] == 1 ? 0 : 1;
    $con->prepare("UPDATE tbl_account SET status = ? WHERE id = ?")->execute([$newStatus, $user_id]);

    $label = $newStatus ? 'activated' : 'deactivated';
    auditLog($con, $_SESSION['uname'], 'USER_STATUS_CHANGED',
        "Account ID:{$user_id} uname:{$user['uname']} {$label}");

    jsonOk("Account {$label} successfully.", ['new_status' => $newStatus]);
}

jsonError('Unknown action.');
?>
