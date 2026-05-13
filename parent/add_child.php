<?php
require_once '../config/db.php';
// Check if parent is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
redirect('../login.php');
}
// Check if family exists
if (!isset($_SESSION['family_id']) || !$_SESSION['family_id']) {
redirect('create_family.php');
}
$error = '';
$success = '';
$child_id_generated = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = sanitize($conn, $_POST['first_name']);
    $last_name = sanitize($conn, $_POST['last_name']);
    $child_password = $_POST['child_password'];
    $confirm_password = $_POST['confirm_password'];
    $parent_id = $_SESSION['user_id'];
    $family_id = $_SESSION['family_id'];
    // Optional fields (not in form, so pass NULL)
    $grade_level = NULL;
    $school_name = NULL;
    $date_of_birth = NULL;

    // Validation
    if (empty($first_name) || empty($last_name) || empty($child_password)) {
        $error = "All fields are required!";
    } elseif (strlen($child_password) < 4) {
        $error = "Child password must be at least 4 characters!";
    } elseif ($child_password != $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Hash child password
        $hashed_password = password_hash($child_password, PASSWORD_DEFAULT);
        // Call stored procedure to add child (pass all 8 params)
        $result = callProcedure($conn, 'sp_add_child', 'sssiiiss', [
            $first_name,
            $last_name,
            $hashed_password,
            $parent_id,
            $family_id,
            $grade_level,
            $school_name,
            $date_of_birth
        ]);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $child_id = $row['child_id'];
            $result->close();
            // Clear stored procedure results
            while ($conn->next_result()) {
                if ($result = $conn->store_result()) {
                    $result->free();
                }
            }
            $child_id_generated = $child_id;
            // Redirect to parent dashboard after success
            header('Location: dashboard.php?child_added=1');
            exit;
        } else {
            $error = "Failed to add child. This may be due to a temporary system issue. Please check your input and try again. If the problem persists, contact support.";
        }
    }
}
?>
<!-- Remove the old menu/header and add only a button to go back to dashboard -->

<style>
:root {
    --primary: #4f46e5;
    --primary-hover: #4338ca;
    --success: #10b981;
    --success-dark: #047857;
    --error: #ef4444;
    --error-bg: #fef2f2;
    --error-text: #b91c1c;
    --bg-page: #f8fafc;
    --card-bg: #ffffff;
    --text-main: #0f172a;
    --text-muted: #64748b;
    --border: #e2e8f0;
    --input-bg: #f8fafc;
    --radius-lg: 16px;
    --radius-md: 10px;
    --shadow-sm: 0 1px 2px 0 rgba(0,0,0,0.05);
    --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.08), 0 2px 4px -2px rgba(0,0,0,0.08);
    --shadow-lg: 0 10px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1);
}

.add-child-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 60vh;
    padding: 2rem 1rem;
    background: var(--bg-page);
}

.modern-card {
    background: var(--card-bg);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    overflow: hidden;
    width: 100%;
    max-width: 650px;
    border: 1px solid var(--border);
    animation: fadeIn 0.4s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.card-header-modern {
    background: linear-gradient(135deg, var(--primary) 0%, #7c3aed 100%);
    padding: 1.75rem 2rem;
    color: white;
    text-align: center;
}

.card-header-modern h2 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    letter-spacing: -0.01em;
}

.card-body {
    padding: 2rem;
}

/* Form Layout */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.form-group.full {
    grid-column: span 2;
}

.form-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--text-main);
    margin-bottom: 0.5rem;
}

.form-label i {
    color: var(--primary);
    margin-right: 0.5rem;
}

.form-input {
    width: 100%;
    padding: 0.85rem 1rem;
    border: 2px solid var(--border);
    border-radius: var(--radius-md);
    background: var(--input-bg);
    font-size: 0.95rem;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    color: var(--text-main);
}

.form-input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15);
    background: #ffffff;
}

.form-input::placeholder {
    color: #94a3b8;
}

.form-hint {
    font-size: 0.8rem;
    color: var(--text-muted);
    margin-top: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.4rem;
}

/* Buttons */
.btn-group {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
}

.btn {
    flex: 1;
    padding: 0.85rem 1.5rem;
    border: none;
    border-radius: var(--radius-md);
    font-size: 0.95rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    text-decoration: none;
}

.btn-primary {
    background: var(--primary);
    color: white;
}

.btn-primary:hover {
    background: var(--primary-hover);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.btn-secondary {
    background: var(--border);
    color: var(--text-muted);
}

.btn-secondary:hover {
    background: #cbd5e1;
    color: var(--text-main);
}

/* Alerts */
.alert {
    padding: 1rem 1.25rem;
    border-radius: var(--radius-md);
    margin-bottom: 1.5rem;
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    font-size: 0.95rem;
    line-height: 1.5;
}

.alert-error {
    background: var(--error-bg);
    color: var(--error-text);
    border-left: 4px solid var(--error);
}

/* Success State */
.success-wrapper {
    background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
    border-radius: var(--radius-lg);
    padding: 2.5rem 2rem;
    color: white;
    text-align: center;
    box-shadow: 0 10px 25px rgba(16, 185, 129, 0.25);
    animation: slideUp 0.5s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(20px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.success-title {
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
}

.success-subtitle {
    font-size: 1rem;
    opacity: 0.95;
    margin-bottom: 1.5rem;
}

.credentials-box {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: var(--radius-md);
    padding: 1.25rem;
    margin: 1.5rem 0;
    text-align: left;
}

.cred-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.cred-row:last-child {
    border-bottom: none;
}

.cred-label {
    font-weight: 500;
    opacity: 0.95;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.cred-value {
    background: rgba(255, 255, 255, 0.25);
    padding: 0.45rem 0.85rem;
    border-radius: 6px;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-weight: 600;
    letter-spacing: 0.5px;
    font-size: 0.9rem;
}

.success-note {
    font-size: 0.85rem;
    opacity: 0.9;
    margin-top: 1.5rem;
    padding-top: 1.25rem;
    border-top: 1px solid rgba(255, 255, 255, 0.25);
    text-align: left;
    display: flex;
    gap: 0.5rem;
    align-items: flex-start;
}

.success-actions {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
}

.btn-success-modern {
    background: #ffffff;
    color: var(--success-dark);
    font-weight: 600;
}

.btn-success-modern:hover {
    background: #f0fdf4;
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

/* Responsive */
@media (max-width: 768px) {
    .form-grid { grid-template-columns: 1fr; }
    .form-group.full { grid-column: span 1; }
    .btn-group, .success-actions { flex-direction: column; }
    .modern-card { margin: 1rem; }
    .card-header-modern { padding: 1.5rem; }
    .card-body { padding: 1.5rem; }
}
</style>

<div style="padding: 1.5rem 0 0 1.5rem;">
    <button onclick="window.location.href='dashboard.php'" class="back-link" style="border:none;background:none;cursor:pointer;font-size:1rem;color:#4f46e5;display:inline-flex;align-items:center;gap:0.5rem;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px;"><polyline points="15 18 9 12 15 6"></polyline></svg>
        Back to Dashboard
    </button>
</div>
<div class="add-child-wrapper">
    <div class="modern-card">
        <div class="card-header-modern">
            <h2><i class="fas fa-child-reaching"></i> Add Child to Family</h2>
        </div>
        <div class="card-body">
            <?php if ($success): ?>
                <div class="success-wrapper">
                    <div class="success-title">
                        <i class="fas fa-circle-check"></i> Child Added Successfully
                    </div>
                    <p class="success-subtitle">
                        <strong>"<?php echo htmlspecialchars($first_name . ' ' . $last_name); ?>"</strong> has been securely registered to your family account.
                    </p>
                    
                    <div class="credentials-box">
                        <div class="cred-row">
                            <span class="cred-label"><i class="fas fa-id-badge"></i> Child ID</span>
                            <span class="value"><?php echo $child_id_generated; ?></span>
                        </div>
                        <div class="cred-row">
                            <span class="cred-label"><i class="fas fa-key"></i> Password</span>
                            <span class="value">••••••••••</span>
                        </div>
                    </div>

                    <div class="success-note">
                        <i class="fas fa-triangle-exclamation" style="margin-top: 3px;"></i>
                        <span><strong>Important:</strong> Please save these credentials securely. The child will require both the ID and password to access their dedicated portal.</span>
                    </div>

                    <div class="success-actions">
                        <a href="../dashboard.php" class="btn btn-success-modern">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </a>
                        <a href="add_child.php" class="btn btn-success-modern" style="background: rgba(255,255,255,0.2); color: white;">
                            <i class="fas fa-plus"></i> Add Another Child
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-circle-xmark" style="font-size: 1.1rem; flex-shrink: 0; margin-top: 2px;"></i>
                        <span><?php echo $error; ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-user"></i> First Name</label>
                            <input type="text" name="first_name" class="form-input" placeholder="e.g., Sarah" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-user"></i> Last Name</label>
                            <input type="text" name="last_name" class="form-input" placeholder="e.g., Smith" required>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group full">
                            <label class="form-label"><i class="fas fa-lock"></i> Create Password</label>
                            <input type="password" name="child_password" class="form-input" placeholder="Minimum 4 characters" required>
                            <div class="form-hint"><i class="fas fa-info-circle"></i> This password will be used by the child to log in</div>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group full">
                            <label class="form-label"><i class="fas fa-lock"></i> Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-input" placeholder="Re-enter the password" required>
                        </div>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-user-plus"></i> Add Child
                        </button>
                        <a href="../dashboard.php" class="btn btn-secondary">
                            <i class="fas fa-xmark"></i> Cancel
                        </a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>


<!-- Footer can be kept if it does not contain the old menu. If it does, remove or update it similarly. -->
<?php include '../includes/footer.php'; ?>