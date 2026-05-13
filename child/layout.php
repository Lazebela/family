<?php
// Check if child is logged in
if (!isset($_SESSION['child_id'])) {
    redirect('login.php');
}

// Get current page name for active menu
$current_page = basename($_SERVER['PHP_SELF']);

// Get child's report count
$reports_count = 0;
$reports_result = callProcedureGetRows($conn, 'sp_get_child_reports', 'i', [$_SESSION['child_id']]);
$reports_count = count($reports_result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Child Dashboard - <?php echo $_SESSION['child_name']; ?></title>
    <link rel="stylesheet" href="../assets/css/child.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="child-wrapper">
        <!-- LEFT SIDEBAR -->
        <aside class="child-sidebar">
            <div class="sidebar-header">
                <h3> KidSpace</h3>
                <p>My Learning Portal</p>
            </div>
            
            <div class="child-profile">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($_SESSION['child_first_name'], 0, 1)); ?>
                </div>
                <div class="profile-name"><?php echo $_SESSION['child_name']; ?></div>
                <div class="profile-id">ID: <?php echo $_SESSION['child_id']; ?></div>
                <div class="profile-badge">Student Account</div>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-item <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                    <a href="dashboard.php">
                        <i class="fas fa-tachometer-alt nav-icon"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </div>
                <div class="nav-item <?php echo $current_page == 'my_reports.php' ? 'active' : ''; ?>">
                    <a href="my_reports.php">
                        <i class="fas fa-file-alt nav-icon"></i>
                        <span class="nav-text">My Reports</span>
                    </a>
                </div>
                <div class="nav-item <?php echo $current_page == 'upload_report.php' ? 'active' : ''; ?>">
                    <a href="upload_report.php">
                        <i class="fas fa-upload nav-icon"></i>
                        <span class="nav-text">Upload Report</span>
                    </a>
                </div>
                <div class="nav-item <?php echo $current_page == 'achievements.php' ? 'active' : ''; ?>">
                    <a href="achievements.php">
                        <i class="fas fa-trophy nav-icon"></i>
                        <span class="nav-text">Achievements</span>
                    </a>
                </div>
                <div class="nav-item <?php echo $current_page == 'profile.php' ? 'active' : ''; ?>">
                    <a href="profile.php">
                        <i class="fas fa-user nav-icon"></i>
                        <span class="nav-text">My Profile</span>
                    </a>
                </div>
            </nav>
            
            <div class="sidebar-footer">
                <a href="../logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt nav-icon"></i>
                    <span class="nav-text">Logout</span>
                </a>
            </div>
        </aside>
        
        <!-- MAIN CONTENT -->
        <main class="child-main">
            <div class="fade-in">