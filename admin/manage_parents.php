<?php
require_once '../config/db.php';
$page_title = 'Manage Parents';
$page_subtitle = 'View and manage all registered parents';
include 'layout.php';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $parent_id = $_GET['delete'];
    callProcedureExecute($conn, 'sp_admin_delete_parent', 'i', [$parent_id]);
    echo '<script>window.location.href="manage_parents.php";</script>';
    exit;
}

$parents = callProcedureGetRows($conn, 'sp_admin_get_all_parents', '', []);
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-users"></i> All Parents</h2>
        <div>
            <span class="badge">Total: <?php echo count($parents); ?> parents</span>
        </div>
    </div>
    <div class="card-body">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Family ID</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($parents as $parent): ?>
                    <tr>
                        <td>#<?php echo $parent['user_id']; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($parent['first_name'] . ' ' . $parent['last_name']); ?></strong>
                        </td>
                        <td><?php echo htmlspecialchars($parent['email']); ?></td>
                        <td><?php echo $parent['family_id'] ?? '<em>No family</em>'; ?></td>
                        <td><?php echo date('M d, Y', strtotime($parent['created_at'])); ?></td>
                        <td>
                            <a href="?delete=<?php echo $parent['user_id']; ?>" 
                               onclick="return confirm('Delete this parent? All their children and reports will be deleted!')" 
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