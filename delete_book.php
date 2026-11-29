<?php
// C:\xampp\htdocs\ResearchProject\lms\delete_book.php (Updated)

require_once 'core/functions.php';
require_once 'config/db_connect.php';

if (isset($_GET['id'])) {
    $book_id = $_GET['id'];

  
    $stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
    $stmt->bind_param("i", $book_id); // 'i' មានន័យថាជា Integer

    if ($stmt->execute()) {

        $_SESSION['message'] = t('book_deleted_success');
        $_SESSION['message_type'] = "success";
    } else {
  
        $_SESSION['message'] = t('book_deleted_error');
        $_SESSION['message_type'] = "error";
    }


    $stmt->close();
    $conn->close();

    header("Location: books.php");
    exit();
} else {

    header("Location: books.php");
    exit();
}
