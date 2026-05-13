<?php
// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    redirect('../login.php');
}

// Get current page name for active menu
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Family Management System</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- LEFT SIDEBAR -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <h3>🏠 FamilyMS</h3>
                <p>Admin Dashboard</p>
            </div>
            
            <div class="sidebar-profile">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($_SESSION['first_name'], 0, 1)); ?>
                </div>
                <div class="profile-name"><?php echo $_SESSION['first_name'] . ' ' . $_SESSION['last_name']; ?></div>
                <div class="profile-role">Super Administrator</div>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-item <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                    <a href="dashboard.php">
                        <i class="fas fa-tachometer-alt nav-icon"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </div>
                <div class="nav-item <?php echo $current_page == 'manage_parents.php' ? 'active' : ''; ?>">
                    <a href="manage_parents.php">
                        <i class="fas fa-users nav-icon"></i>
                        <span class="nav-text">Manage Parents</span>
                    </a>
                </div>
                <div class="nav-item <?php echo $current_page == 'manage_families.php' ? 'active' : ''; ?>">
                    <a href="manage_families.php">
                        <i class="fas fa-home nav-icon"></i>
                        <span class="nav-text">Manage Families</span>
                    </a>
                </div>
                <div class="nav-item <?php echo $current_page == 'manage_children.php' ? 'active' : ''; ?>">
                    <a href="manage_children.php">
                        <i class="fas fa-child nav-icon"></i>
                        <span class="nav-text">Manage Children</span>
                    </a>
                </div>
                <div class="nav-item <?php echo $current_page == 'manage_reports.php' ? 'active' : ''; ?>">
                    <a href="manage_reports.php">
                        <i class="fas fa-file-alt nav-icon"></i>
                        <span class="nav-text">Manage Reports</span>
                    </a>
                </div>
                <div class="nav-item <?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
                    <a href="settings.php">
                        <i class="fas fa-cog nav-icon"></i>
                        <span class="nav-text">Settings</span>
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
        <main class="admin-main">
            <div class="main-header">
                <div class="page-title">
                    <h1><?php echo $page_title ?? 'Dashboard'; ?></h1>
                    <p><?php echo $page_subtitle ?? 'Welcome back, ' . $_SESSION['first_name']; ?></p>
                </div>
                <div class="header-actions">
                    <button class="header-btn" onclick="window.location.reload()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>
            
            <div class="fade-in">