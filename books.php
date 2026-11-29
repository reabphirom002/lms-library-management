<?php
// C:\xampp\htdocs\ResearchProject\lms\books.php (Updated)

// Include core functions which also starts the session and loads language
require_once 'core/functions.php';
require_once 'config/db_connect.php';

// Handle Add New Book Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_book'])) {
    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO books (title, author, isbn, quantity, available_quantity) VALUES (?, ?, ?, ?, ?)");

    // Bind parameters (s = string, i = integer)
    $stmt->bind_param("ssiii", $title, $author, $isbn, $quantity, $available_quantity);

    // Set parameters from the form
    $title = $_POST['title'];
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];
    $quantity = $_POST['quantity'];
    $available_quantity = $_POST['quantity']; // When adding a new book, available quantity is the same as total quantity

    if ($stmt->execute()) {
        $_SESSION['message'] = t('book_added_success');
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = t('book_added_error') . ": " . $stmt->error;
        $_SESSION['message_type'] = "error";
    }
    $stmt->close();

    // Redirect to the same page to prevent form resubmission and display the flash message
    header("Location: books.php");
    exit();
}

// Include the header, which now contains the opening <body> and <div class="container">
include_once 'includes/header.php';

?>

<!-- The main content starts here, already inside the container from header.php -->

<!-- Add New Book Form -->
<div class="card">
    <h2><?php echo t('add_new_book'); ?></h2>
    <form action="books.php" method="post">
        <div class="form-group">
            <label for="title"><?php echo t('book_title'); ?>:</label>
            <input type="text" id="title" name="title" required>
        </div>
        <div class="form-group">
            <label for="author"><?php echo t('author'); ?>:</label>
            <input type="text" id="author" name="author" required>
        </div>
        <div class="form-group">
            <label for="isbn"><?php echo t('isbn'); ?>:</label>
            <input type="text" id="isbn" name="isbn">
        </div>
        <div class="form-group">
            <label for="quantity"><?php echo t('quantity'); ?>:</label>
            <input type="number" id="quantity" name="quantity" required min="1">
        </div>
        <button type="submit" name="add_book" class="btn"><?php echo t('add_book'); ?></button>
    </form>
</div>

<!-- Display List of Books -->
<div class="list-container">
    <h2><?php echo t('manage_books'); ?></h2>
    <table>
        <thead>
            <tr>
                <th><?php echo t('book_title'); ?></th>
                <th><?php echo t('author'); ?></th>
                <th><?php echo t('isbn'); ?></th>
                <th><?php echo t('quantity'); ?></th>
                <th><?php echo t('available'); ?></th>
                <th><?php echo t('actions'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT id, title, author, isbn, quantity, available_quantity FROM books ORDER BY id DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data of each row
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row["title"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["author"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["isbn"]) . "</td>";
                    echo "<td>" . $row["quantity"] . "</td>";
                    echo "<td>" . $row["available_quantity"] . "</td>";
                    echo "<td>";
                    echo "<a href='edit_book.php?id=" . $row["id"] . "' class='btn-action edit'>" . t('edit') . "</a> ";
                    echo "<a href='delete_book.php?id=" . $row["id"] . "' class='btn-action delete' onclick='return confirm(\"" . t('confirm_delete') . "\")'>" . t('delete') . "</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>" . t('no_books_found') . "</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php
$conn->close();
// Include the footer, which now contains the closing </div> for container and </body>
include_once 'includes/footer.php';
?>