<?php
include 'koneksi.php';

$id   = $_GET['id'] ?? '';
$kode = $_GET['kode'] ?? '';

$tgl = date('Y-m-d');
$jam = date('H:i:s');

$res = $conn->query("SELECT * FROM users WHERE tag_uid='$id'");
if ($res->num_rows > 0) {
    $row  = $res->fetch_assoc();
    $nama = $row['nama']; // Ambil nama setelah dapat $row

    if ($row['is_blocked'] == 1) {
        // Log: status terblok
        $conn->query("INSERT INTO logs (tag_uid, nama, kode_reader, tgl, jam, keterangan)
            VALUES ('$id', '$nama', '$kode', '$tgl', '$jam', 'Terblok')");
        echo "[Terblok]";
    } else {
        // Log: pintu terbuka
        $conn->query("INSERT INTO logs (tag_uid, nama, kode_reader, tgl, jam, keterangan)
            VALUES ('$id', '$nama', '$kode', '$tgl', '$jam', 'Pintu terbuka')");
        echo "[\"$id\"]";
    }
} else {
    echo "[noid]";  // ID tidak ditemukan
}
