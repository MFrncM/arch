<?php
session_start();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

require_once('resource/php/core/init.php');

if (!isset($_SESSION['uname'])) { header("Location: login.php"); exit(); }
if (!isset($_SESSION['credentials']) || $_SESSION['credentials'] !== '1') {
    header("Location: dashboard.php"); exit();
}
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$user_name = htmlspecialchars($_SESSION['name'] ?? 'Admin', ENT_QUOTES, 'UTF-8');
$csrf      = htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8');

$config = new config();
$con    = $config->con();
$users  = $con->query("SELECT id, uname, name, credentials, status,
                               last_login, date_created
                        FROM tbl_account ORDER BY credentials ASC, name ASC")
              ->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Management — MM Archive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="resource/css/bdashboard.css">
    <style>
        .td_text { font-size: .875rem; }
        .th_text { font-weight: 600; font-size: .875rem; }
        .status-active   { background:#d1fae5;color:#065f46;padding:.25rem .6rem;border-radius:.375rem;font-size:.75rem;font-weight:700; }
        .status-inactive { background:#fee2e2;color:#991b1b;padding:.25rem .6rem;border-radius:.375rem;font-size:.75rem;font-weight:700; }
        .role-admin { background:linear-gradient(135deg,#e0e7ff,#c7d2fe);color:#4338ca;padding:.25rem .6rem;border-radius:.375rem;font-size:.75rem;font-weight:700; }
        .role-staff { background:linear-gradient(135deg,#f3f4f6,#e5e7eb);color:#374151;padding:.25rem .6rem;border-radius:.375rem;font-size:.75rem;font-weight:700; }
    </style>
</head>
<body>
<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-container">
            <img src="resource/img/ceu_logo.jpg" alt="CEU Logo" class="nav-logo">
        </div>
        <h4 class="nav-title">MM Archive</h4>
        <p class="nav-subtitle">Admin Panel</p>
    </div>
    <div class="user-info">
        <div class="user-avatar"><i class="fas fa-user-shield"></i></div>
        <div class="user-details">
            <h6>Administrator</h6>
            <p><?= $user_name ?></p>
        </div>
    </div>
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="bdashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
        </li>
        <li class="nav-item active">
            <a href="users.php" class="nav-link"><i class="fas fa-users-cog"></i><span>User Management</span></a>
        </li>
    </ul>
    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn" onclick="return confirm('Logout?')">
            <i class="fas fa-sign-out-alt"></i><span>Logout</span>
        </a>
    </div>
</nav>

<main class="main-content">
    <button class="mobile-menu-toggle d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
        <i class="fas fa-bars"></i>
    </button>

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">User Management</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="bdashboard.php" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item active">User Management</li>
                    </ol>
                </nav>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="fas fa-user-plus me-2"></i>Add Staff Account
            </button>
        </div>
    </div>

    <div id="alertArea"></div>

    <div class="card data-card">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-users me-2"></i>Staff Accounts
                <span class="badge bg-secondary ms-2"><?= count($users) ?></span>
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-sm table-striped" id="usersTable">
                    <thead class="table-light">
                        <tr>
                            <th class="th_text text-center">ID</th>
                            <th class="th_text">Full Name</th>
                            <th class="th_text">Username</th>
                            <th class="th_text text-center">Role</th>
                            <th class="th_text text-center">Status</th>
                            <th class="th_text text-center">Last Login</th>
                            <th class="th_text text-center">Created</th>
                            <th class="th_text text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u):
                            $isMe = ((int)$u['id'] === (int)$_SESSION['id']);
                            $lastLogin = $u['last_login'] ? date('M j, Y g:ia', strtotime($u['last_login'])) : 'Never';
                            $createdAt = $u['date_created'] ? date('M j, Y', strtotime($u['date_created'])) : '—';
                        ?>
                        <tr>
                            <td class="text-center td_text"><?= (int)$u['id'] ?></td>
                            <td class="td_text">
                                <?= htmlspecialchars($u['name'], ENT_QUOTES, 'UTF-8') ?>
                                <?php if ($isMe): ?>
                                    <span class="badge bg-info ms-1" style="font-size:.65rem;">You</span>
                                <?php endif; ?>
                            </td>
                            <td class="td_text"><?= htmlspecialchars($u['uname'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-center">
                                <?php if ($u['credentials'] === '1'): ?>
                                    <span class="role-admin"><i class="fas fa-shield-alt me-1"></i>Admin</span>
                                <?php else: ?>
                                    <span class="role-staff"><i class="fas fa-user me-1"></i>Staff</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php $active = !isset($u['status']) || (int)$u['status'] === 1; ?>
                                <?php if ($active): ?>
                                    <span class="status-active"><i class="fas fa-circle me-1"></i>Active</span>
                                <?php else: ?>
                                    <span class="status-inactive"><i class="fas fa-circle me-1"></i>Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center td_text"><?= htmlspecialchars($lastLogin, ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-center td_text"><?= htmlspecialchars($createdAt, ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <?php
                                        $j = fn($v) => htmlspecialchars(json_encode($v), ENT_QUOTES, 'UTF-8');
                                    ?>
                                    <button class="btn btn-outline-primary btn-sm"
                                            onclick="openEditModal(<?= (int)$u['id'] ?>, <?= $j($u['uname']) ?>, <?= $j($u['name']) ?>, <?= $j($u['credentials']) ?>)"
                                            title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php if (!$isMe): ?>
                                    <button class="btn btn-outline-<?= $active ? 'warning' : 'success' ?> btn-sm"
                                            onclick="toggleStatus(<?= (int)$u['id'] ?>, <?= $j($u['name']) ?>, <?= $active ? 1 : 0 ?>)"
                                            title="<?= $active ? 'Deactivate' : 'Activate' ?>">
                                        <i class="fas fa-<?= $active ? 'ban' : 'check' ?>"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Add Staff Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addUserForm">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" required maxlength="100" placeholder="e.g. Juan Dela Cruz">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="uname" required minlength="3" maxlength="50" placeholder="e.g. jdelacruz">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" name="password" required minlength="8" placeholder="Min. 8 characters">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                        <select class="form-select" name="credentials" required>
                            <option value="2">Staff (Student Records Assistant)</option>
                            <option value="1">Admin (Records Department)</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitAdd()">
                    <i class="fas fa-save me-1"></i>Create Account
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user-edit me-2"></i>Edit Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="user_id" id="edit_user_id">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" class="form-control" id="edit_uname" disabled>
                        <small class="text-muted">Username cannot be changed.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="edit_name" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">New Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Leave blank to keep current password" minlength="8">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                        <select class="form-select" name="credentials" id="edit_credentials" required>
                            <option value="2">Staff (Student Records Assistant)</option>
                            <option value="1">Admin (Records Department)</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitEdit()">
                    <i class="fas fa-save me-1"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<div class="mobile-overlay" id="mobileOverlay"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#usersTable').DataTable({
        responsive: true,
        pageLength: 25,
        order: [[0, 'asc']],
        columnDefs: [{ orderable: false, targets: -1 }],
        language: { search: "Search accounts:", emptyTable: "No accounts found" }
    });

    document.getElementById('mobileOverlay').addEventListener('click', function() {
        document.getElementById('sidebar').classList.remove('show');
        this.classList.remove('show');
    });
});

function openEditModal(id, uname, name, credentials) {
    document.getElementById('edit_user_id').value   = id;
    document.getElementById('edit_uname').value      = uname;
    document.getElementById('edit_name').value       = name;
    document.getElementById('edit_credentials').value = credentials;
    new bootstrap.Modal(document.getElementById('editUserModal')).show();
}

function submitAdd() {
    const form = document.getElementById('addUserForm');
    if (!form.checkValidity()) { form.reportValidity(); return; }
    postAction(new FormData(form), function() {
        bootstrap.Modal.getInstance(document.getElementById('addUserModal')).hide();
        location.reload();
    });
}

function submitEdit() {
    const form = document.getElementById('editUserForm');
    if (!form.checkValidity()) { form.reportValidity(); return; }
    postAction(new FormData(form), function() {
        bootstrap.Modal.getInstance(document.getElementById('editUserModal')).hide();
        location.reload();
    });
}

function toggleStatus(userId, userName, currentStatus) {
    const action = currentStatus === 1 ? 'deactivate' : 'activate';
    if (!confirm(`Are you sure you want to ${action} the account for ${userName}?`)) return;

    const fd = new FormData();
    fd.append('csrf_token', '<?= $csrf ?>');
    fd.append('action', 'toggle_status');
    fd.append('user_id', userId);
    postAction(fd, function() { location.reload(); });
}

function postAction(formData, onSuccess) {
    fetch('user_process.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            showAlert(data.message, data.success ? 'success' : 'danger');
            if (data.success && onSuccess) onSuccess();
        })
        .catch(() => showAlert('Request failed. Please try again.', 'danger'));
}

function showAlert(msg, type) {
    const area = document.getElementById('alertArea');
    area.innerHTML = `<div class="alert alert-${type} alert-dismissible fade show" role="alert">
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
        ${msg}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>`;
    area.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    setTimeout(() => area.innerHTML = '', 5000);
}
</script>
</body>
</html>
