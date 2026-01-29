<?php
require 'koneksi.php';
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_mk = $_POST['kode_mk'];
    $nama_mk = $_POST['nama_mk'];
    $sks = $_POST['sks'];
    $semester = $_POST['semester'];
    
    $sql = "INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, semester) 
            VALUES ('$kode_mk', '$nama_mk', '$sks', '$semester')";
    
    if (mysqli_query($conn, $sql)) {
        header('Location: dashboard.php');
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>