<?php
include 'koneksi.php';

$success = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = trim($_POST['nama']);
  $tag = trim($_POST['tag_uid']);

  if (empty($nama) || empty($tag)) {
    $error = "Nama dan UID tidak boleh kosong!";
  } else {
    // Cek apakah UID sudah ada
    $cek = $conn->query("SELECT * FROM users WHERE tag_uid = '$tag'");
    if ($cek->num_rows > 0) {
      $error = "Tag UID sudah terdaftar!";
    } else {
      $simpan = $conn->query("INSERT INTO users (nama, tag_uid) VALUES ('$nama', '$tag')");
      if ($simpan) {
        $success = "Data berhasil disimpan!";
      } else {
        $error = "Gagal menyimpan data.";
      }
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Data RFID</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #e9ecef;
    }

    .card {
      border-radius: 1rem;
    }

    .btn-primary {
      background-color: #007bff;
      border: none;
    }

    .btn-primary:hover {
      background-color: #0056b3;
    }

    .form-label {
      font-weight: 500;
    }
  </style>
</head>

<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-lg border-0">
          <div class="card-header bg-primary text-white rounded-top-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Tambah Data</h5>
            <a href="index.php" class="btn btn-danger btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
          </div>
          <div class="card-body bg-light rounded-bottom-4">
            <?php if ($success): ?>
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-1"></i> <?= $success ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            <?php elseif ($error): ?>
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-1"></i> <?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            <?php endif; ?>

            <form method="post">
              <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama..." required>
              </div>
              <div class="mb-3">
                <label class="form-label">Tag UID</label>
                <input type="text" name="tag_uid" class="form-control" placeholder="Masukkan UID kartu..." required>
              </div>
              <div class="d-grid">
                <button type="submit" name="save_student" class="btn btn-primary">
                  <i class="fas fa-save me-1"></i> Simpan
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>