<?php
require_once 'config/db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize form data
    $first_name = sanitize($conn, $_POST['first_name']);
    $last_name = sanitize($conn, $_POST['last_name']);
    $email = sanitize($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters!";
    } elseif ($password != $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Call stored procedure to register parent
        $result = callProcedure($conn, 'sp_register_parent', 'ssss', [
            $first_name, 
            $last_name, 
            $email, 
            $hashed_password
        ]);
        
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $user_id = $row['user_id'];
            $result->close();
            
            // Clear stored procedure results
            while ($conn->next_result()) {
                if ($result = $conn->store_result()) {
                    $result->free();
                }
            }
            
            $success = "Registration successful! You can now login.";
            
            // Optional: Auto login after registration
            // $_SESSION['user_id'] = $user_id;
            // $_SESSION['first_name'] = $first_name;
            // $_SESSION['role'] = 'parent';
            // redirect('dashboard.php');
        } else {
            $error = "Registration failed! Email might already exist.";
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="auth-container">
    <div class="card">
        <div class="card-header">
            <h2>Parent Registration</h2>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <?php echo showAlert($error, 'error'); ?>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <?php echo showAlert($success, 'success'); ?>
                <a href="login.php" class="btn btn-primary">Go to Login</a>
            <?php else: ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Password (min 6 characters)</label>
                        <input type="password" name="password" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Register</button>
                    <a href="login.php" style="margin-left: 10px;">Already have an account? Login</a>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>