<?php
$conn = new mysqli("localhost", "root", "", "db_rfid");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $conn->query("DELETE FROM users WHERE id=$id");
    $conn->query("ALTER TABLE users AUTO_INCREMENT = 1");
}

header("Location: index.php?delete_success=1");
exit;
