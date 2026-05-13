<?php
// Admin Header with Professional Layout
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    redirect('../login.php');
}

// Get stats for badges
$stats = callProcedureGetRows($conn, 'sp_admin_get_stats', '', []);
$stats = $stats[0] ?? ['total_parents' => 0, 'total_families' => 0, 'total_children' => 0, 'total_reports' => 0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Family Management System</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-home"></i> FMS Admin
                </div>
                <div class="admin-name">
                    <?php echo $_SESSION['first_name'] . ' ' . $_SESSION['last_name']; ?>
                </div>
                <div class="admin-role">
                    <i class="fas fa-shield-alt"></i> Super Admin
                </div>
            </div>
            
            <div class="sidebar-menu">
                <div class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                    <a href="dashboard.php">
                        <i class="fas fa-tachometer-alt icon"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
                <div class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'manage_parents.php' ? 'active' : ''; ?>">
                    <a href="manage_parents.php">
                        <i class="fas fa-users icon"></i>
                        <span>Parents</span>
                        <span class="badge"><?php echo $stats['total_parents']; ?></span>
                    </a>
                </div>
                <div class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'manage_families.php' ? 'active' : ''; ?>">
                    <a href="manage_families.php">
                        <i class="fas fa-home icon"></i>
                        <span>Families</span>
                        <span class="badge"><?php echo $stats['total_families']; ?></span>
                    </a>
                </div>
                <div class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'manage_children.php' ? 'active' : ''; ?>">
                    <a href="manage_children.php">
                        <i class="fas fa-child icon"></i>
                        <span>Children</span>
                        <span class="badge"><?php echo $stats['total_children']; ?></span>
                    </a>
                </div>
                <div class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'manage_reports.php' ? 'active' : ''; ?>">
                    <a href="manage_reports.php">
                        <i class="fas fa-file-alt icon"></i>
                        <span>Reports</span>
                        <span class="badge"><?php echo $stats['total_reports']; ?></span>
                    </a>
                </div>
                <div class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
                    <a href="settings.php">
                        <i class="fas fa-cog icon"></i>
                        <span>Settings</span>
                    </a>
                </div>
            </div>
            
            <div class="sidebar-footer">
                <a href="../logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </aside>
        
        <main class="admin-main">