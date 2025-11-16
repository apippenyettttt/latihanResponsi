<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$id = intval($_GET['id']);
$d = $mysqli->query("SELECT * FROM film WHERE id_film=$id")->fetch_assoc();

if (!$d) { header("Location: index.php"); exit; }

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']);
    $sutradara = trim($_POST['sutradara']);
    $harga = intval($_POST['harga']);

    if ($judul === '' || $sutradara === '' || $harga <= 0) {
        $msg = "Isi semua data dengan benar!";
    } else {
        $stmt = $mysqli->prepare("UPDATE film SET judul_film=?, sutradara=?, harga_tiket=? WHERE id_film=?");
        $stmt->bind_param('ssii',$judul,$sutradara,$harga,$id);
        $stmt->execute();
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Film</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow-sm">
                <div class="card-body">

                    <h3 class="text-center mb-4">Edit Film</h3>

                    <?php if (!empty($msg)): ?>
                        <div class="alert alert-danger text-center"><?= $msg ?></div>
                    <?php endif; ?>

                    <form method="post">

                        <div class="mb-3">
                            <label class="form-label">ID Film</label>
                            <input type="text" class="form-control" value="<?= $d['id_film'] ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Judul Film</label>
                            <input type="text" name="judul" class="form-control" value="<?= $d['judul_film'] ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sutradara</label>
                            <input type="text" name="sutradara" class="form-control" value="<?= $d['sutradara'] ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga Tiket</label>
                            <input type="number" name="harga" class="form-control" value="<?= $d['harga_tiket'] ?>">
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Perbarui</button>
                            <a href="index.php" class="btn btn-secondary">Kembali</a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
