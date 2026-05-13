<?php
require_once '../config/db.php';
$page_title = 'My Dashboard';
include 'layout.php';

$child_id = $_SESSION['child_id'];

// Get child's reports
$reports = callProcedureGetRows($conn, 'sp_get_child_reports', 'i', [$child_id]);
$total_reports = count($reports);

// Calculate stats
$recent_reports = array_slice($reports, 0, 3);
$oldest_report = !empty($reports) ? $reports[count($reports) - 1] : null;
$latest_report = !empty($reports) ? $reports[0] : null;
?>

<!-- Welcome Banner -->
<div class="welcome-banner">
    <h1>Welcome back, <?php echo $_SESSION['child_first_name']; ?>! </h1>
    <p>Track your academic progress and manage your school reports easily.</p>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card" style="border-bottom-color: #667eea;">
        <div class="stat-icon">
            <i class="fas fa-file-alt" style="color: #667eea;"></i>
        </div>
        <div class="stat-info">
            <h3>Total Reports</h3>
            <div class="stat-number"><?php echo $total_reports; ?></div>
            <div class="stat-label">Academic documents</div>
        </div>
    </div>
    
    <div class="stat-card" style="border-bottom-color: #10b981;">
        <div class="stat-icon">
            <i class="fas fa-calendar-alt" style="color: #10b981;"></i>
        </div>
        <div class="stat-info">
            <h3>Member Since</h3>
            <div class="stat-number"><?php echo date('M Y', strtotime($_SESSION['created_at'] ?? 'now')); ?></div>
            <div class="stat-label">Active student</div>
        </div>
    </div>
    
    <div class="stat-card" style="border-bottom-color: #f59e0b;">
        <div class="stat-icon">
            <i class="fas fa-clock" style="color: #f59e0b;"></i>
        </div>
        <div class="stat-info">
            <h3>Last Upload</h3>
            <div class="stat-number">
                <?php echo $latest_report ? date('M d', strtotime($latest_report['uploaded_at'])) : 'No reports'; ?>
            </div>
            <div class="stat-label">Most recent activity</div>
        </div>
    </div>
    
    <div class="stat-card" style="border-bottom-color: #ef4444;">
        <div class="stat-icon">
            <i class="fas fa-star" style="color: #ef4444;"></i>
        </div>
        <div class="stat-info">
            <h3>Student ID</h3>
            <div class="stat-number">#<?php echo $_SESSION['child_id']; ?></div>
            <div class="stat-label">Your unique identifier</div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    <a href="upload_report.php" class="action-btn">
        <i class="fas fa-upload"></i>
        <span>Upload Report</span>
    </a>
    <a href="my_reports.php" class="action-btn">
        <i class="fas fa-folder-open"></i>
        <span>View All Reports</span>
    </a>
    <a href="profile.php" class="action-btn">
        <i class="fas fa-user-edit"></i>
        <span>Edit Profile</span>
    </a>
</div>

<!-- Recent Reports -->
<div class="card">
    <div class="card-header">
        <h2>
            <i class="fas fa-history"></i>
            Recent Reports
        </h2>
        <?php if ($total_reports > 0): ?>
            <a href="my_reports.php" class="btn-upload">
                View All <i class="fas fa-arrow-right"></i>
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <?php if ($total_reports > 0): ?>
            <div class="reports-grid">
                <?php foreach ($recent_reports as $report): ?>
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
                        <i class="fas fa-calendar"></i> <?php echo date('F d, Y', strtotime($report['uploaded_at'])); ?>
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
                <h3>No Reports Yet</h3>
                <p>You haven't uploaded any academic reports yet.</p>
                <a href="upload_report.php" class="btn-upload">
                    <i class="fas fa-upload"></i> Upload Your First Report
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Tips Card -->
<div class="card">
    <div class="card-header">
        <h2>
            <i class="fas fa-lightbulb"></i>
            Quick Tips
        </h2>
    </div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
            <div style="display: flex; align-items: center; gap: 15px;">
                <i class="fas fa-upload" style="font-size: 30px; color: #667eea;"></i>
                <div>
                    <strong>Upload Reports Easily</strong>
                    <p style="font-size: 13px; color: #64748b; margin-top: 5px;">PDF, JPG, PNG files up to 5MB</p>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <i class="fas fa-lock" style="font-size: 30px; color: #10b981;"></i>
                <div>
                    <strong>Keep Your Password Safe</strong>
                    <p style="font-size: 13px; color: #64748b; margin-top: 5px;">Never share your login details</p>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <i class="fas fa-chart-line" style="font-size: 30px; color: #f59e0b;"></i>
                <div>
                    <strong>Track Your Progress</strong>
                    <p style="font-size: 13px; color: #64748b; margin-top: 5px;">Upload reports to monitor improvement</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'layout_footer.php'; ?>