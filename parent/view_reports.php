<?php
require_once '../config/db.php';
// Check if parent is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
redirect('../login.php');
}
$child_id = isset($_GET['child_id']) ? intval($_GET['child_id']) : 0;
if (!$child_id) {
redirect('../dashboard.php');
}
// Get child's reports
$reports = callProcedureGetRows($conn, 'sp_get_child_reports', 'i', [$child_id]);
// Get child info
$child_info = callProcedureGetRows($conn, 'sp_get_family_children', 'i', [$_SESSION['family_id']]);
$child_name = '';
foreach ($child_info as $child) {
if ($child['child_id'] == $child_id) {
$child_name = $child['first_name'] . ' ' . $child['last_name'];
break;
}
}
?>
<!-- Remove the old menu/header and add only a button to go back to dashboard -->
<style>
:root {
    --primary: #2563eb;
    --primary-hover: #1d4ed8;
    --primary-light: #eff6ff;
    --text-main: #0f172a;
    --text-secondary: #475569;
    --border: #e2e8f0;
    --bg-page: #f8fafc;
    --bg-card: #ffffff;
    --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    --shadow-hover: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
    --radius: 14px;
    --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.reports-wrapper {
    max-width: 1100px;
    margin: 2rem auto;
    padding: 0 1.5rem;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--text-secondary);
    text-decoration: none;
    font-weight: 500;
    font-size: 0.95rem;
    padding: 0.5rem 0;
    margin-bottom: 1.5rem;
    transition: var(--transition);
}
.back-link:hover { color: var(--primary); transform: translateX(-2px); }
.back-link svg { width: 18px; height: 18px; }

.report-card {
    background: var(--bg-card);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
    overflow: hidden;
    animation: fadeIn 0.4s ease-out;
}
@keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }

.report-header {
    padding: 1.75rem 2rem;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
}
.report-header h2 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-main);
}
.report-header h2 span { color: var(--primary); }
.report-subtitle {
    margin: 0.5rem 0 0;
    font-size: 0.9rem;
    color: var(--text-secondary);
}

.table-container { padding: 1.5rem 2rem 2rem; }

.data-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 0.95rem;
}
.data-table th {
    text-align: left;
    padding: 1rem 1.25rem;
    background: var(--bg-page);
    color: var(--text-secondary);
    font-weight: 600;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    border-bottom: 2px solid var(--border);
}
.data-table td {
    padding: 1.1rem 1.25rem;
    border-bottom: 1px solid var(--border);
    color: var(--text-main);
    vertical-align: middle;
}
.data-table tbody tr { transition: var(--transition); }
.data-table tbody tr:hover { background: var(--primary-light); }
.data-table tbody tr:last-child td { border-bottom: none; }

.btn-view {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.55rem 1rem;
    background: var(--primary);
    color: #fff;
    font-size: 0.85rem;
    font-weight: 500;
    text-decoration: none;
    border-radius: 8px;
    transition: var(--transition);
    border: none;
    cursor: pointer;
}
.btn-view:hover {
    background: var(--primary-hover);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
}
.btn-view svg { width: 14px; height: 14px; }

.empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: var(--text-secondary);
}
.empty-state svg { width: 48px; height: 48px; margin-bottom: 1rem; opacity: 0.5; }
.empty-state p { margin: 0; font-size: 1.05rem; }

@media (max-width: 768px) {
    .reports-wrapper { margin: 1rem auto; padding: 0 1rem; }
    .report-header, .table-container { padding: 1.25rem; }
    .data-table th, .data-table td { padding: 0.85rem 0.75rem; font-size: 0.85rem; }
    .btn-view { padding: 0.5rem 0.8rem; font-size: 0.8rem; }
}
</style>


<div class="reports-wrapper">
    <button onclick="window.location.href='dashboard.php'" class="back-link" style="border:none;background:none;cursor:pointer;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        Back to Dashboard
    </button>

    <div class="report-card">
        <div class="report-header">
            <h2>Reports for: <span><?php echo htmlspecialchars($child_name); ?></span></h2>
            <p class="report-subtitle">View and manage uploaded documents</p>
        </div>
        <div class="table-container">
            <?php if (!empty($reports)): ?>
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Report Title</th>
                            <th>File Name</th>
                            <th>Uploaded Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reports as $report): ?>
                        <tr>
                            <td style="font-weight: 500;"><?php echo htmlspecialchars($report['report_title'] ?? 'Untitled'); ?></td>
                            <td style="color: var(--text-secondary); font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.9rem;"><?php echo htmlspecialchars($report['file_name']); ?></td>
                            <td style="color: var(--text-secondary);"><?php echo $report['uploaded_at']; ?></td>
                            <td>
                                <a href="../<?php echo $report['file_path']; ?>" target="_blank" class="btn-view">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                                    View Report
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                <p>No reports uploaded yet for this child.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Footer can be kept if it does not contain the old menu. If it does, remove or update it similarly. -->
<?php include '../includes/footer.php'; ?>