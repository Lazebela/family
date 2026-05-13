<?php
require_once '../config/db.php';
// Check if parent is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
header('Location: ../login.php');
exit;
}
$parent_id = $_SESSION['user_id'];
$family_id = $_SESSION['family_id'] ?? null;
$page_title = 'My Children';
include 'layout.php';
$children = [];
if ($family_id) {
// Handle child removal
$remove_success = '';
$remove_error = '';
if (isset($_POST['remove_child_id'])) {
    $remove_child_id = intval($_POST['remove_child_id']);
    // Only allow removal if the child belongs to this family
    $child_ids = array_column($children, 'child_id');
    if (in_array($remove_child_id, $child_ids)) {
        // Soft delete: set is_active = 0
        $sql = "UPDATE children SET is_active = 0 WHERE child_id = ? AND family_id = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('ii', $remove_child_id, $family_id);
            if ($stmt->execute()) {
                $remove_success = 'Child removed successfully.';
                // Refresh children list
                $children = callProcedureGetRows($conn, 'sp_get_family_children', 'i', [$family_id]);
            } else {
                $remove_error = 'Failed to remove child.';
            }
            $stmt->close();
        } else {
            $remove_error = 'Failed to prepare removal.';
        }
    } else {
        $remove_error = 'Invalid child selected.';
    }
}
$children = callProcedureGetRows($conn, 'sp_get_family_children', 'i', [$family_id]);
}
?>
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
    --radius: 14px;
    --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.children-wrapper {
    max-width: 1200px;
    margin: 2rem auto;
    padding: 0 1.5rem;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    color: var(--text-main);
}

.page-card {
    background: var(--bg-card);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
    overflow: hidden;
    animation: fadeSlide 0.4s ease-out;
}
@keyframes fadeSlide {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}

.card-head {
    padding: 1.5rem 2rem;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
}
.card-head h2 {
    margin: 0;
    font-size: 1.45rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.65rem;
}
.card-head h2 i { color: var(--primary); font-size: 1.3rem; }

.card-content { padding: 1.5rem 2rem 2rem; }

.empty-alert {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 2.5rem 1rem;
    background: #f0f9ff;
    border: 1px dashed #bae6fd;
    border-radius: 12px;
    text-align: center;
    color: var(--text-secondary);
}
.empty-alert svg { width: 42px; height: 42px; margin-bottom: 0.75rem; opacity: 0.6; }
.empty-alert a.action-link {
    color: var(--primary);
    font-weight: 600;
    text-decoration: none;
    margin-left: 4px;
    transition: var(--transition);
}
.empty-alert a.action-link:hover { color: var(--primary-hover); text-decoration: underline; }

.table-scroll { overflow-x: auto; border-radius: 10px; border: 1px solid var(--border); }
.modern-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 0.95rem;
}
.modern-table th {
    text-align: left;
    padding: 0.95rem 1.25rem;
    background: var(--bg-page);
    color: var(--text-secondary);
    font-weight: 600;
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    border-bottom: 2px solid var(--border);
    white-space: nowrap;
}
.modern-table td {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
    color: var(--text-main);
}
.modern-table tbody tr { transition: var(--transition); }
.modern-table tbody tr:hover { background: var(--primary-light); }
.modern-table tbody tr:last-child td { border-bottom: none; }
.modern-table td.name-cell { font-weight: 500; }
.modern-table td:nth-child(6) { color: var(--text-secondary); font-size: 0.88rem; }

@media (max-width: 768px) {
    .children-wrapper { margin: 1rem auto; padding: 0 1rem; }
    .card-head, .card-content { padding: 1.25rem; }
    .modern-table th, .modern-table td { padding: 0.8rem 0.9rem; font-size: 0.88rem; }
}
</style>

<div class="children-wrapper">
    <div class="page-card">
        <div class="card-head">
            <h2><i class="fas fa-children"></i> My Children</h2>
        </div>
        <div class="card-content">
            <?php if ($remove_success): ?>
                <div class="alert alert-success" style="margin-bottom:1rem;"> <?php echo $remove_success; ?> </div>
            <?php elseif ($remove_error): ?>
                <div class="alert alert-error" style="margin-bottom:1rem;"> <?php echo $remove_error; ?> </div>
            <?php endif; ?>
            <?php if (empty($children)): ?>
            <div class="empty-alert">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                <span>No children found in your family. <a href="add_child.php" class="action-link">Add a child</a>.</span>
            </div>
            <?php else: ?>
            <div class="table-scroll">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Child ID</th>
                            <th>Name</th>
                            <th>Grade Level</th>
                            <th>School Name</th>
                            <th>Date of Birth</th>
                            <th>Joined</th>
                            <td>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to remove this child?');">
                                    <input type="hidden" name="remove_child_id" value="<?php echo $child['child_id']; ?>">
                                    <button type="submit" class="btn btn-danger" style="background:#ef4444;color:#fff;padding:0.4rem 0.9rem;border:none;border-radius:6px;cursor:pointer;">Remove</button>
                                </form>
                            </td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($children as $child): ?>
                        <tr>
                            <td><span style="color: var(--text-secondary); font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.9rem;">#<?php echo htmlspecialchars($child['child_id']); ?></span></td>
                            <td class="name-cell"><?php echo htmlspecialchars($child['first_name'] . ' ' . $child['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($child['grade_level'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($child['school_name'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($child['date_of_birth'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($child['created_at']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>