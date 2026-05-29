<?php
require_once '../../includes/config.php';
require_admin();

$total_books   = $conn->query("SELECT COUNT(*) FROM books")->fetch_row()[0];
$total_users   = $conn->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetch_row()[0];
$active_borrows= $conn->query("SELECT COUNT(*) FROM borrow_records WHERE status='borrowed'")->fetch_row()[0];
$total_borrows = $conn->query("SELECT COUNT(*) FROM borrow_records")->fetch_row()[0];

$recent = $conn->query("
    SELECT br.id, u.name AS user_name, b.title, br.borrow_date, br.status
    FROM borrow_records br
    JOIN users u ON br.user_id  = u.id
    JOIN books b ON br.book_id  = b.id
    ORDER BY br.borrow_date DESC
    LIMIT 10
")->fetch_all(MYSQLI_ASSOC);

$root        = '../../';
$page_title  = 'Admin Dashboard — LibraryMS';
$active_page = 'dashboard';
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="page-header mb-4">
        <h2><i class="bi bi-speedometer2 me-2"></i>Admin Dashboard</h2>
        <p class="text-muted">Library overview and management</p>
    </div>

    <!-- Stats -->
    <div class="row g-4 mb-5">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-blue">
                <div class="stat-icon"><i class="bi bi-journals"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $total_books ?></span>
                    <span class="stat-label">Total Books</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-green">
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $total_users ?></span>
                    <span class="stat-label">Registered Students</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-amber">
                <div class="stat-icon"><i class="bi bi-book-fill"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $active_borrows ?></span>
                    <span class="stat-label">Active Borrows</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-purple">
                <div class="stat-icon"><i class="bi bi-arrow-left-right"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $total_borrows ?></span>
                    <span class="stat-label">Total Transactions</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <h5 class="fw-semibold mb-3">Quick Actions</h5>
    <div class="row g-3 mb-5">
        <div class="col-md-3 col-6">
            <a href="add_book.php" class="quick-action-card">
                <i class="bi bi-plus-circle-fill"></i><span>Add New Book</span>
            </a>
        </div>
        <div class="col-md-3 col-6">
            <a href="books.php" class="quick-action-card">
                <i class="bi bi-journals"></i><span>Manage Books</span>
            </a>
        </div>
        <div class="col-md-3 col-6">
            <a href="borrows.php" class="quick-action-card">
                <i class="bi bi-arrow-left-right"></i><span>View Borrows</span>
            </a>
        </div>
        <div class="col-md-3 col-6">
            <a href="users.php" class="quick-action-card">
                <i class="bi bi-people-fill"></i><span>Manage Users</span>
            </a>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="section-card">
        <div class="section-header">
            <h4><i class="bi bi-activity me-2"></i>Recent Borrow Activity</h4>
            <a href="borrows.php" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <?php if (!empty($recent)): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>Student</th><th>Book</th><th>Date</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($recent as $rec): ?>
                    <tr>
                        <td>
                            <span class="user-avatar-sm"><?= strtoupper(substr($rec['user_name'],0,1)) ?></span>
                            <?= e($rec['user_name']) ?>
                        </td>
                        <td><strong><?= e($rec['title']) ?></strong></td>
                        <td><?= e($rec['borrow_date']) ?></td>
                        <td>
                            <?php if ($rec['status'] === 'borrowed'): ?>
                                <span class="status-badge status-borrowed">Borrowed</span>
                            <?php else: ?>
                                <span class="status-badge status-returned">Returned</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state"><i class="bi bi-inbox"></i><p>No activity yet.</p></div>
        <?php endif; ?>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
