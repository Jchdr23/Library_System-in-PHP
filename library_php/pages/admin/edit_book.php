<?php
require_once '../../includes/config.php';
require_admin();

$book_id = (int)($_GET['id'] ?? $_POST['book_id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$book) {
    set_flash('danger', 'Book not found.');
    redirect('books.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']       ?? '');
    $author      = trim($_POST['author']      ?? '');
    $category    = trim($_POST['category']    ?? '');
    $quantity    = (int)($_POST['quantity']   ?? 0);
    $description = trim($_POST['description'] ?? '');

    if (!$title)       $errors[] = 'Title is required.';
    if (!$author)      $errors[] = 'Author is required.';
    if (!$category)    $errors[] = 'Category is required.';
    if ($quantity < 1) $errors[] = 'Quantity must be at least 1.';

    if (empty($errors)) {
        $diff          = $quantity - $book['quantity'];
        $new_available = max(0, $book['available_quantity'] + $diff);

        $stmt2 = $conn->prepare("UPDATE books SET title=?,author=?,category=?,quantity=?,available_quantity=?,description=? WHERE id=?");
        $stmt2->bind_param("sssissi", $title, $author, $category, $quantity, $new_available, $description, $book_id);
        $stmt2->execute();
        $stmt2->close();

        set_flash('success', 'Book updated successfully!');
        redirect('books.php');
    }

    $book = array_merge($book, compact('title','author','category','quantity','description'));
}

$root        = '../../';
$page_title  = 'Edit Book — LibraryMS';
$active_page = 'books';
include '../../includes/header.php';
?>

<div class="container py-4">
    <a href="books.php" class="btn btn-sm btn-outline-secondary mb-4">
        <i class="bi bi-arrow-left me-1"></i>Back to Books
    </a>
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="section-card">
                <div class="section-header mb-4">
                    <h4><i class="bi bi-pencil-fill me-2"></i>Edit Book</h4>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="edit_book.php">
                    <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Book Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="<?= e($book['title']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Author <span class="text-danger">*</span></label>
                        <input type="text" name="author" class="form-control" value="<?= e($book['author']) ?>" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                            <input type="text" name="category" class="form-control"
                                   value="<?= e($book['category']) ?>" list="cat-list" required>
                            <datalist id="cat-list">
                                <option value="Fiction"><option value="Non-Fiction">
                                <option value="Science"><option value="History">
                                <option value="Computer Science"><option value="Fantasy">
                                <option value="Romance"><option value="Dystopia">
                                <option value="Adventure"><option value="Biography">
                            </datalist>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Total Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" class="form-control"
                                   value="<?= $book['quantity'] ?>" min="1" required>
                            <small class="text-muted">Currently available: <?= $book['available_quantity'] ?></small>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= e($book['description'] ?? '') ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Save Changes
                        </button>
                        <a href="books.php" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
