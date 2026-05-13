<?php
require_once '../config/db.php';
$page_title = 'Manage Reports';
$page_subtitle = 'View and manage all uploaded academic reports';
include 'layout.php';

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $report_id = $_GET['delete'];
    
    $sql = "SELECT file_path FROM reports WHERE report_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $report_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $file_path = '../' . $row['file_path'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    $stmt->close();
    
    callProcedureExecute($conn, 'sp_admin_delete_report', 'i', [$report_id]);
    echo '<script>window.location.href="manage_reports.php";</script>';
    exit;
}

$reports = callProcedureGetRows($conn, 'sp_admin_get_all_reports', '', []);
?>

<?php include 'layout_footer.php'; ?>