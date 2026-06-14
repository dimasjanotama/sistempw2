<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $userID = $_POST['userID'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE userID = '$userID' AND password = '$password'");
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        $_SESSION['login'] = true;
        $_SESSION['userID'] = $user['userID'];
        $_SESSION['nama'] = $user['nama'];
        if ($user['userID'] == 1) {
            header("Location: dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Login</title>
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center mt-5">
        <form method="POST" class="card p-4 shadow w-25">
            <h3 class="text-center">Sistem Perpustakaan PW 2</h3>
            <h3 class="text-center mt-5">Login</h3>
            <?php if(isset($error)) echo "<p class='text-danger'>User ID atau Password salah</p>"; ?>
            <div class="mb-3"><input type="text" name="userID" class="form-control" placeholder="User ID" required></div>
            <div class="mb-3"><input type="text" name="password" class="form-control" placeholder="Password" required></div>
            <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
            <a href="register.php" class="btn btn-outline-secondary mt-3">Belum punya akun? Registrasi</a>
        </form>
    </div>
</body>
</html>