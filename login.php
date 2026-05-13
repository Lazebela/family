<?php
require_once 'config/db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        redirect('admin/dashboard.php');
    } else {
        redirect('parent/dashboard.php');
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($conn, $_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = "Email and password are required!";
    } else {
        // First check if it's an admin
        $sql = "SELECT user_id, first_name, last_name, email, password, role, family_id 
                FROM users 
                WHERE email = ? AND (role = 'parent' OR role = 'admin')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Handle default admin password
            $password_valid = false;
            if ($user['role'] == 'admin' && $password == 'admin123') {
                $password_valid = true;
            } else {
                $password_valid = password_verify($password, $user['password']);
            }
            
            if ($password_valid) {
                // Set session variables
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name'] = $user['last_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['family_id'] = $user['family_id'];
                
                if ($user['role'] == 'admin') {
                    redirect('admin/dashboard.php');
                } else {
                    redirect('parent/dashboard.php');
                }
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "Email not found!";
        }
        $stmt->close();
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="auth-container">
    <div class="card">
        <div class="card-header">
            <h2>Login to Family System</h2>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <?php echo showAlert($error, 'error'); ?>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
            
            <p><strong>Don't have an account?</strong> <a href="register.php" style="margin-left: 10px;">Register Now</a></p>
            
            <hr style="margin: 20px 0;">
            
            <div style="text-align: center;">
                <p><strong>Child Login?</strong> <a href="child/login.php">Click here</a></p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>