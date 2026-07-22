<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM tabel_pengguna WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['id_pengguna'] = $row['id_pengguna'];
        $_SESSION['username']    = $row['username'];
        header("Location: index.php");
        exit;
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .login-container { max-width: 400px; margin-top: 10%; }
        .btn-navy { background-color: #1d3557 !important; color: white !important; }
        .btn-navy:hover { background-color: #112237 !important; }
    </style>
</head>
<body>
<div class="container login-container">
    <div class="card shadow">
        <div class="card-header text-white text-center" style="background-color: #1d3557;">
            <h4 class="mb-0">Sign In</h4>
        </div>
        <div class="card-body p-4">
            <?php if (isset($error)) : ?>
                <div class="alert alert-danger text-center p-2" role="alert">Username atau password salah!</div>
            <?php endif; ?>
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" autocomplete="off" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <button type="submit" name="login" class="btn btn-navy w-100 mt-2">Masuk</button>
            </form>
            <div class="text-center mt-3">
                    <a href="../index.php" class="text-decoration-none small">← Kembali ke Portofolio</a>
                </div>
        </div>
    </div>
</div>
</body>
</html>