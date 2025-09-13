<?php
include 'koneksi.php';
$pin = $_GET['pin'] ?? '';
$kode = $_GET['kode'] ?? '';
$tgl = date('Y-m-d');
$jam = date('H:i:s');

$res = $conn->query("SELECT * FROM users WHERE tag_uid='$pin'");
if ($res->num_rows > 0) {
    $conn->query("INSERT INTO logs (tag_uid, kode_reader, tgl, jam) VALUES ('$pin', '$kode', '$tgl', '$jam')");
    echo "[\"$pin\"]";
} else {
    echo "noid";
}
