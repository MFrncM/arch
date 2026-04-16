<?php
session_start();
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

require_once('resource/php/core/init.php');

if (!isset($_SESSION['uname']))        { http_response_code(401); echo json_encode(['error'=>'Unauthorized']); exit(); }
if ($_SESSION['credentials'] !== '1') { http_response_code(403); echo json_encode(['error'=>'Forbidden']);    exit(); }

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { http_response_code(400); echo json_encode(['error'=>'Invalid ID']); exit(); }

$config = new config();
$con    = $config->con();

$stmt = $con->prepare("SELECT * FROM tbl_request WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) { http_response_code(404); echo json_encode(['error'=>'Not found']); exit(); }

// Audit history for this request
$logs = [];
try {
    $ls = $con->prepare("SELECT user_id, action, details, ip_address, timestamp
                          FROM tbl_logs
                          WHERE details LIKE ?
                          ORDER BY timestamp ASC LIMIT 20");
    $ls->execute(["%request ID: {$id}%"]);
    $logs = $ls->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) { /* table may not exist */ }

$fmt = fn($dt) => ($dt && $dt !== '0000-00-00 00:00:00')
    ? date('F j, Y g:i A', strtotime($dt)) : null;

echo json_encode([
    'id'             => (int)$row['id'],
    'rname'          => $row['rname'],
    'fullname'       => $row['fullname'],
    'year_graduated' => $row['year_graduated'],
    'last_enrolled'  => $row['last_enrolled'],
    'course'         => $row['course'],
    'document_type'  => $row['document_type'],
    'notes'          => $row['notes'],
    'status'         => $row['status'],
    'remarks'        => $row['remarks'],
    'is_pulled'      => $row['remarks2'] === 'PULLED',
    'is_filed'       => $row['remarks3'] === 'FILED',
    'is_deleted'     => !empty($row['deleted_at']),
    'deleted_by'     => $row['deleted_by'] ?? null,
    'timestamp'      => $fmt($row['timestamp']),
    'date_pulled'    => $fmt($row['date_pulled']),
    'date_returned'  => $fmt($row['date_returned']),
    'date_scanned'   => $fmt($row['date_scanned']),
    'logs'           => $logs,
]);
exit();
?>
