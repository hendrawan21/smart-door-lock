<?php
include 'koneksi.php';
$id = $_GET['id'];
$set = $_GET['set']; // 0 atau 1
$conn->query("UPDATE users SET is_blocked=$set WHERE id=$id");
header("Location: index.php");
