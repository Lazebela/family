<?php
require_once '../config/db.php';
// Check if parent is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
redirect('../login.php');
}
$error = '';
$success = '';
// Check if family already exists
if (isset($_SESSION['family_id']) && $_SESSION['family_id']) {
$error = "You already have a family! You cannot create another one.";
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$error) {
$family_name = sanitize($conn, $_POST['family_name']);
$parent_id = $_SESSION['user_id'];
if (empty($family_name)) {
$error = "Family name is required!";
} else {
// Call stored procedure to create family
$result = callProcedure($conn, 'sp_create_family', 'si', [$family_name, $parent_id]);
if ($result && $result->num_rows > 0) {
$row = $result->fetch_assoc();
$family_id = $row['family_id'];
$result->close();
// Clear stored procedure results
while ($conn->next_result()) {
if ($result = $conn->store_result()) {
$result->free();
}
}
// Update session
$_SESSION['family_id'] = $family_id;
$success = "Family '$family_name' created successfully!";
// Redirect after 2 seconds
header("refresh:2;url=parent/dashboard.php");
} else {
$error = "Failed to create family. Please try again.";
}
}
}
?>
<?php include '../includes/header.php'; ?>

<style>
:root {
    --primary: #6366f1;
    --primary-hover: #4f46e5;
    --success: #10b981;
    --success-dark: #047857;
    --error: #ef4444;
    --error-dark: #b91c1c;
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

.create-family-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 65vh;
    padding: 2rem 1rem;
    background: var(--bg-page);
    animation: fadeIn 0.4s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}

.modern-card {
    background: var(--card-bg);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    overflow: hidden;
    width: 100%;
    max-width: 580px;
    border: 1px solid var(--border);
}

/* Header Section */
.card-header-modern {
    background: linear-gradient(135deg, var(--primary) 0%, #8b5cf6 100%);
    padding: 1.75rem 2rem;
    color: white;
    text-align: center;
    position: relative;
}

.card-header-modern::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 4px;
    background: rgba(255,255,255,0.2);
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

.card-header-modern p {
    margin: 0.5rem 0 0;
    font-size: 0.95rem;
    opacity: 0.9;
    font-weight: 400;
}

.card-body {
    padding: 2rem;
}

/* Form Styles */
.form-icon-section {
    text-align: center;
    margin-bottom: 1.5rem;
}

.form-icon-circle {
    width: 64px; height: 64px;
    background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    color: var(--primary);
    font-size: 1.75rem;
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
    box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
    background: #ffffff;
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
    background: #fef2f2;
    color: var(--error-dark);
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
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
}

.success-subtitle {
    font-size: 1rem;
    opacity: 0.95;
    margin-bottom: 1.25rem;
    line-height: 1.6;
}

.redirect-timer {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(255,255,255,0.15);
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 500;
    margin-bottom: 1.5rem;
    backdrop-filter: blur(8px);
}

.success-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1.5rem;
    justify-content: center;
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
    .btn-group, .success-actions { flex-direction: column; }
    .modern-card { margin: 1rem; }
    .card-header-modern, .card-body { padding: 1.5rem; }
    .form-icon-circle { width: 52px; height: 52px; font-size: 1.4rem; }
}
</style>

<div class="create-family-wrapper">
    <div class="modern-card">
        <?php if ($error): ?>
            <div class="card-header-modern" style="background: linear-gradient(135deg, var(--error) 0%, #dc2626 100%);">
                <h2><i class="fas fa-house-circle-xmark"></i> Unable to Create Family</h2>
            </div>
            <div class="card-body">
                <div class="alert alert-error">
                    <i class="fas fa-circle-exclamation" style="font-size: 1.1rem; flex-shrink: 0; margin-top: 2px;"></i>
                    <span><?php echo $error; ?></span>
                </div>
                <a href="../dashboard.php" class="btn btn-primary" style="flex: 1;">
                    <i class="fas fa-arrow-left"></i> Return to Dashboard
                </a>
            </div>

        <?php elseif ($success): ?>
            <div class="success-wrapper" style="border-radius: 0;">
                <div class="success-title">
                    <i class="fas fa-circle-check"></i> Family Created!
                </div>
                <p class="success-subtitle">
                    <strong>"<?php echo htmlspecialchars($family_name); ?>"</strong> has been successfully set up as your family group.
                </p>
                <div class="redirect-timer">
                    <i class="fas fa-clock"></i> Redirecting to dashboard in 2 seconds...
                </div>
                <div class="success-actions">
                    <a href="../dashboard.php" class="btn btn-success-modern" style="flex: 1;">
                        <i class="fas fa-arrow-right"></i> Go to Dashboard Now
                    </a>
                </div>
            </div>

        <?php else: ?>
            <div class="card-header-modern">
                <h2><i class="fas fa-house-chimney-user"></i> Create Your Family</h2>
                <p>Start managing your children's progress in one secure place</p>
            </div>
            <div class="card-body">
                <div class="form-icon-section">
                    <div class="form-icon-circle">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-tag"></i> Family Name</label>
                        <input type="text" name="family_name" class="form-input" placeholder="e.g., The Johnsons, Smith Family" required>
                        <div class="form-hint"><i class="fas fa-lightbulb"></i> Choose a name that represents your household</div>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create Family
                        </button>
                        <a href="../dashboard.php" class="btn btn-secondary">
                            <i class="fas fa-xmark"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>