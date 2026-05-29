<?php
require_once '../../includes/config.php';
require_login();
if (is_admin()) redirect('../admin/dashboard.php');

$user_id = $_SESSION['user_id'];

// Count currently borrowed
$r = $conn->prepare("SELECT COUNT(*) FROM borrow_records WHERE user_id=? AND status='borrowed'");
$r->bind_param("i", $user_id); $r->execute();
$r->bind_result($borrowed_count); $r->fetch(); $r->close();

// Count total ever borrowed
$r2 = $conn->prepare("SELECT COUNT(*) FROM borrow_records WHERE user_id=?");
$r2->bind_param("i", $user_id); $r2->execute();
$r2->bind_result($total_borrowed); $r2->fetch(); $r2->close();

// Count available books in library
$r3 = $conn->query("SELECT COUNT(*) FROM books WHERE available_quantity > 0");
$available_books = $r3->fetch_row()[0];

// Get current borrowed books
$stmt = $conn->prepare("
    SELECT br.id, b.title, b.author, b.category, br.borrow_date
    FROM borrow_records br
    JOIN books b ON br.book_id = b.id
    WHERE br.user_id = ? AND br.status = 'borrowed'
    ORDER BY br.borrow_date DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$current_books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$root       = '../../';
$page_title = 'My Dashboard — LibraryMS';
$active_page = 'dashboard';
include '../../includes/header.php';
?>

<div class="container py-4">

    <div class="page-header mb-4">
        <h2>Hello, <?= e($_SESSION['user_name']) ?> 👋</h2>
        <p class="text-muted">Here's your library overview</p>
    </div>

    <!-- Stats -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stat-card stat-blue">
                <div class="stat-icon"><i class="bi bi-book-fill"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $borrowed_count ?></span>
                    <span class="stat-label">Currently Borrowed</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card stat-green">
                <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $total_borrowed ?></span>
                    <span class="stat-label">Total Borrowed</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card stat-amber">
                <div class="stat-icon"><i class="bi bi-collection-fill"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $available_books ?></span>
                    <span class="stat-label">Available Books</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Currently Borrowed -->
    <div class="section-card">
        <div class="section-header">
            <h4><i class="bi bi-bookmark-fill me-2"></i>Currently Borrowed Books</h4>
            <a href="books.php" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Borrow More
            </a>
        </div>

        <?php if (!empty($current_books)): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>#</th><th>Book Title</th><th>Author</th><th>Category</th><th>Borrowed On</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($current_books as $i => $rec): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><strong><?= e($rec['title']) ?></strong></td>
                        <td><?= e($rec['author']) ?></td>
                        <td><span class="category-badge"><?= e($rec['category']) ?></span></td>
                        <td><?= e($rec['borrow_date']) ?></td>
                        <td>
                            <form method="POST" action="return.php"
                                  onsubmit="return confirm('Return \'<?= e(addslashes($rec['title'])) ?>\'?')">
                                <input type="hidden" name="record_id" value="<?= $rec['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-arrow-return-left me-1"></i>Return
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p>You have no borrowed books right now.</p>
            <a href="books.php" class="btn btn-primary">Browse Books</a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Quick Links -->
    <div class="row g-3 mt-2">
        <div class="col-md-6">
            <a href="books.php" class="quick-link-card">
                <i class="bi bi-search"></i>
                <span>Browse All Books</span>
                <i class="bi bi-arrow-right ms-auto"></i>
            </a>
        </div>
        <div class="col-md-6">
            <a href="history.php" class="quick-link-card">
                <i class="bi bi-clock-history"></i>
                <span>View Borrowing History</span>
                <i class="bi bi-arrow-right ms-auto"></i>
            </a>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
