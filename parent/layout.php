<?php
// Check if parent is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
    redirect('../login.php');
}

// Get current page name for active menu
$current_page = basename($_SERVER['PHP_SELF']);

// Get parent's data
$parent_id = $_SESSION['user_id'];
$parent_data = callProcedureGetRows($conn, 'sp_parent_dashboard', 'i', [$parent_id]);
$parent = $parent_data[0] ?? null;

// Get children count
$children = callProcedureGetRows($conn, 'sp_get_family_children', 'i', [$_SESSION['family_id'] ?? 0]);
$children_count = count($children);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Dashboard - <?php echo $_SESSION['first_name']; ?></title>
    <link rel="stylesheet" href="../assets/css/parent.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="parent-wrapper">
        <!-- LEFT SIDEBAR -->
        <aside class="parent-sidebar">
            <div class="sidebar-header">
                <h3> FamilyMS</h3>
                <p>Parent Portal</p>
            </div>
            
            <div class="parent-profile">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($_SESSION['first_name'], 0, 1)); ?>
                </div>
                <div class="profile-name"><?php echo $_SESSION['first_name'] . ' ' . $_SESSION['last_name']; ?></div>
                <div class="profile-email"><?php echo $_SESSION['email']; ?></div>
                <div class="profile-badge">
                    <i class="fas fa-star"></i> Parent Account
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-item <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                    <a href="dashboard.php">
                        <i class="fas fa-tachometer-alt nav-icon"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </div>
                <div class="nav-item <?php echo $current_page == 'my_children.php' ? 'active' : ''; ?>">
                    <a href="my_children.php">
                        <i class="fas fa-child nav-icon"></i>
                        <span class="nav-text">My Children</span>
                    </a>
                </div>
                <?php if (!$_SESSION['family_id']): ?>
                <div class="nav-item <?php echo $current_page == 'create_family.php' ? 'active' : ''; ?>">
                    <a href="create_family.php">
                        <i class="fas fa-home nav-icon"></i>
                        <span class="nav-text">Create Family</span>
                    </a>
                </div>
                <?php endif; ?>
                <div class="nav-item <?php echo $current_page == 'add_child.php' ? 'active' : ''; ?>">
                    <a href="add_child.php">
                        <i class="fas fa-user-plus nav-icon"></i>
                        <span class="nav-text">Add Child</span>
                    </a>
                </div>
                <div class="nav-item <?php echo $current_page == 'all_reports.php' ? 'active' : ''; ?>">
                    <a href="all_reports.php">
                        <i class="fas fa-file-alt nav-icon"></i>
                        <span class="nav-text">All Reports</span>
                    </a>
                </div>
                <div class="nav-item <?php echo $current_page == 'family_settings.php' ? 'active' : ''; ?>">
                    <a href="family_settings.php">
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
        <main class="parent-main">
            <div class="fade-in">