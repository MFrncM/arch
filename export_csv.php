<?php
session_start();
require_once('resource/php/core/init.php');

if (!isset($_SESSION['uname']))           { header("Location: login.php"); exit(); }
if ($_SESSION['credentials'] !== '1')    { header("Location: dashboard.php"); exit(); }

$config = new config();
$con    = $config->con();

$filter = $_GET['filter'] ?? 'all'; // all | pending | scanned

$where = "WHERE deleted_at IS NULL";
$label = 'all';
if ($filter === 'pending') { $where .= " AND status = 'PENDING'"; $label = 'pending'; }
if ($filter === 'scanned') { $where .= " AND status = 'SCANNED'"; $label = 'scanned'; }

$rows = $con->query("SELECT id, rname, fullname, year_graduated, last_enrolled, course,
                            document_type, notes, status, remarks, remarks2, remarks3,
                            timestamp, date_pulled, date_returned, date_scanned
                     FROM tbl_request $where ORDER BY id DESC")
            ->fetchAll(PDO::FETCH_ASSOC);

// Audit log the export
try {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $con->prepare("INSERT INTO tbl_logs (user_id, action, details, ip_address, timestamp)
                   VALUES (?, 'CSV_EXPORT', ?, ?, NOW())")
        ->execute([$_SESSION['uname'], "Exported {$label} requests (" . count($rows) . " rows)", $ip]);
} catch (Exception $e) { /* log table may not exist yet */ }

$filename = 'mm_archive_' . $label . '_' . date('Ymd_His') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');

$out = fopen('php://output', 'w');

// UTF-8 BOM so Excel opens it correctly
fwrite($out, "\xEF\xBB\xBF");

fputcsv($out, [
    'ID', 'Requested By', 'Full Name', 'Year Graduated', 'Last Enrolled',
    'Course', 'Document Type', 'Notes', 'Status', 'Remarks',
    'Pulled', 'Filed', 'Date Requested', 'Date Pulled', 'Date Returned', 'Date Scanned'
]);

foreach ($rows as $r) {
    fputcsv($out, [
        $r['id'],
        $r['rname'],
        $r['fullname'],
        $r['year_graduated'],
        $r['last_enrolled'],
        $r['course'],
        $r['document_type'],
        $r['notes'],
        $r['status'],
        $r['remarks'],
        $r['remarks2'],
        $r['remarks3'],
        $r['timestamp'],
        $r['date_pulled'],
        $r['date_returned'],
        $r['date_scanned'],
    ]);
}

fclose($out);
exit();
?>
