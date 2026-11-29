<?php
// C:\xampp\htdocs\ResearchProject\lms\edit_book.php

require_once 'config/db_connect.php';
include_once 'includes/header.php';

$book_id = $_GET['id'];
$message = '';

// Handle form submission for updating the book
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_book'])) {
    $stmt = $conn->prepare("UPDATE books SET title = ?, author = ?, isbn = ?, quantity = ?, available_quantity = ? WHERE id = ?");

    // Calculate new available quantity if total quantity changes
    // This is a simple logic, you might need a more complex one
    $old_quantity = $_POST['old_quantity'];
    $new_quantity = $_POST['quantity'];
    $borrowed_count = $old_quantity - $_POST['old_available_quantity'];
    $new_available_quantity = $new_quantity - $borrowed_count;

    $stmt->bind_param("sssiis", $title, $author, $isbn, $quantity, $available_quantity, $id);

    $title = $_POST['title'];
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];
    $quantity = $new_quantity;
    $available_quantity = $new_available_quantity;
    $id = $_POST['book_id'];

    if ($stmt->execute()) {
        // Redirect to books.php after successful update
        header("Location: books.php");
        exit();
    } else {
        $message = "<div class='message error'>Error updating record: " . $conn->error . "</div>";
    }
    $stmt->close();
}

// Fetch the book data to pre-fill the form
$stmt_select = $conn->prepare("SELECT title, author, isbn, quantity, available_quantity FROM books WHERE id = ?");
$stmt_select->bind_param("i", $book_id);
$stmt_select->execute();
$result = $stmt_select->get_result();
$book = $result->fetch_assoc();

if (!$book) {
    echo "Book not found!";
    exit;
}
$stmt_select->close();

?>

<div class="container">
    <div class="form-container">
        <h2><?php echo t('edit_book'); ?></h2>
        <?php echo $message; ?>
        <form action="edit_book.php?id=<?php echo $book_id; ?>" method="post">
            <input type="hidden" name="book_id" value="<?php echo $book_id; ?>">
            <input type="hidden" name="old_quantity" value="<?php echo $book['quantity']; ?>">
            <input type="hidden" name="old_available_quantity" value="<?php echo $book['available_quantity']; ?>">

            <div class="form-group">
                <label for="title"><?php echo t('book_title'); ?>:</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>
            </div>
            <div class="form-group">
                <label for="author"><?php echo t('author'); ?>:</label>
                <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required>
            </div>
            <div class="form-group">
                <label for="isbn"><?php echo t('isbn'); ?>:</label>
                <input type="text" id="isbn" name="isbn" value="<?php echo htmlspecialchars($book['isbn']); ?>">
            </div>
            <div class="form-group">
                <label for="quantity"><?php echo t('quantity'); ?>:</label>
                <input type="number" id="quantity" name="quantity" value="<?php echo $book['quantity']; ?>" required min="1">
            </div>
            <button type="submit" name="update_book" class="btn"><?php echo t('update_book'); ?></button>
        </form>
    </div>
</div>

<?php
$conn->close();
include_once 'includes/footer.php';
?>