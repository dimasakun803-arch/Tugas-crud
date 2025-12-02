<?php
require_once __DIR__ . '/class/Utility.php';
?>

<!DOCTYPE html>
<html>
<head>
  <title>Tambah Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .card-simple {
      border-radius: 10px;
      padding: 25px;
      border: 1px solid #ddd;
      background: #fff;
    }
    body {
      background: #f8f9fa;
    }
  </style>
</head>

<body class="container py-4">

  <h3 class="mb-4 fw-bold"> + Tambah Mahasiswa</h3>
  <?php Utility::showFlash(); ?>

  <div class="card-simple">
    <form action="save.php" method="post" enctype="multipart/form-data" class="row g-3">

      <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">NIM</label>
        <input type="number" name="NIM" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Prodi</label>
        <input type="text" name="prodi" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Angkatan</label>
        <input type="number" name="angkatan" class="form-control" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
          <option value="available">Active</option>
          <option value="unavailable">UnActive</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Foto</label>
        <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png" required>
      </div>

      <div class="col-12 mt-3">
        <button type="submit" class="btn btn-dark px-4">Simpan</button>
        <a href="mhs.php" class="btn btn-outline-secondary px-4">Batal</a>
      </div>

    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
