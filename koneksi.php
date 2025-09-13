<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "db_rfid";
date_default_timezone_set('Asia/Makassar');

$conn = new mysqli($host, $user, $pass, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: ");
}
