<?php
// Include database configuration
require_once __DIR__ . '/../config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Family Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php if (isset($_SESSION['user_id']) || isset($_SESSION['child_id'])): ?>
    <nav class="navbar">
        <div class="navbar-container">
            <a href="<?php 
                if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') echo 'admin/dashboard.php';
                elseif (isset($_SESSION['child_id'])) echo 'child/dashboard.php';
                else echo 'dashboard.php'; 
            ?>" class="navbar-brand"> Family Management System</a>
            <div class="navbar-menu">
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                    <a href="admin/dashboard.php">Dashboard</a>
                    <a href="admin/manage_parents.php">Parents</a>
                    <a href="admin/manage_families.php">Families</a>
                    <a href="admin/manage_children.php">Children</a>
                    <a href="admin/manage_reports.php">Reports</a>
                    <a href="admin/settings.php">Settings</a>
                    <a href="logout.php">Logout (Admin: <?php echo $_SESSION['first_name']; ?>)</a>
                <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'parent'): ?>
                    <a href="parent/create_family.php">Create Family</a>
                    <a href="parent/add_child.php">Add Child</a>
                    <a href="parent/view_reports.php?child_id=0">View Reports</a>
                    <a href="logout.php">Logout (<?php echo $_SESSION['first_name']; ?>)</a>
                <?php elseif (isset($_SESSION['child_id'])): ?>
                    <a href="child/dashboard.php">My Dashboard</a>
                    <a href="child/upload_report.php">Upload Report</a>
                    <a href="logout.php">Logout (<?php echo $_SESSION['child_name']; ?>)</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <?php endif; ?>
    
    <div class="container">