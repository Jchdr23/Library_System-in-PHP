<?php
require_once '../../includes/config.php';
require_admin();

$books = $conn->query("SELECT * FROM books ORDER BY title")->fetch_all(MYSQLI_ASSOC);

$root        = '../../';
$page_title  = 'Manage Books — LibraryMS';
$active_page = 'books';
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="page-header mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="bi bi-journals me-2"></i>Manage Books</h2>
            <p class="text-muted mb-0">Add, edit, or delete library books</p>
        </div>
        <a href="add_book.php" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Add New Book
        </a>
    </div>

    <div class="section-card">
        <?php if (!empty($books)): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>#</th><th>Title</th><th>Author</th><th>Category</th><th>Total</th><th>Available</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $i => $book): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><strong><?= e($book['title']) ?></strong></td>
                        <td><?= e($book['author']) ?></td>
                        <td><span class="category-badge"><?= e($book['category']) ?></span></td>
                        <td><?= $book['quantity'] ?></td>
                        <td>
                            <?php if ($book['available_quantity'] > 0): ?>
                                <span class="avail-badge avail-yes"><?= $book['available_quantity'] ?></span>
                            <?php else: ?>
                                <span class="avail-badge avail-no">0</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="edit_book.php?id=<?= $book['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form method="POST" action="delete_book.php"
                                      onsubmit="return confirm('Delete \'<?= e(addslashes($book['title'])) ?>\'?')">
                                    <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-2 text-muted"><small>Total: <?= count($books) ?> books</small></div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-journals"></i>
            <p>No books yet.</p>
            <a href="add_book.php" class="btn btn-primary">Add First Book</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
