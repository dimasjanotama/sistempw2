<?php
$conn = mysqli_connect("localhost", "root", "", "sistempw2");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>