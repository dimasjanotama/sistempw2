<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $userID = $_SESSION['userID'];
    mysqli_query($conn, "INSERT INTO buku (judul, penulis, userID) VALUES ('$judul', '$penulis', '$userID')");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-5">
    <form method="POST" class="w-50">
        <h3>Tambah Buku</h3>
        <div class="mb-3"><input type="text" name="judul" class="form-control" placeholder="Judul" required></div>
        <div class="mb-3"><input type="text" name="penulis" class="form-control" placeholder="Penulis" required></div>
        <button type="submit" name="submit" class="btn btn-success">Simpan</button>
    </form>
</body>
</html>