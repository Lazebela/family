<?php
require_once '../config/db.php';
$page_title = 'My Profile';
include 'layout.php';
?>

<div class="card">
    <div class="card-header">
        <h2>
            <i class="fas fa-user-circle"></i>
            My Profile
        </h2>
    </div>
    <div class="card-body">
        <div style="text-align: center; margin-bottom: 30px;">
            <div style="width: 120px; height: 120px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                <i class="fas fa-child" style="font-size: 60px; color: white;"></i>
            </div>
            <h2 style="color: #1e293b;"><?php echo $_SESSION['child_name']; ?></h2>
            <p style="color: #64748b;">Student ID: #<?php echo $_SESSION['child_id']; ?></p>
        </div>
        
        <div style="display: grid; gap: 15px;">
            <div style="background: #f8fafc; padding: 15px; border-radius: 12px; display: flex; justify-content: space-between;">
                <span style="font-weight: 600;">Full Name:</span>
                <span><?php echo $_SESSION['child_name']; ?></span>
            </div>
            <div style="background: #f8fafc; padding: 15px; border-radius: 12px; display: flex; justify-content: space-between;">
                <span style="font-weight: 600;">Child ID:</span>
                <span><?php echo $_SESSION['child_id']; ?></span>
            </div>
            <div style="background: #f8fafc; padding: 15px; border-radius: 12px; display: flex; justify-content: space-between;">
                <span style="font-weight: 600;">Member Since:</span>
                <span><?php echo date('F d, Y'); ?></span>
            </div>
        </div>
        
        <div class="alert alert-info" style="margin-top: 20px;">
            <i class="fas fa-shield-alt"></i>
            Keep your Child ID and password safe. Never share them with anyone!
        </div>
    </div>
</div>

<?php include 'layout_footer.php'; ?>