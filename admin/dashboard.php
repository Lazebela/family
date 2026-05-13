<?php
require_once '../config/db.php';
$page_title = 'Dashboard';
$page_subtitle = 'Overview & Statistics';
include 'layout.php';

// Get system statistics
$stats = callProcedureGetRows($conn, 'sp_admin_get_stats', '', []);
$stats = $stats[0] ?? ['total_parents' => 0, 'total_families' => 0, 'total_children' => 0, 'total_reports' => 0];

// Get recent activities
$recent_families = callProcedureGetRows($conn, 'sp_admin_get_all_families', '', []);
$recent_families = array_slice($recent_families, 0, 5);

$recent_reports = callProcedureGetRows($conn, 'sp_admin_get_all_reports', '', []);
$recent_reports = array_slice($recent_reports, 0, 5);

// Get recent children
$recent_children = callProcedureGetRows($conn, 'sp_admin_get_all_children', '', []);
$recent_children = array_slice($recent_children, 0, 5);
?>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card" style="border-left-color: #667eea;">
        <div class="stat-icon">
            <i class="fas fa-users" style="color: #667eea;"></i>
        </div>
        <div class="stat-info">
            <h3>Total Parents</h3>
            <div class="stat-number"><?php echo number_format($stats['total_parents']); ?></div>
            <div class="stat-trend">
                <i class="fas fa-arrow-up"></i> Active accounts
            </div>
        </div>
    </div>
    
    <div class="stat-card" style="border-left-color: #10b981;">
        <div class="stat-icon">
            <i class="fas fa-home" style="color: #10b981;"></i>
        </div>
        <div class="stat-info">
            <h3>Total Families</h3>
            <div class="stat-number"><?php echo number_format($stats['total_families']); ?></div>
            <div class="stat-trend">
                <i class="fas fa-users"></i> Registered families
            </div>
        </div>
    </div>
    
    <div class="stat-card" style="border-left-color: #f59e0b;">
        <div class="stat-icon">
            <i class="fas fa-child" style="color: #f59e0b;"></i>
        </div>
        <div class="stat-info">
            <h3>Total Children</h3>
            <div class="stat-number"><?php echo number_format($stats['total_children']); ?></div>
            <div class="stat-trend">
                <i class="fas fa-graduation-cap"></i> Students
            </div>
        </div>
    </div>
    
    <div class="stat-card" style="border-left-color: #ef4444;">
        <div class="stat-icon">
            <i class="fas fa-file-alt" style="color: #ef4444;"></i>
        </div>
        <div class="stat-info">
            <h3>Total Reports</h3>
            <div class="stat-number"><?php echo number_format($stats['total_reports']); ?></div>
            <div class="stat-trend">
                <i class="fas fa-upload"></i> Documents uploaded
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 25px; margin-bottom: 25px;">
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-chart-line"></i> System Overview</h2>
        </div>
        <div class="card-body">
            <canvas id="systemChart" style="max-height: 300px;"></canvas>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-percentage"></i> Distribution</h2>
        </div>
        <div class="card-body">
            <canvas id="distributionChart" style="max-height: 300px;"></canvas>
        </div>
    </div>
</div>

<!-- Recent Families -->
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-home"></i> Recent Families</h2>
        <a href="manage_families.php" class="btn btn-primary btn-sm">View All</a>
    </div>
    <div class="card-body">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Family Name</th>
                        <th>Created By</th>
                        <th>Children</th>
                        <th>Created Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_families as $family): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($family['family_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($family['created_by_name'] ?? 'N/A'); ?></td>
                        <td><span class="badge"><?php echo $family['total_children']; ?> children</span></td>
                        <td><?php echo date('M d, Y', strtotime($family['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Recent Reports & Children -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 25px;">
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-file-alt"></i> Recent Reports</h2>
            <a href="manage_reports.php" class="btn btn-primary btn-sm">View All</a>
        </div>
        <div class="card-body">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr><th>Title</th><th>Child</th><th>Date</th> </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_reports as $report): ?>
                        <tr>
                            <td><?php echo htmlspecialchars(substr($report['report_title'] ?? 'Untitled', 0, 30)); ?></td>
                            <td><?php echo htmlspecialchars($report['child_name']); ?></td>
                            <td><?php echo date('M d', strtotime($report['uploaded_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-child"></i> Recently Added Children</h2>
            <a href="manage_children.php" class="btn btn-primary btn-sm">View All</a>
        </div>
        <div class="card-body">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr><th>Child Name</th><th>Parent</th><th>Family</th><th>Reports</th> </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_children as $child): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($child['first_name'] . ' ' . $child['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($child['parent_name']); ?></td>
                            <td><?php echo htmlspecialchars($child['family_name']); ?></td>
                            <td><?php echo $child['total_reports']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Chart.js for Charts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // System Overview Chart
    const ctx1 = document.getElementById('systemChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: ['Parents', 'Families', 'Children', 'Reports'],
            datasets: [{
                label: 'Total Count',
                data: [
                    <?php echo $stats['total_parents']; ?>,
                    <?php echo $stats['total_families']; ?>,
                    <?php echo $stats['total_children']; ?>,
                    <?php echo $stats['total_reports']; ?>
                ],
                backgroundColor: [
                    'rgba(102, 126, 234, 0.7)',
                    'rgba(16, 185, 129, 0.7)',
                    'rgba(245, 158, 11, 0.7)',
                    'rgba(239, 68, 68, 0.7)'
                ],
                borderRadius: 10
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { display: false }
            }
        }
    });
    
    // Distribution Chart
    const ctx2 = document.getElementById('distributionChart').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Parents', 'Children', 'Families'],
            datasets: [{
                data: [
                    <?php echo $stats['total_parents']; ?>,
                    <?php echo $stats['total_children']; ?>,
                    <?php echo $stats['total_families']; ?>
                ],
                backgroundColor: ['#667eea', '#f59e0b', '#10b981'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>

<?php include 'layout_footer.php'; ?>