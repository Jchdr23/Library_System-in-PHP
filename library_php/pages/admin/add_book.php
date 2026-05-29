<?php
require_once '../../includes/config.php';
require_admin();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']       ?? '');
    $author      = trim($_POST['author']      ?? '');
    $category    = trim($_POST['category']    ?? '');
    $quantity    = (int)($_POST['quantity']   ?? 0);
    $description = trim($_POST['description'] ?? '');

    if (!$title)         $errors[] = 'Title is required.';
    if (!$author)        $errors[] = 'Author is required.';
    if (!$category)      $errors[] = 'Category is required.';
    if ($quantity < 1)   $errors[] = 'Quantity must be at least 1.';

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO books (title,author,category,quantity,available_quantity,description) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("sssiss", $title, $author, $category, $quantity, $quantity, $description);
        $stmt->execute();
        $stmt->close();
        set_flash('success', "Book \"$title\" added successfully!");
        redirect('books.php');
    }
}

$root        = '../../';
$page_title  = 'Add Book — LibraryMS';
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
                    <h4><i class="bi bi-plus-circle me-2"></i>Add New Book</h4>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="add_book.php">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Book Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control"
                               value="<?= e($_POST['title'] ?? '') ?>" placeholder="e.g. The Great Gatsby" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Author <span class="text-danger">*</span></label>
                        <input type="text" name="author" class="form-control"
                               value="<?= e($_POST['author'] ?? '') ?>" placeholder="e.g. F. Scott Fitzgerald" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                            <input type="text" name="category" class="form-control"
                                   value="<?= e($_POST['category'] ?? '') ?>"
                                   placeholder="e.g. Fiction, Science..." list="cat-list" required>
                            <datalist id="cat-list">
                                <option value="Fiction"><option value="Non-Fiction">
                                <option value="Science"><option value="History">
                                <option value="Computer Science"><option value="Fantasy">
                                <option value="Romance"><option value="Dystopia">
                                <option value="Adventure"><option value="Biography">
                            </datalist>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" class="form-control"
                                   value="<?= (int)($_POST['quantity'] ?? 1) ?>" min="1" required>
                            <small class="text-muted">Number of copies</small>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Brief description (optional)"><?= e($_POST['description'] ?? '') ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i>Add Book
                        </button>
                        <a href="books.php" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
