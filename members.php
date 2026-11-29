<?php
// C:\xampp\htdocs\ResearchProject\lms\members.php

require_once 'config/db_connect.php';
include_once 'includes/header.php';

// Handle Add New Member Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_member'])) {
    $stmt = $conn->prepare("INSERT INTO members (name, email, phone, join_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $join_date);

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $join_date = $_POST['join_date'];

    if ($stmt->execute()) {
        echo "<div class='message success'>New member added successfully!</div>";
    } else {
        echo "<div class='message error'>Error: " . $stmt->error . "</div>";
    }
    $stmt->close();
}
?>

<div class="container">

    <!-- Add New Member Form -->
    <div class="form-container">
        <h2><?php echo t('add_new_member'); ?></h2>
        <form action="members.php" method="post">
            <div class="form-group">
                <label for="name"><?php echo t('member_name'); ?>:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email"><?php echo t('email'); ?>:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone"><?php echo t('phone'); ?>:</label>
                <input type="text" id="phone" name="phone">
            </div>
            <div class="form-group">
                <label for="join_date"><?php echo t('join_date'); ?>:</label>
                <input type="date" id="join_date" name="join_date" required>
            </div>
            <button type="submit" name="add_member" class="btn"><?php echo t('add_member'); ?></button>
        </form>
    </div>

    <!-- Display List of Members -->
    <div class="list-container">
        <h2><?php echo t('manage_members'); ?></h2>
        <table>
            <thead>
                <tr>
                    <th><?php echo t('member_name'); ?></th>
                    <th><?php echo t('email'); ?></th>
                    <th><?php echo t('phone'); ?></th>
                    <th><?php echo t('join_date'); ?></th>
                    <th><?php echo t('actions'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT id, name, email, phone, join_date FROM members ORDER BY id DESC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["phone"]) . "</td>";
                        echo "<td>" . $row["join_date"] . "</td>";
                        echo "<td>";
                        echo "<a href='edit_member.php?id=" . $row["id"] . "' class='btn-action edit'>" . t('edit') . "</a> ";
                        echo "<a href='delete_member.php?id=" . $row["id"] . "' class='btn-action delete' onclick='return confirm(\"" . t('confirm_delete_member') . "\")'>" . t('delete') . "</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>" . t('no_members_found') . "</td></tr>";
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