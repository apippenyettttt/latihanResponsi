<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require 'db.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama_lengkap'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nama === '' || $username === '' || $password === '' || $konfirmasi === '') {
        $msg = "Semua kolom wajib diisi!";
    }
    elseif ($password !== $konfirmasi) {
        $msg = "Konfirmasi password tidak sama!";
    } else {
        $stmt = $mysqli->prepare("SELECT id_user FROM users WHERE username = ?");
        if (!$stmt) {
            $msg = "Error DB: " . $mysqli->error;
        } else {
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $msg = "Username sudah dipakai!";
            } else {
                $ins = $mysqli->prepare("INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)");
                if (!$ins) {
                    $msg = "Error DB: " . $mysqli->error;
                } else {
                    $ins->bind_param('sss', $username, $password, $nama);
                    if ($ins->execute()) {
                        header("Location: login.php?registered=1");
                        exit();
                    } else {
                        $msg = "Gagal registrasi: " . $ins->error;
                    }
                }
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm p-4">
                <div class="row">

                    <div class="col-md-5 text-center">
                        <img src="film.jpg" class="img-fluid" alt="Film">
                    </div>

                    <div class="col-md-7">

                        <h3 class="mb-0 fw-bold text-black">Register</h3>
                        <small class="text-muted">isi seluruh data dengan benar</small>

                        <hr>

                        <?php if(!empty($msg)): ?>
                            <div class="alert alert-danger text-center"><?=$msg?></div>
                        <?php endif; ?>

                        <form method="post">

                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Konfirmasi Password</label>
                                <input type="password" name="konfirmasi" class="form-control">
                            </div>

                            

                            <button type="submit" class="btn btn-primary w-100">Daftar</button>

                            <div class="mt-3 text-center">
                                Sudah punya akun? <a href="login.php">Login di sini</a>
                            </div>

                        </form>

                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
