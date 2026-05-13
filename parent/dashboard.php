<?php
require_once '../config/db.php';

$page_title = 'Dashboard';
include 'layout.php';

// Show success message if redirected after adding a child
$child_added = isset($_GET['child_added']) && $_GET['child_added'] == '1';

$parent_id = $_SESSION['user_id'];

// Get parent dashboard data
$parent_data = callProcedureGetRows($conn, 'sp_parent_dashboard', 'i', [$parent_id]);
$parent = $parent_data[0] ?? null;

// Get family children
$children = [];
$total_reports = 0;
if (isset($_SESSION['family_id']) && $_SESSION['family_id']) {
    $children = callProcedureGetRows($conn, 'sp_get_family_children', 'i', [$_SESSION['family_id']]);
    
    // Get report count for each child
    foreach ($children as &$child) {
        $reports = callProcedureGetRows($conn, 'sp_get_child_reports', 'i', [$child['child_id']]);
        $child['report_count'] = count($reports);
        $total_reports += $child['report_count'];
    }
}

$has_family = isset($_SESSION['family_id']) && $_SESSION['family_id'];
$children_count = count($children);
?>

<?php if ($child_added): ?>
    <div class="alert alert-success" style="margin: 1.5rem 0;">
        <i class="fas fa-circle-check" style="margin-right: 8px;"></i>
        Child was added successfully!
    </div>
<?php endif; ?>

<!-- Welcome Banner -->
<div class="welcome-banner">
    <h1>Welcome back, <?php echo $_SESSION['first_name']; ?>! </h1>
    <p>Track your children's academic progress, manage reports, and stay connected with their learning journey.</p>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card" style="border-left-color: #667eea;">
        <div class="stat-icon">
            <i class="fas fa-child" style="color: #667eea;"></i>
        </div>
        <div class="stat-info">
            <h3>Total Children</h3>
            <div class="stat-number"><?php echo $children_count; ?></div>
            <div class="stat-trend">
                <i class="fas fa-users"></i> In your family
            </div>
        </div>
    </div>
    
    <div class="stat-card" style="border-left-color: #10b981;">
        <div class="stat-icon">
            <i class="fas fa-file-alt" style="color: #10b981;"></i>
        </div>
        <div class="stat-info">
            <h3>Total Reports</h3>
            <div class="stat-number"><?php echo $total_reports; ?></div>
            <div class="stat-trend">
                <i class="fas fa-upload"></i> Academic documents
            </div>
        </div>
    </div>
    
    <div class="stat-card" style="border-left-color: #f59e0b;">
        <div class="stat-icon">
            <i class="fas fa-home" style="color: #f59e0b;"></i>
        </div>
        <div class="stat-info">
            <h3>Family Name</h3>
            <div class="stat-number" style="font-size: 20px;">
                <?php echo $has_family ? htmlspecialchars($parent['family_name']) : 'No Family'; ?>
            </div>
            <div class="stat-trend">
                <i class="fas fa-tag"></i> Family identifier
            </div>
        </div>
    </div>
    
    <div class="stat-card" style="border-left-color: #ef4444;">
        <div class="stat-icon">
            <i class="fas fa-calendar-alt" style="color: #ef4444;"></i>
        </div>
        <div class="stat-info">
            <h3>Member Since</h3>
            <div class="stat-number" style="font-size: 20px;">
                <?php echo date('M Y'); ?>
            </div>
            <div class="stat-trend">
                <i class="fas fa-clock"></i> Active parent
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    <?php if (!$has_family): ?>
    <a href="create_family.php" class="action-card">
        <i class="fas fa-home"></i>
        <span>Create Family</span>
    </a>
    <?php endif; ?>
    <a href="add_child.php" class="action-card">
        <i class="fas fa-user-plus"></i>
        <span>Add Child</span>
    </a>
    <a href="my_children.php" class="action-card">
        <i class="fas fa-children"></i>
        <span>My Children</span>
    </a>
    <a href="all_reports.php" class="action-card">
        <i class="fas fa-file-alt"></i>
        <span>View All Reports</span>
    </a>
    <a href="family_settings.php" class="action-card">
        <i class="fas fa-cog"></i>
        <span>Settings</span>
    </a>
</div>

<!-- My Children Section -->
<div class="card">
    <div class="card-header">
        <h2>
            <i class="fas fa-child"></i>
            My Children
        </h2>
        <a href="add_child.php" class="btn-primary">
            <i class="fas fa-plus"></i> Add Child
        </a>
    </div>
    <div class="card-body">
        <?php if ($has_family && !empty($children)): ?>
            <div class="children-grid">
                <?php foreach ($children as $child): ?>
                <div class="child-card">
                    <div class="child-avatar">
                        <?php echo strtoupper(substr($child['first_name'], 0, 1)); ?>
                    </div>
                    <div class="child-name">
                        <?php echo htmlspecialchars($child['first_name'] . ' ' . $child['last_name']); ?>
                    </div>
                    <div class="child-id">
                        <i class="fas fa-id-card"></i> ID: <?php echo $child['child_id']; ?>
                    </div>
                    <div class="child-stats">
                        <div class="child-stat">
                            <div class="child-stat-value"><?php echo $child['report_count']; ?></div>
                            <div class="child-stat-label">Reports</div>
                        </div>
                        <div class="child-stat">
                            <div class="child-stat-value">
                                <?php 
                                $last_report = callProcedureGetRows($conn, 'sp_get_child_reports', 'i', [$child['child_id']]);
                                echo !empty($last_report) ? date('M d', strtotime($last_report[0]['uploaded_at'])) : 'None';
                                ?>
                            </div>
                            <div class="child-stat-label">Last Upload</div>
                        </div>
                    </div>
                    <div class="child-actions">
                        <a href="view_reports.php?child_id=<?php echo $child['child_id']; ?>" class="btn-primary btn-sm">
                            <i class="fas fa-eye"></i> View Reports
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php elseif ($has_family && empty($children)): ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-child"></i>
                </div>
                <h3>No Children Added Yet</h3>
                <p>Start by adding your first child to the family.</p>
                <a href="add_child.php" class="btn-primary">
                    <i class="fas fa-plus"></i> Add Your First Child
                </a>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-home"></i>
                </div>
                <h3>No Family Created</h3>
                <p>Create a family first to start adding children and managing reports.</p>
                <a href="create_family.php" class="btn-primary">
                    <i class="fas fa-plus"></i> Create Your Family
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Recent Reports & Chart -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 25px;">
    <!-- Recent Reports -->
    <div class="card">
        <div class="card-header">
            <h2>
                <i class="fas fa-history"></i>
                Recent Reports
            </h2>
            <a href="all_reports.php" class="btn-outline btn-sm">View All</a>
        </div>
        <div class="card-body">
            <?php
            $all_reports = [];
            foreach ($children as $child) {
                $child_reports = callProcedureGetRows($conn, 'sp_get_child_reports', 'i', [$child['child_id']]);
                $all_reports = array_merge($all_reports, $child_reports);
            }
            usort($all_reports, function($a, $b) {
                return strtotime($b['uploaded_at']) - strtotime($a['uploaded_at']);
            });
            $recent_reports = array_slice($all_reports, 0, 5);
            ?>
            
            <?php if (!empty($recent_reports)): ?>
                <?php foreach ($recent_reports as $report): ?>
                <div class="report-item">
                    <div class="report-info">
                        <div class="report-title">
                            <?php echo htmlspecialchars($report['report_title'] ?? 'Untitled'); ?>
                        </div>
                        <div class="report-meta">
                            <i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($report['uploaded_at'])); ?>
                        </div>
                    </div>
                    <a href="../<?php echo $report['file_path']; ?>" target="_blank" class="btn-outline btn-sm">
                        <i class="fas fa-eye"></i> View
                    </a>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state" style="padding: 40px;">
                    <i class="fas fa-folder-open" style="font-size: 50px; color: #cbd5e1;"></i>
                    <p style="margin-top: 15px;">No reports uploaded yet</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Reports Chart -->
    <div class="card">
        <div class="card-header">
            <h2>
                <i class="fas fa-chart-bar"></i>
                Reports Overview
            </h2>
        </div>
        <div class="card-body">
            <canvas id="reportsChart" style="max-height: 300px;"></canvas>
        </div>
    </div>
</div>

<script>
// Reports Chart
const ctx = document.getElementById('reportsChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [<?php 
            foreach ($children as $child) {
                echo "'" . addslashes($child['first_name']) . "', ";
            }
        ?>],
        datasets: [{
            label: 'Number of Reports',
            data: [<?php 
                foreach ($children as $child) {
                    echo $child['report_count'] . ", ";
                }
            ?>],
            backgroundColor: 'rgba(102, 126, 234, 0.7)',
            borderColor: 'rgba(102, 126, 234, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
</script>

<?php include '../includes/footer.php'; ?>