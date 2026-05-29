<?php
require_once '../../includes/config.php';
require_login();

$book_id = (int)($_GET['id'] ?? 0);

// Fetch book
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$book) {
    set_flash('danger', 'Book not found.');
    redirect('books.php');
}

// Check if user already borrowed this book
$user_id = $_SESSION['user_id'];
$stmt2 = $conn->prepare("SELECT * FROM borrow_records WHERE user_id=? AND book_id=? AND status='borrowed'");
$stmt2->bind_param("ii", $user_id, $book_id);
$stmt2->execute();
$already_borrowed = $stmt2->get_result()->fetch_assoc();
$stmt2->close();

$root        = '../../';
$page_title  = e($book['title']) . ' — LibraryMS';
$active_page = 'books';
include '../../includes/header.php';
?>

<div class="container py-4">
    <a href="books.php" class="btn btn-sm btn-outline-secondary mb-4">
        <i class="bi bi-arrow-left me-1"></i>Back to Books
    </a>

    <div class="row g-4">
        <!-- Book Visual -->
        <div class="col-md-3 text-center">
            <div class="big-book-spine mx-auto">
                <?= strtoupper(substr($book['category'], 0, 1)) ?>
            </div>
            <p class="text-muted small mt-3"><?= e($book['category']) ?></p>
        </div>

        <!-- Book Info -->
        <div class="col-md-9">
            <div class="section-card">
                <h2 class="book-detail-title"><?= e($book['title']) ?></h2>
                <p class="book-detail-author"><i class="bi bi-person-fill me-2"></i><?= e($book['author']) ?></p>

                <div class="d-flex gap-3 mb-4 flex-wrap">
                    <span class="category-badge fs-6"><?= e($book['category']) ?></span>
                    <?php if ($book['available_quantity'] > 0): ?>
                        <span class="avail-badge avail-yes">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            <?= $book['available_quantity'] ?> of <?= $book['quantity'] ?> available
                        </span>
                    <?php else: ?>
                        <span class="avail-badge avail-no">
                            <i class="bi bi-x-circle-fill me-1"></i>Not Available
                        </span>
                    <?php endif; ?>
                </div>

                <?php if ($book['description']): ?>
                <div class="book-description mb-4">
                    <h6>About this Book</h6>
                    <p><?= e($book['description']) ?></p>
                </div>
                <?php endif; ?>

                <div class="book-meta-grid mb-4">
                    <div class="meta-item">
                        <span class="meta-label">Total Copies</span>
                        <span class="meta-value"><?= $book['quantity'] ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Available</span>
                        <span class="meta-value"><?= $book['available_quantity'] ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Category</span>
                        <span class="meta-value"><?= e($book['category']) ?></span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <?php if ($already_borrowed): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>You currently have this book borrowed.
                    </div>
                    <form method="POST" action="return.php"
                          onsubmit="return confirm('Return this book?')">
                        <input type="hidden" name="record_id" value="<?= $already_borrowed['id'] ?>">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-arrow-return-left me-2"></i>Return This Book
                        </button>
                    </form>
                <?php elseif ($book['available_quantity'] > 0): ?>
                    <form method="POST" action="borrow.php"
                          onsubmit="return confirm('Borrow \'<?= e(addslashes($book['title'])) ?>\'?')">
                        <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-book me-2"></i>Borrow This Book
                        </button>
                    </form>
                <?php else: ?>
                    <button class="btn btn-secondary btn-lg" disabled>
                        <i class="bi bi-x-circle me-2"></i>Not Available
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
