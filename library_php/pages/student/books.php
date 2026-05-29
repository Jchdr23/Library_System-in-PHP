<?php
require_once '../../includes/config.php';
require_login();

$search   = trim($_GET['search']   ?? '');
$category = trim($_GET['category'] ?? '');
$query  = "SELECT * FROM books WHERE 1=1";
$params = [];
$types  = '';

if ($search) {
    $query  .= " AND (title LIKE ? OR author LIKE ?)";
    $like    = "%$search%";
    $params  = array_merge($params, [$like, $like]);
    $types  .= 'ss';
}
if ($category) {
    $query  .= " AND category = ?";
    $params[]= $category;
    $types  .= 's';
}
$query .= " ORDER BY title ASC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// All categories for filter dropdown
$cat_result = $conn->query("SELECT DISTINCT category FROM books ORDER BY category");
$categories = $cat_result->fetch_all(MYSQLI_ASSOC);

$colors = ['#4f46e5','#0891b2','#059669','#d97706','#dc2626','#7c3aed'];

$root        = '../../';
$page_title  = 'Browse Books — LibraryMS';
$active_page = 'books';
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="page-header mb-4">
        <h2><i class="bi bi-journals me-2"></i>Browse Books</h2>
        <p class="text-muted">Find and borrow books from our collection</p>
    </div>

    <!-- Search & Filter -->
    <div class="search-bar-card mb-4">
        <form method="GET" action="books.php" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Search by Title or Author</label>
                <div class="input-with-icon">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" class="form-control"
                           placeholder="e.g. 1984, Tolkien..." value="<?= e($search) ?>">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Filter by Category</label>
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat['category']) ?>" <?= $category === $cat['category'] ? 'selected' : '' ?>>
                            <?= e($cat['category']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
            </div>
        </form>
        <?php if ($search || $category): ?>
        <div class="mt-2">
            <small class="text-muted">
                Showing results<?= $search ? " for <strong>\"" . e($search) . "\"</strong>" : '' ?>
                <?= $category ? " in <strong>" . e($category) . "</strong>" : '' ?>
            </small>
            <a href="books.php" class="btn btn-sm btn-outline-secondary ms-2">Clear</a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Book Grid -->
    <?php if (!empty($books)): ?>
    <div class="row g-4">
        <?php foreach ($books as $i => $book): ?>
        <div class="col-md-4 col-lg-3">
            <div class="book-card <?= $book['available_quantity'] == 0 ? 'unavailable' : '' ?>">
                <div class="book-cover">
                    <div class="book-spine" style="background:<?= $colors[$i % count($colors)] ?>">
                        <?= strtoupper(substr($book['category'], 0, 1)) ?>
                    </div>
                </div>
                <div class="book-info">
                    <span class="category-badge mb-1"><?= e($book['category']) ?></span>
                    <h6 class="book-title"><?= e($book['title']) ?></h6>
                    <p class="book-author"><i class="bi bi-person-fill me-1"></i><?= e($book['author']) ?></p>
                    <div class="book-availability">
                        <?php if ($book['available_quantity'] > 0): ?>
                            <span class="avail-badge avail-yes">
                                <i class="bi bi-check-circle-fill me-1"></i><?= $book['available_quantity'] ?> available
                            </span>
                        <?php else: ?>
                            <span class="avail-badge avail-no">
                                <i class="bi bi-x-circle-fill me-1"></i>Unavailable
                            </span>
                        <?php endif; ?>
                    </div>
                    <a href="book_detail.php?id=<?= $book['id'] ?>" class="btn btn-sm btn-outline-primary w-100 mt-2">
                        View Details
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="mt-3 text-muted"><small>Showing <?= count($books) ?> book(s)</small></div>

    <?php else: ?>
    <div class="empty-state">
        <i class="bi bi-search"></i>
        <p>No books found matching your search.</p>
        <a href="books.php" class="btn btn-outline-primary">Show All Books</a>
    </div>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>
