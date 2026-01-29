<?php
require 'koneksi.php';
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM mata_kuliah WHERE id=$id");
    header('Location: dashboard.php');
}
?>