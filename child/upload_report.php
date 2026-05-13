<?php
require_once '../config/db.php';
// Check if child is logged in
if (!isset($_SESSION['child_id'])) {
redirect('login.php');
}
$error = '';
$success = '';
// Create uploads directory if not exists
$upload_dir = '../uploads/';
if (!file_exists($upload_dir)) {
mkdir($upload_dir, 0777, true);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$report_title = sanitize($conn, $_POST['report_title']);
$child_id = $_SESSION['child_id'];
if (empty($report_title)) {
$error = "Please enter a report title!";
} elseif (!isset($_FILES['report_file']) || $_FILES['report_file']['error'] != 0) {
$error = "Please select a file to upload!";
} else {
$file = $_FILES['report_file'];
$file_name = time() . '_' . basename($file['name']);
$file_path = 'uploads/' . $file_name;
$full_path = $upload_dir . $file_name;
// Validate file type
$allowed_types = ['application/pdf', 'image/jpeg', 'image/png', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
if (!in_array($file['type'], $allowed_types)) {
$error = "Only PDF, JPEG, PNG, and DOC files are allowed!";
} elseif ($file['size'] > 5000000) { // 5MB limit
$error = "File size must be less than 5MB!";
} elseif (move_uploaded_file($file['tmp_name'], $full_path)) {
// Call stored procedure to upload report
$result = callProcedure($conn, 'sp_upload_report', 'isss', [
$child_id,
$file_path,
$file_name,
$report_title
]);
if ($result && $result->num_rows > 0) {
$row = $result->fetch_assoc();
$result->close();
// Clear stored procedure results
while ($conn->next_result()) {
if ($result = $conn->store_result()) {
$result->free();
}
}
$success = "Report uploaded successfully!";
} else {
$error = "Failed to save report to database!";
}
} else {
$error = "Failed to upload file!";
}
}
}
?>
<?php include '../includes/header.php'; ?>
<style>
:root {
    --primary: #2563eb;
    --primary-hover: #1d4ed8;
    --success: #10b981;
    --success-bg: #ecfdf5;
    --success-border: #a7f3d0;
    --error: #ef4444;
    --error-bg: #fef2f2;
    --error-border: #fecaca;
    --text-main: #0f172a;
    --text-muted: #64748b;
    --border: #e2e8f0;
    --bg-page: #f8fafc;
    --bg-card: #ffffff;
    --shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.03);
    --radius: 14px;
    --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.upload-page-wrapper {
    max-width: 680px;
    margin: 2rem auto;
    padding: 0 1.5rem;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    color: var(--text-main);
    animation: fadeInUp 0.4s ease-out;
}
@keyframes fadeInUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }

.upload-card {
    background: var(--bg-card);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
    overflow: hidden;
}

.upload-header {
    padding: 1.5rem 2rem;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
}
.upload-header h2 {
    margin: 0;
    font-size: 1.4rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.6rem;
}
.upload-header h2 i { color: var(--primary); }

.upload-body { padding: 2rem; }

/* Alert Styling */
.alert {
    padding: 1rem 1.25rem;
    border-radius: 10px;
    margin-bottom: 1.5rem;
    font-weight: 500;
    font-size: 0.95rem;
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    animation: shake 0.4s ease-in-out;
}
@keyframes shake { 0%,100%{transform:translateX(0)} 25%{transform:translateX(-4px)} 75%{transform:translateX(4px)} }
.alert svg { flex-shrink: 0; width: 20px; height: 20px; margin-top: 2px; }

/* Target common alert outputs from showAlert() */
.alert-success, .alert[class*="success"] { background: var(--success-bg); color: #065f46; border: 1px solid var(--success-border); }
.alert-error, .alert[class*="error"], .alert[class*="danger"] { background: var(--error-bg); color: #991b1b; border: 1px solid var(--error-border); }

/* Form Elements */
.upload-form .form-group { margin-bottom: 1.75rem; }
.form-label {
    display: block;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
    color: var(--text-main);
}
.form-input {
    width: 100%;
    padding: 0.85rem 1rem;
    font-size: 0.95rem;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    background: #fafafa;
    transition: var(--transition);
    font-family: inherit;
    color: var(--text-main);
    box-sizing: border-box;
}
.form-input::placeholder { color: #94a3b8; }
.form-input:focus {
    outline: none;
    border-color: var(--primary);
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
}

/* Modern File Upload Zone */
.file-drop-zone {
    position: relative;
    border: 2px dashed var(--border);
    border-radius: 12px;
    padding: 2rem 1.5rem;
    text-align: center;
    background: #fafafa;
    transition: var(--transition);
    cursor: pointer;
}
.file-drop-zone:hover {
    border-color: var(--primary);
    background: #f0f7ff;
}
.file-input {
    position: absolute;
    inset: 0;
    opacity: 0;
    cursor: pointer;
}
.file-drop-content { pointer-events: none; }
.file-icon { color: var(--text-muted); margin-bottom: 0.5rem; }
.file-text { display: block; font-weight: 500; font-size: 0.95rem; color: var(--text-main); }
.file-hint {
    display: block;
    margin-top: 0.4rem;
    font-size: 0.8rem;
    color: var(--text-muted);
    font-weight: 400;
}

/* Buttons */
.action-buttons, .form-actions {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
    flex-wrap: wrap;
}
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.85rem 1.5rem;
    font-size: 0.95rem;
    font-weight: 600;
    text-decoration: none;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    transition: var(--transition);
    font-family: inherit;
}
.btn-primary-submit { background: var(--primary); color: #fff; flex: 1; }
.btn-primary-submit:hover { background: var(--primary-hover); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25); }
.btn-secondary-cancel { background: #f1f5f9; color: var(--text-muted); }
.btn-secondary-cancel:hover { background: #e2e8f0; color: var(--text-main); }
.btn-view-reports { background: var(--primary); color: #fff; }
.btn-view-reports:hover { background: var(--primary-hover); transform: translateY(-1px); }
.btn-upload-another { background: var(--success); color: #fff; }
.btn-upload-another:hover { background: #059669; transform: translateY(-1px); }

@media (max-width: 640px) {
    .upload-page-wrapper { margin: 1rem auto; padding: 0 1rem; }
    .upload-body { padding: 1.5rem; }
    .upload-header h2 { font-size: 1.25rem; }
    .action-buttons, .form-actions { flex-direction: column; }
    .btn { width: 100%; }
}
</style>

<div class="upload-page-wrapper">
    <div class="upload-card">
        <div class="upload-header">
            <h2><i class="fas fa-cloud-upload-alt"></i> Upload School Report</h2>
        </div>
        <div class="upload-body">
            <?php if ($success): ?>
                <?php echo showAlert($success, 'success'); ?>
                <div class="action-buttons">
                    <a href="dashboard.php" class="btn btn-view-reports">View My Reports</a>
                    <a href="upload_report.php" class="btn btn-upload-another">Upload Another Report</a>
                </div>
            <?php else: ?>
                <?php if ($error): ?>
                    <?php echo showAlert($error, 'error'); ?>
                <?php endif; ?>
                <form method="POST" action="" enctype="multipart/form-data" class="upload-form">
                    <div class="form-group">
                        <label for="report_title" class="form-label">Report Title</label>
                        <input type="text" id="report_title" name="report_title" class="form-input" placeholder="e.g., Term 1 Report, Math Exam, Science Project" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Select File</label>
                        <div class="file-drop-zone">
                            <input type="file" name="report_file" class="file-input" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>
                            <div class="file-drop-content">
                                <svg class="file-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                                <span class="file-text">Click to browse or drag & drop</span>
                                <span class="file-hint">Allowed: PDF, JPEG, PNG, DOC (Max 5MB)</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary-submit">Upload Report</button>
                        <a href="dashboard.php" class="btn btn-secondary-cancel">Cancel</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>