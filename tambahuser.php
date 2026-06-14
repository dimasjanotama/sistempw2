<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $userID = $_POST['userID'];
    $nama = $_POST['nama'];
    $password = $_POST['password'];
    mysqli_query($conn, "INSERT INTO users (userID, nama, password) VALUES ('$userID', '$nama', '$password')");
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-5">
    <form method="POST" class="w-50">
        <h3>Tambah Buku</h3>
        <div class="mb-3"><input type="text" name="userID" class="form-control" placeholder="userID" required></div>
        <div class="mb-3"><input type="text" name="nama" class="form-control" placeholder="nama" required></div>
        <div class="mb-3"><input type="text" name="password" class="form-control" placeholder="password" required></div>
        <button type="submit" name="submit" class="btn btn-success">Simpan</button>
    </form>
</body>
</html>