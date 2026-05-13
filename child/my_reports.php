<?php
require_once '../config/db.php';
$page_title = 'My Reports';
include 'layout.php';

$child_id = $_SESSION['child_id'];
$reports = callProcedureGetRows($conn, 'sp_get_child_reports', 'i', [$child_id]);
?>

<div class="card">
    <div class="card-header">
        <h2>
            <i class="fas fa-file-alt"></i>
            All My Reports
        </h2>
        <a href="upload_report.php" class="btn-upload">
            <i class="fas fa-plus"></i> Upload New
        </a>
    </div>
    <div class="card-body">
        <?php if (!empty($reports)): ?>
            <div class="reports-grid">
                <?php foreach ($reports as $report): ?>
                <div class="report-item">
                    <div class="report-icon">
                        <?php 
                        $ext = pathinfo($report['file_name'], PATHINFO_EXTENSION);
                        if($ext == 'pdf') echo '<i class="fas fa-file-pdf" style="color: #ef4444;"></i>';
                        elseif($ext == 'jpg' || $ext == 'jpeg' || $ext == 'png') echo '<i class="fas fa-file-image" style="color: #10b981;"></i>';
                        else echo '<i class="fas fa-file-alt" style="color: #667eea;"></i>';
                        ?>
                    </div>
                    <div class="report-title"><?php echo htmlspecialchars($report['report_title'] ?? 'Untitled'); ?></div>
                    <div class="report-date">
                        <i class="fas fa-calendar"></i> <?php echo date('F d, Y h:i A', strtotime($report['uploaded_at'])); ?>
                    </div>
                    <div class="report-filename">
                        <i class="fas fa-paperclip"></i> <?php echo htmlspecialchars($report['file_name']); ?>
                    </div>
                    <a href="../<?php echo $report['file_path']; ?>" target="_blank" class="btn-view">
                        <i class="fas fa-eye"></i> View Report
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-folder-open"></i>
                </div>
                <h3>No Reports Found</h3>
                <p>You haven't uploaded any reports yet.</p>
                <a href="upload_report.php" class="btn-upload">
                    <i class="fas fa-upload"></i> Upload Your First Report
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'layout_footer.php'; ?>