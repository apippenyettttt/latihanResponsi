<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$films = $mysqli->query("SELECT * FROM film ORDER BY id_film ASC");
$total = $mysqli->query("SELECT SUM(harga_tiket) AS total FROM film")->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manajemen Film Bioskop</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

<nav class="navbar navbar-dark bg-dark rounded-top px-3">
    <div class="container-fluid flex-column align-items-start py-2">
        
        <span class="navbar-brand mb-1 h5">Manajemen Film Bioskop</span>
        
        <small class="text-white">
            Selamat datang, <?= $_SESSION['nama_lengkap'] ?> |
            <a href="logout.php" class="text-white text-decoration-underline">Logout</a>
        </small>

    </div>
</nav>


    <div class="bg-white p-3 shadow-sm rounded-bottom">

        <div class="d-flex justify-content-end mb-3">
            <a href="tambah.php" class="btn btn-success btn-sm">Tambah Film</a>
        </div>

        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>Judul Film</th>
                    <th>Sutradara</th>
                    <th style="width: 150px;">Harga Tiket</th>
                    <th style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($d = $films->fetch_assoc()): ?>
                <tr>
                    <td><?= $d['id_film'] ?></td>
                    <td><?= $d['judul_film'] ?></td>
                    <td><?= $d['sutradara'] ?></td>
                    <td>Rp <?= number_format($d['harga_tiket'], 0, ',', '.') ?></td>
                    <td>
                        <a href="edit.php?id=<?= $d['id_film'] ?>" class="text-decoration-none">Edit</a>
                        |
                        <a href="hapus.php?id=<?= $d['id_film'] ?>" class="text-danger text-decoration-none"
                           onclick="return confirm('Hapus film ini?');">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>

                <tr class="fw-bold bg-light">
                    <td colspan="3" class="text-start">Total Harga Tiket</td>
                    <td colspan="2">Rp <?= number_format($total, 0, ',', '.') ?></td>
                </tr>
            </tbody>
        </table>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
