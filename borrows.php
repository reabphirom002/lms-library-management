<?php
// C:\xampp\htdocs\ResearchProject\lms\borrows.php

require_once 'config/db_connect.php';
include_once 'includes/header.php';

// Handle New Borrow Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['borrow_book'])) {
    $book_id = $_POST['book_id'];
    $member_id = $_POST['member_id'];
    $borrow_date = $_POST['borrow_date'];
    $due_date = $_POST['due_date'];

    // Use a transaction to ensure data integrity
    $conn->begin_transaction();

    try {
        // 1. Insert into borrows table
        $stmt1 = $conn->prepare("INSERT INTO borrows (book_id, member_id, borrow_date, due_date, status) VALUES (?, ?, ?, ?, 'borrowed')");
        $stmt1->bind_param("iiss", $book_id, $member_id, $borrow_date, $due_date);
        $stmt1->execute();

        // 2. Decrement available_quantity in books table
        $stmt2 = $conn->prepare("UPDATE books SET available_quantity = available_quantity - 1 WHERE id = ? AND available_quantity > 0");
        $stmt2->bind_param("i", $book_id);
        $stmt2->execute();

        // If both queries are successful, commit the transaction
        $conn->commit();
        echo "<div class='message success'>Book borrowed successfully!</div>";
    } catch (mysqli_sql_exception $exception) {
        // If any query fails, roll back the transaction
        $conn->rollback();
        echo "<div class='message error'>Failed to borrow book. Please try again.</div>";
    }
}
?>

<div class="container">

    <!-- Borrow New Book Form -->
    <div class="card">
        <h2><?php echo t('borrow_new_book'); ?></h2>
        <form action="borrows.php" method="post">
            <div class="form-group">
                <label for="book_id"><?php echo t('select_book'); ?>:</label>
                <select id="book_id" name="book_id" required>
                    <option value="">-- <?php echo t('select_book'); ?> --</option>
                    <?php
                    // Fetch available books
                    $book_result = $conn->query("SELECT id, title FROM books WHERE available_quantity > 0");
                    while ($book = $book_result->fetch_assoc()) {
                        echo "<option value='" . $book['id'] . "'>" . htmlspecialchars($book['title']) . "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="member_id"><?php echo t('select_member'); ?>:</label>
                <select id="member_id" name="member_id" required>
                    <option value="">-- <?php echo t('select_member'); ?> --</option>
                    <?php
                    // Fetch all members
                    $member_result = $conn->query("SELECT id, name FROM members");
                    while ($member = $member_result->fetch_assoc()) {
                        echo "<option value='" . $member['id'] . "'>" . htmlspecialchars($member['name']) . "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="borrow_date"><?php echo t('borrow_date'); ?>:</label>
                <input type="date" id="borrow_date" name="borrow_date" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="form-group">
                <label for="due_date"><?php echo t('due_date'); ?>:</label>
                <input type="date" id="due_date" name="due_date" required>
            </div>
            <button type="submit" name="borrow_book" class="btn"><?php echo t('borrow_book'); ?></button>
        </form>
    </div>

    <!-- Display Borrowing Records -->
    <div class="list-container">
        <h2><?php echo t('manage_borrows'); ?></h2>
        <table>
            <thead>
                <tr>
                    <th><?php echo t('book_title'); ?></th>
                    <th><?php echo t('member_name'); ?></th>
                    <th><?php echo t('borrow_date'); ?></th>
                    <th><?php echo t('due_date'); ?></th>
                    <th><?php echo t('return_date'); ?></th>
                    <th><?php echo t('status'); ?></th>
                    <th><?php echo t('actions'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Use JOIN to get data from related tables
                $sql = "SELECT 
                            borrows.id,
                            books.title AS book_title,
                            members.name AS member_name,
                            borrows.borrow_date,
                            borrows.due_date,
                            borrows.return_date,
                            borrows.status
                        FROM borrows
                        JOIN books ON borrows.book_id = books.id
                        JOIN members ON borrows.member_id = members.id
                        ORDER BY borrows.id DESC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row["book_title"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["member_name"]) . "</td>";
                        echo "<td>" . $row["borrow_date"] . "</td>";
                        echo "<td>" . $row["due_date"] . "</td>";
                        echo "<td>" . ($row["return_date"] ? $row["return_date"] : 'N/A') . "</td>";
                        echo "<td>" . ($row["status"] == 'borrowed' ? t('borrow_status_borrowed') : t('borrow_status_returned')) . "</td>";
                        echo "<td>";
                        if ($row["status"] == 'borrowed') {
                            echo "<a href='return_book.php?id=" . $row["id"] . "' class='btn-action edit' onclick='return confirm(\"" . t('confirm_return') . "\")'>" . t('action_return') . "</a>";
                        }
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>" . t('no_borrows_found') . "</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$conn->close();
include_once 'includes/footer.php';
?>