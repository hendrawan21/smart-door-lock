<?php
include 'koneksi.php';
$res = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>RFID System</title>
    <style>
        body {
            background-color: #e9ecef;
        }

        .card {
            border-radius: 0.5rem;
        }

        .table {
            border-radius: 0.5rem;
            overflow: hidden;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .table thead {
            background-color: #007bff;
            color: #fff;
        }

        .badge-active {
            background-color: #28a745;
            color: white;
        }

        .badge-blocked {
            background-color: #dc3545;
            color: white;
        }

        .btn-outline-primary,
        .btn-success {
            transition: background-color 0.3s, color 0.3s;
        }

        .btn-outline-primary:hover,
        .btn-success:hover {
            background-color: #007bff;
            color: white;
        }

        .mt-4 {
            margin-top: 2rem !important;
        }
    </style>
</head>

<body>
    <div class="container mt-4">
        <div class="col-md-12">
            <div class="card shadow-sm ">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-id-card-alt me-2"></i> >Data RFID</h4>
                        <a href="tambah.php" class="btn btn-success">+ Tambah Baru</a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (isset($_GET['delete_success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-1"></i> Data berhasil dihapus.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <table class="table table-bordered table-striped table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Tag UID</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $res->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['tag_uid']) ?></td>
                                    <td>
                                        <?php if ($row['is_blocked']): ?>
                                            <span class="badge bg-danger rounded-pill px-3">Blocked</span>
                                        <?php else: ?>
                                            <span class="badge bg-success rounded-pill px-3">Active</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning me-1 mb-1">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger mb-1">
                                            <i class="fas fa-trash-alt"></i> Hapus
                                        </a>

                                        <a href="blokir.php?id=<?= $row['id'] ?>&set=<?= $row['is_blocked'] ? '0' : '1' ?>" class="btn btn-sm btn-secondary mb-1">
                                            <i class="fas fa-user-lock"></i> <?= $row['is_blocked'] ? 'Unblock' : 'Block' ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <div class="mt-2">
                        <a href="logs.php" class="btn btn-outline-primary">📑 Lihat Akses</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap JS Bundle (optional for dropdowns etc.) -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </div>
</body>

</html>