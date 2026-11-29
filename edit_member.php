<?php
// C:\xampp\htdocs\ResearchProject\lms\edit_member.php

require_once 'config/db_connect.php';
include_once 'includes/header.php';

$member_id = $_GET['id'];
$message = '';

// Handle form submission for updating the member
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_member'])) {
    $stmt = $conn->prepare("UPDATE members SET name = ?, email = ?, phone = ?, join_date = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $name, $email, $phone, $join_date, $id);

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $join_date = $_POST['join_date'];
    $id = $_POST['member_id'];

    if ($stmt->execute()) {
        header("Location: members.php");
        exit();
    } else {
        $message = "<div class='message error'>Error updating record: " . $conn->error . "</div>";
    }
    $stmt->close();
}

// Fetch member data to pre-fill the form
$stmt_select = $conn->prepare("SELECT name, email, phone, join_date FROM members WHERE id = ?");
$stmt_select->bind_param("i", $member_id);
$stmt_select->execute();
$result = $stmt_select->get_result();
$member = $result->fetch_assoc();

if (!$member) {
    echo "Member not found!";
    exit;
}
$stmt_select->close();

?>

<div class="container">
    <div class="card">
        <h2><?php echo t('edit_member'); ?></h2>
        <?php echo $message; ?>
        <form action="edit_member.php?id=<?php echo $member_id; ?>" method="post">
            <input type="hidden" name="member_id" value="<?php echo $member_id; ?>">

            <div class="form-group">
                <label for="name"><?php echo t('member_name'); ?>:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($member['name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email"><?php echo t('email'); ?>:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($member['email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="phone"><?php echo t('phone'); ?>:</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($member['phone']); ?>">
            </div>
            <div class="form-group">
                <label for="join_date"><?php echo t('join_date'); ?>:</label>
                <input type="date" id="join_date" name="join_date" value="<?php echo $member['join_date']; ?>" required>
            </div>
            <button type="submit" name="update_member" class="btn"><?php echo t('update_member'); ?></button>
        </form>
    </div>
</div>

<?php
$conn->close();
include_once 'includes/footer.php';
?>