<?php
require_once '../../includes/config.php';
require_login();

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("
    SELECT br.id, b.title, b.author, b.category,
           br.borrow_date, br.return_date, br.status
    FROM borrow_records br
    JOIN books b ON br.book_id = b.id
    WHERE br.user_id = ?
    ORDER BY br.borrow_date DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$history = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$root        = '../../';
$page_title  = 'Borrow History — LibraryMS';
$active_page = 'history';
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="page-header mb-4">
        <h2><i class="bi bi-clock-history me-2"></i>Borrowing History</h2>
        <p class="text-muted">All books you've ever borrowed</p>
    </div>

    <div class="section-card">
        <?php if (!empty($history)): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>#</th><th>Book Title</th><th>Author</th><th>Category</th><th>Borrowed On</th><th>Returned On</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $i => $rec): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><strong><?= e($rec['title']) ?></strong></td>
                        <td><?= e($rec['author']) ?></td>
                        <td><span class="category-badge"><?= e($rec['category']) ?></span></td>
                        <td><?= e($rec['borrow_date']) ?></td>
                        <td><?= $rec['return_date'] ? e($rec['return_date']) : '—' ?></td>
                        <td>
                            <?php if ($rec['status'] === 'borrowed'): ?>
                                <span class="status-badge status-borrowed"><i class="bi bi-bookmark-fill me-1"></i>Borrowed</span>
                            <?php else: ?>
                                <span class="status-badge status-returned"><i class="bi bi-check-circle-fill me-1"></i>Returned</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-2 text-muted"><small>Total records: <?= count($history) ?></small></div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-clock-history"></i>
            <p>You haven't borrowed any books yet.</p>
            <a href="books.php" class="btn btn-primary">Browse Books</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
