<?php
require_once '../config/db.php';
$page_title = 'Manage Families';
$page_subtitle = 'View, search, and manage all families';
include 'layout.php';

$search = isset($_GET['search']) ? sanitize($conn, $_GET['search']) : '';

if ($search) {
    $families = callProcedureGetRows($conn, 'sp_admin_search_families', 's', [$search]);
} else {
    $families = callProcedureGetRows($conn, 'sp_admin_get_all_families', '', []);
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $family_id = $_GET['delete'];
    callProcedureExecute($conn, 'sp_admin_delete_family', 'i', [$family_id]);
    echo '<script>window.location.href="manage_families.php";</script>';
    exit;
}
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-home"></i> All Families</h2>
    </div>
    <div class="card-body">
        <form method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Search families by name or creator..." 
                   value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Search
            </button>
            <?php if ($search): ?>
                <a href="manage_families.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>
        
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Family Name</th>
                        <th>Created By</th>
                        <th>Children</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($families as $family): ?>
                    <tr>
                        <td>#<?php echo $family['family_id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($family['family_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($family['created_by_name'] ?? 'N/A'); ?></td>
                        <td>
                            <span class="badge"><?php echo $family['total_children']; ?> children</span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($family['created_at'])); ?></td>
                        <td>
                            <a href="?delete=<?php echo $family['family_id']; ?>" 
                               onclick="return confirm('Delete this family? All children and reports will be deleted!')" 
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