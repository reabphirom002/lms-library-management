<?php
// C:\xampp\htdocs\ResearchProject\lms\delete_member.php

require_once 'config/db_connect.php';

if (isset($_GET['id'])) {
    $member_id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM members WHERE id = ?");
    $stmt->bind_param("i", $member_id);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: members.php");
    exit();
} else {
    header("Location: members.php");
    exit();
}
