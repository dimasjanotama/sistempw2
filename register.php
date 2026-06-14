<?php
include 'koneksi.php';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Registrasi</title>
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center mt-5">
        <form method="POST" class="card p-4 shadow w-25">
            <h3 class="text-center">Sistem Perpustakaan PW 2</h3>
            <h3 class="text-center mt-5">Registrasi</h3>
            <div class="mb-3"><input type="text" name="userID" class="form-control" placeholder="User ID" required></div>
            <div class="mb-3"><input type="text" name="password" class="form-control" placeholder="Password" required></div>
            <button type="submit" name="registrasi" class="btn btn-primary w-100">Daftar</button>
            <a href="login.php" class="btn btn-outline-secondary mt-3">Sudah punya akun? Login Disini</a>
        </form>
    </div>
</body>
</html>