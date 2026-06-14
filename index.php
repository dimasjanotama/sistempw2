<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    $nama = $_SESSION['nama'];
    $userID = $_SESSION['userID'];
    exit;
}
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Dashboard User</title>
</head>
<body class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
    <h2>Hai <strong><?php echo $_SESSION['nama']; $userID = $_SESSION['userID']; ?></strong>, Ini Adalah Daftar Buku Yang Sedang Kamu Pinjam</h2>
    <!-- <h2>session userID = <?php echo $_SESSION['userID']; ?></h2>
    <h2>variabel userID = <?php echo $userID; ?></h2> -->
    <a href="tambah.php" class="btn btn-primary mb-3">Tambah Buku Yang Sedang Dipinjam</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th><th>Judul</th><th>Penulis</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = mysqli_query($conn, "SELECT * FROM buku WHERE userID = $userID");
            while ($row = mysqli_fetch_assoc($query)) {
                echo "<tr>
                    <td>{$row['bookID']}</td>
                    <td>{$row['judul']}</td>
                    <td>{$row['penulis']}</td>
                    <td>
                        <a href='edit.php?id={$row['bookID']}' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='hapus.php?id={$row['bookID']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin?\")'>Hapus</a>
                    </td>
                </tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>