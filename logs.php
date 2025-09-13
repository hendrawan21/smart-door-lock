<?php
include 'koneksi.php';

// Ambil 20 data log terakhir, urutkan dari terbaru
$res = $conn->query("SELECT * FROM logs ORDER BY id DESC LIMIT 20");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Log Akses RFID</title>
</head>
<!-- <style>
    table {
        border-collapse: collapse;
        width: 80%;
    }

    th,
    td {
        border: 1px solid #999;
        padding: 8px;
        text-align: left;
    }

    th {
        background: #eee;
    }

    .blocked {
        color: red;
    }

    .ok {
        color: green;
    }
</style> -->

<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Log Akses
                            <a href="index.php" class="btn btn-danger float-end">BACK</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-stripped">
                            <thead class="table-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Tag UID</th>
                                    <th>Nama</th>
                                    <th>Waktu Akses</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <?php
                            $no = 1;
                            while ($row = $res->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['tag_uid']) ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['tgl'] . ' ' . $row['jam']) ?></td>
                                    <td class="<?= ($row['keterangan'] == 'Terblok' || $row['keterangan'] == 'ID Dimatikan') ? 'blocked' : 'ok' ?>">
                                        <?= htmlspecialchars($row['keterangan']) ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>