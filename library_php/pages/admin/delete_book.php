<?php
require_once '../../includes/config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('books.php');

$book_id = (int)($_POST['book_id'] ?? 0);

// Check for active borrows
$stmt = $conn->prepare("SELECT COUNT(*) FROM borrow_records WHERE book_id=? AND status='borrowed'");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$stmt->bind_result($active);
$stmt->fetch();
$stmt->close();

if ($active > 0) {
    set_flash('danger', 'Cannot delete: this book is currently borrowed by a student.');
    redirect('books.php');
}

$del = $conn->prepare("DELETE FROM books WHERE id=?");
$del->bind_param("i", $book_id);
$del->execute();
$del->close();

set_flash('success', 'Book deleted successfully.');
redirect('books.php');
