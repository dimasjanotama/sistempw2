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
    <title>Dashboard Admin</title>
</head>
<body class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
    <h2>Hai <strong><?php echo $_SESSION['nama']; $userID = $_SESSION['userID']; ?></strong>, Berikut Data Semua User Peminjam Buku Perpustakaan</h2>
    <a href="tambahuser.php" class="btn btn-primary mb-3">Tambah User</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>userID</th><th>Nama</th><th>Password</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = mysqli_query($conn, "SELECT * FROM users WHERE NOT userID = 1");
            while ($row = mysqli_fetch_assoc($query)) {
                echo "<tr>
                    <td>{$row['userID']}</td>
                    <td>{$row['nama']}</td>
                    <td>{$row['password']}</td>
                    <td>
                        <a href='edituser.php?id={$row['userID']}' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='hapususer.php?id={$row['userID']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin?\")'>Hapus</a>
                    </td>
                </tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>