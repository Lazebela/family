<?php
require_once '../config/db.php';
$page_title = 'My Achievements';
include 'layout.php';

$child_id = $_SESSION['child_id'];
$reports = callProcedureGetRows($conn, 'sp_get_child_reports', 'i', [$child_id]);
$total_reports = count($reports);

// Calculate achievements
$achievements = [];
$achievements[] = ['name' => 'First Report', 'icon' => 'fas fa-star', 'achieved' => $total_reports >= 1, 'description' => 'Upload your first academic report'];
$achievements[] = ['name' => 'Consistent Learner', 'icon' => 'fas fa-calendar-check', 'achieved' => $total_reports >= 3, 'description' => 'Upload 3 reports'];
$achievements[] = ['name' => 'Dedicated Student', 'icon' => 'fas fa-graduation-cap', 'achieved' => $total_reports >= 5, 'description' => 'Upload 5 reports'];
$achievements[] = ['name' => 'Academic Champion', 'icon' => 'fas fa-trophy', 'achieved' => $total_reports >= 10, 'description' => 'Upload 10 reports'];
?>

<div class="card">
    <div class="card-header">
        <h2>
            <i class="fas fa-trophy"></i>
            My Achievements
        </h2>
    </div>
    <div class="card-body">
        <div class="stats-grid" style="margin-bottom: 20px;">
            <div class="stat-card" style="border-bottom-color: #f59e0b;">
                <div class="stat-icon">
                    <i class="fas fa-medal" style="color: #f59e0b;"></i>
                </div>
                <div class="stat-info">
                    <h3>Achievements Earned</h3>
                    <div class="stat-number">
                        <?php 
                        $earned = 0;
                        foreach($achievements as $ach) if($ach['achieved']) $earned++;
                        echo $earned . '/' . count($achievements);
                        ?>
                    </div>
                    <div class="stat-label">Keep going!</div>
                </div>
            </div>
            
            <div class="stat-card" style="border-bottom-color: #10b981;">
                <div class="stat-icon">
                    <i class="fas fa-chart-line" style="color: #10b981;"></i>
                </div>
                <div class="stat-info">
                    <h3>Progress</h3>
                    <div class="stat-number"><?php echo round(($earned / count($achievements)) * 100); ?>%</div>
                    <div class="stat-label">Completion rate</div>
                </div>
            </div>
        </div>
        
        <div style="display: grid; gap: 15px;">
            <?php foreach ($achievements as $achievement): ?>
            <div style="background: <?php echo $achievement['achieved'] ? '#d1fae5' : '#f1f5f9'; ?>; 
                        padding: 20px; 
                        border-radius: 15px; 
                        display: flex; 
                        align-items: center; 
                        gap: 20px;
                        border-left: 4px solid <?php echo $achievement['achieved'] ? '#10b981' : '#cbd5e1'; ?>;">
                <div style="font-size: 40px; color: <?php echo $achievement['achieved'] ? '#10b981' : '#cbd5e1'; ?>;">
                    <i class="<?php echo $achievement['icon']; ?>"></i>
                </div>
                <div style="flex: 1;">
                    <h4 style="margin: 0 0 5px 0; color: <?php echo $achievement['achieved'] ? '#065f46' : '#64748b'; ?>;">
                        <?php echo $achievement['name']; ?>
                        <?php if ($achievement['achieved']): ?>
                            <i class="fas fa-check-circle" style="color: #10b981;"></i>
                        <?php endif; ?>
                    </h4>
                    <p style="margin: 0; color: #64748b; font-size: 14px;">
                        <?php echo $achievement['description']; ?>
                    </p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'layout_footer.php'; ?>  