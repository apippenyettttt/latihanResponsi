<?php
session_start();
require 'db.php';

$msg='';

if(isset($_GET['registered'])){
    $msg = "Registrasi berhasil. Silahkan login.";
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username']);
    $password = $_POST['password']; 

    $stmt = $mysqli->prepare("SELECT id_user, password, nama_lengkap FROM users WHERE username = ?");
    $stmt->bind_param('s',$username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 0) {
        $msg = "Login gagal";
    } else {
        $stmt->bind_result($id,$dbpass,$nama);
        $stmt->fetch();

        if ($password === $dbpass) {
            $_SESSION['user_id'] = $id;
            $_SESSION['nama_lengkap'] = $nama;
            $_SESSION['username'] = $username;
            header("Location: index.php");
            exit;
        } else {
            $msg = "Login gagal";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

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

                        <h2 class="mb-3">Login</h2>
                             <?php if(isset($_GET['registered'])): ?>
                            <div class="alert alert-success">Registrasi berhasil! Silahkan login.</div>
                            <?php endif; ?>


                        <?php if(!empty($msg)): ?>
                            <div class="alert alert-danger text-center"><?=$msg?></div>
                        <?php endif; ?>

                        <form method="post">

                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Login</button>

                            <div class="mt-3 text-center">
                                Belum punya akun? <a href="register.php">Daftar di sini</a><br>
                                <small class="text-muted">Default: admin / admin123</small>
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
