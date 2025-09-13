<?php
include 'koneksi.php';

echo "#RFIDLIST\n"; // header penanda valid

$res = $conn->query("SELECT tag_uid FROM users WHERE is_blocked=0");

while ($row = $res->fetch_assoc()) {
    echo $row['tag_uid'] . "\n";
}
