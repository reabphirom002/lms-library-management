<?php
// C:\xampp\htdocs\ResearchProject\lms\return_book.php

require_once 'config/db_connect.php';

if (isset($_GET['id'])) {
    $borrow_id = $_GET['id'];

    // Use a transaction to ensure data integrity
    $conn->begin_transaction();

    try {
        // First, get the book_id from the borrow record
        $stmt_get_book = $conn->prepare("SELECT book_id FROM borrows WHERE id = ?");
        $stmt_get_book->bind_param("i", $borrow_id);
        $stmt_get_book->execute();
        $result = $stmt_get_book->get_result();
        $borrow_record = $result->fetch_assoc();
        $book_id = $borrow_record['book_id'];

        if ($book_id) {
            // 1. Update the borrows table
            $return_date = date('Y-m-d');
            $stmt1 = $conn->prepare("UPDATE borrows SET status = 'returned', return_date = ? WHERE id = ?");
            $stmt1->bind_param("si", $return_date, $borrow_id);
            $stmt1->execute();

            // 2. Increment the available_quantity in the books table
            $stmt2 = $conn->prepare("UPDATE books SET available_quantity = available_quantity + 1 WHERE id = ?");
            $stmt2->bind_param("i", $book_id);
            $stmt2->execute();
        }

        // Commit the transaction
        $conn->commit();
    } catch (mysqli_sql_exception $exception) {
        // Roll back the transaction on failure
        $conn->rollback();
        // You can set an error message in a session here if you want
    }

    $conn->close();
    header("Location: borrows.php");
    exit();
} else {
    header("Location: borrows.php");
    exit();
}
