<?php
require_once '../config/db.php';

// Check if parent is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
    header('Location: ../login.php');
    exit;
}

$parent_id = $_SESSION['user_id'];
$family_id = $_SESSION['family_id'] ?? null;

$page_title = 'All Reports';
include 'layout.php';

$reports = [];
if ($family_id) {
    // Get all children in the family
    $children = callProcedureGetRows($conn, 'sp_get_family_children', 'i', [$family_id]);
    $child_ids = array_column($children, 'child_id');
    if (!empty($child_ids)) {
        // Build the correct number of placeholders for the IN clause
        $ids_placeholder = implode(',', array_fill(0, count($child_ids), '?'));
        $types = str_repeat('i', count($child_ids));
        $sql = "SELECT r.*, c.first_name, c.last_name FROM reports r JOIN children c ON r.child_id = c.child_id WHERE r.child_id IN ($ids_placeholder) ORDER BY r.uploaded_at DESC";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            // Bind parameters dynamically
            $stmt->bind_param($types, ...$child_ids);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $reports[] = $row;
            }
            $stmt->close();
        }
    }
}
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-file-alt"></i> All Reports</h2>
    </div>
    <div class="card-body">
        <?php if (empty($reports)): ?>
            <div class="alert alert-info">No reports found for your children.</div>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Report Title</th>
                        <th>Child Name</th>
                        <th>Subject</th>
                        <th>Term</th>
                        <th>Academic Year</th>
                        <th>Uploaded At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reports as $report): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($report['report_title'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($report['first_name'] . ' ' . $report['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($report['subject'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($report['term'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($report['academic_year'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($report['uploaded_at']); ?></td>
                            <td>
                                <?php if (!empty($report['file_path'])): ?>
                                    <a href="<?php echo '../' . $report['file_path']; ?>" target="_blank" class="btn btn-primary btn-sm">View</a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
