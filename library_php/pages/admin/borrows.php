<?php
require_once '../../includes/config.php';
require_admin();

$status_filter = $_GET['status'] ?? '';

$query = "
    SELECT br.id, u.name AS user_name, u.email, b.title, b.author,
           br.borrow_date, br.return_date, br.status
    FROM borrow_records br
    JOIN users u ON br.user_id = u.id
    JOIN books b ON br.book_id = b.id
";

if (in_array($status_filter, ['borrowed','returned'])) {
    $stmt = $conn->prepare($query . " WHERE br.status=? ORDER BY br.borrow_date DESC");
    $stmt->bind_param("s", $status_filter);
} else {
    $stmt = $conn->prepare($query . " ORDER BY br.borrow_date DESC");
}
$stmt->execute();
$records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$root        = '../../';
$page_title  = 'Borrow Records — LibraryMS';
$active_page = 'borrows';
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="page-header mb-4">
        <h2><i class="bi bi-arrow-left-right me-2"></i>Borrow Records</h2>
        <p class="text-muted">View and manage all borrow transactions</p>
    </div>

    <!-- Filter Tabs -->
    <div class="filter-tabs mb-4">
        <a href="borrows.php" class="filter-tab <?= !$status_filter ? 'active' : '' ?>">All</a>
        <a href="borrows.php?status=borrowed" class="filter-tab <?= $status_filter === 'borrowed' ? 'active' : '' ?>">
            <i class="bi bi-bookmark-fill me-1"></i>Active
        </a>
        <a href="borrows.php?status=returned" class="filter-tab <?= $status_filter === 'returned' ? 'active' : '' ?>">
            <i class="bi bi-check-circle-fill me-1"></i>Returned
        </a>
    </div>

    <div class="section-card">
        <?php if (!empty($records)): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>#</th><th>Student</th><th>Book</th><th>Borrowed On</th><th>Returned On</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $i => $rec): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <span class="user-avatar-sm"><?= strtoupper(substr($rec['user_name'],0,1)) ?></span>
                            <div class="d-inline-block ms-1">
                                <div><?= e($rec['user_name']) ?></div>
                                <small class="text-muted"><?= e($rec['email']) ?></small>
                            </div>
                        </td>
                        <td>
                            <strong><?= e($rec['title']) ?></strong>
                            <br><small class="text-muted"><?= e($rec['author']) ?></small>
                        </td>
                        <td><?= e($rec['borrow_date']) ?></td>
                        <td><?= $rec['return_date'] ? e($rec['return_date']) : '—' ?></td>
                        <td>
                            <?php if ($rec['status'] === 'borrowed'): ?>
                                <span class="status-badge status-borrowed">Borrowed</span>
                            <?php else: ?>
                                <span class="status-badge status-returned">Returned</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($rec['status'] === 'borrowed'): ?>
                            <form method="POST" action="mark_returned.php"
                                  onsubmit="return confirm('Mark this book as returned?')">
                                <input type="hidden" name="record_id" value="<?= $rec['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="bi bi-check-lg me-1"></i>Mark Returned
                                </button>
                            </form>
                            <?php else: ?>
                                <span class="text-muted small">Completed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-2 text-muted"><small>Showing <?= count($records) ?> record(s)</small></div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-arrow-left-right"></i>
            <p>No borrow records found.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
