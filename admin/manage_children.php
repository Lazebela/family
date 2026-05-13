<?php
require_once '../config/db.php';
$page_title = 'Manage Children';
$page_subtitle = 'View all children and their academic progress';
include 'layout.php';

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $child_id = $_GET['delete'];
    callProcedureExecute($conn, 'sp_admin_delete_child', 'i', [$child_id]);
    echo '<script>window.location.href="manage_children.php";</script>';
    exit;
}

$children = callProcedureGetRows($conn, 'sp_admin_get_all_children', '', []);
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-child"></i> All Children</h2>
        <div>
            <span class="badge">Total: <?php echo count($children); ?> children</span>
        </div>
    </div>
    <div class="card-body">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Child Name</th>
                        <th>Parent</th>
                        <th>Family</th>
                        <th>Reports</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($children as $child): ?>
                    <tr>
                        <td>#<?php echo $child['child_id']; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($child['first_name'] . ' ' . $child['last_name']); ?></strong>
                        </td>
                        <td><?php echo htmlspecialchars($child['parent_name']); ?></td>
                        <td><?php echo htmlspecialchars($child['family_name']); ?></td>
                        <td>
                            <span class="badge"><?php echo $child['total_reports']; ?> reports</span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($child['created_at'])); ?></td>
                        <td>
                            <a href="?delete=<?php echo $child['child_id']; ?>" 
                               onclick="return confirm('Delete this child? All their reports will be deleted!')" 
                               class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'layout_footer.php'; ?>