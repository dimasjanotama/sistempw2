<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM users WHERE userID=$id");
$d = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $userID = $_POST['userID'];
    $nama = $_POST['nama'];
    $password = $_POST['password'];
    mysqli_query($conn, "UPDATE users SET userID='$userID', nama='$nama', password='$password' WHERE userID=$id");
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-5">
    <form method="POST" class="w-50">
        <h3>Edit Buku</h3>
        <input type="hidden" name="id" value="<?php echo $d['bookID']; ?>">
        <div class="mb-3"><input type="text" name="userID" class="form-control" value="<?php echo $d['userID']; ?>" required></div>
        <div class="mb-3"><input type="text" name="nama" class="form-control" value="<?php echo $d['nama']; ?>" required></div>
        <div class="mb-3"><input type="text" name="password" class="form-control" value="<?php echo $d['password']; ?>" required></div>
        <button type="submit" name="update" class="btn btn-primary">Update</button>
    </form>
</body>
</html>