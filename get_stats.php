<?php
session_start();
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

require_once('resource/php/core/init.php');

if (!isset($_SESSION['uname']))        { http_response_code(401); echo json_encode(['error'=>'Unauthorized']); exit(); }
if ($_SESSION['credentials'] !== '1') { http_response_code(403); echo json_encode(['error'=>'Forbidden']);    exit(); }

$config = new config();
$con    = $config->con();

$today = date('Y-m-d');

// Core counts
$total   = $con->query("SELECT COUNT(*) FROM tbl_request WHERE deleted_at IS NULL")->fetchColumn();
$pending = $con->query("SELECT COUNT(*) FROM tbl_request WHERE status='PENDING' AND deleted_at IS NULL")->fetchColumn();
$scanned = $con->query("SELECT COUNT(*) FROM tbl_request WHERE status='SCANNED' AND deleted_at IS NULL")->fetchColumn();
$deleted = $con->query("SELECT COUNT(*) FROM tbl_request WHERE deleted_at IS NOT NULL")->fetchColumn();

$s = $con->prepare("SELECT COUNT(*) FROM tbl_request WHERE DATE(timestamp) = ? AND deleted_at IS NULL");
$s->execute([$today]); $today_req = $s->fetchColumn();

$s = $con->prepare("SELECT COUNT(*) FROM tbl_request WHERE DATE(date_scanned) = ? AND deleted_at IS NULL");
$s->execute([$today]); $today_scn = $s->fetchColumn();

// By document type
$by_type_rows = $con->query("SELECT document_type, COUNT(*) as cnt
                              FROM tbl_request WHERE deleted_at IS NULL
                              GROUP BY document_type")->fetchAll(PDO::FETCH_ASSOC);
$by_type = [];
foreach ($by_type_rows as $r) $by_type[$r['document_type'] ?: 'unknown'] = (int)$r['cnt'];

// By course (top 5)
$by_course = $con->query("SELECT course, COUNT(*) as cnt
                           FROM tbl_request WHERE deleted_at IS NULL
                           GROUP BY course ORDER BY cnt DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// Average processing time (request → scanned), in hours
$avg_row = $con->query("SELECT AVG(TIMESTAMPDIFF(HOUR, timestamp, date_scanned)) as avg_hrs
                         FROM tbl_request
                         WHERE status='SCANNED' AND deleted_at IS NULL
                           AND date_scanned IS NOT NULL AND timestamp IS NOT NULL")->fetch();
$avg_hours = $avg_row['avg_hrs'] ? round((float)$avg_row['avg_hrs'], 1) : null;

// Recent audit activity (last 8)
$recent_logs = [];
try {
    $recent_logs = $con->query("SELECT user_id, action, details, timestamp
                                 FROM tbl_logs ORDER BY timestamp DESC LIMIT 8")
                       ->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) { /* table may not exist */ }

echo json_encode([
    'total'       => (int)$total,
    'pending'     => (int)$pending,
    'scanned'     => (int)$scanned,
    'deleted'     => (int)$deleted,
    'today_req'   => (int)$today_req,
    'today_scn'   => (int)$today_scn,
    'by_type'     => $by_type,
    'by_course'   => $by_course,
    'avg_hours'   => $avg_hours,
    'recent_logs' => $recent_logs,
]);
exit();
?>
