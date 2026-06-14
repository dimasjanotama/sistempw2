<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM buku WHERE bookID=$id");
$d = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $userID = $_SESSION['userID'];
    mysqli_query($conn, "UPDATE buku SET judul='$judul', penulis='$penulis', userID='$userID' WHERE bookID=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-5">
    <form method="POST" class="w-50">
        <h3>Edit Buku</h3>
        <input type="hidden" name="id" value="<?php echo $d['bookID']; ?>">
        <div class="mb-3"><input type="text" name="judul" class="form-control" value="<?php echo $d['judul']; ?>" required></div>
        <div class="mb-3"><input type="text" name="penulis" class="form-control" value="<?php echo $d['penulis']; ?>" required></div>
        <button type="submit" name="update" class="btn btn-primary">Update</button>
    </form>
</body>
</html>