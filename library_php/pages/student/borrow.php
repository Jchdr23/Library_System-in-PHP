<?php
require_once '../../includes/config.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('books.php');

$book_id = (int)($_POST['book_id'] ?? 0);
$user_id = $_SESSION['user_id'];

// Get book
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$book) {
    set_flash('danger', 'Book not found.');
    redirect('books.php');
}

if ($book['available_quantity'] <= 0) {
    set_flash('warning', 'Sorry, this book is currently not available.');
    redirect("book_detail.php?id=$book_id");
}

// Check already borrowed
$stmt2 = $conn->prepare("SELECT id FROM borrow_records WHERE user_id=? AND book_id=? AND status='borrowed'");
$stmt2->bind_param("ii", $user_id, $book_id);
$stmt2->execute();
$stmt2->store_result();
if ($stmt2->num_rows > 0) {
    set_flash('warning', 'You have already borrowed this book.');
    redirect("book_detail.php?id=$book_id");
}
$stmt2->close();

// Insert borrow record
$today = date('Y-m-d');
$stmt3 = $conn->prepare("INSERT INTO borrow_records (user_id, book_id, borrow_date, status) VALUES (?,?,?,'borrowed')");
$stmt3->bind_param("iis", $user_id, $book_id, $today);
$stmt3->execute();
$stmt3->close();

// Decrease available_quantity
$conn->prepare("UPDATE books SET available_quantity = available_quantity - 1 WHERE id = ?")->
    bind_param("i", $book_id);
$upd = $conn->prepare("UPDATE books SET available_quantity = available_quantity - 1 WHERE id = ?");
$upd->bind_param("i", $book_id);
$upd->execute();
$upd->close();

set_flash('success', 'You have successfully borrowed "' . $book['title'] . '"!');
redirect('dashboard.php');
