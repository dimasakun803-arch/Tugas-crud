<?php
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Utility.php';

$db = new Database();
$pdo = $db->pdo;

// ambil data mahasiswa
$stmt = $pdo->query("SELECT * FROM mahasiswa ORDER BY id DESC");
$mahasiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Daftar Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #f7f7f7;
    }
    .table thead {
      background: #0d6efd;
      color: white;
    }
    .container-box {
      background: white;
      padding: 20px;
      border-radius: 8px;
      border: 1px solid #ddd;
    }
  </style>
</head>
<body class="container py-4">

  <?php Utility::showFlash(); ?>

  <div class="container-box mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="m-0">Daftar Mahasiswa</h3>
      <a href="create.php" class="btn btn-primary btn-sm">+ Tambah</a>
    </div>

    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Nama</th>
          <th>NIM</th>
          <th>Prodi</th>
          <th>Angkatan</th>
          <th>Foto</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($mahasiswa as $mhs): ?>
        <tr>
          <td><?= $mhs['nama'] ?></td>
          <td><?= htmlspecialchars($mhs['NIM']) ?></td>
          <td><?= $mhs['prodi'] ?></td>
          <td><?= htmlspecialchars($mhs['angkatan']) ?></td>
          <td>
            <?php if ($mhs['foto']): ?>
              <img src="<?= $mhs['foto'] ?>" width="60" class="img-thumbnail">
            <?php else: ?>
              <span class="text-muted">Tidak ada</span>
            <?php endif; ?>
          </td>
          <td>
            <span class="badge bg-<?= $mhs['status']=='available'?'success':'secondary' ?>">
              <?= $mhs['status'] ?>
            </span>
          </td>
          <td>
            <a href="edit.php?id=<?= $mhs['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="delete.php?id=<?= $mhs['id'] ?>" class="btn btn-danger btn-sm"
               onclick="return confirm('Hapus data ini?')">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</body>
</html>
