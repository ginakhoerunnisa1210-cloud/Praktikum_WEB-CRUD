<?php
require 'koneksi.php';
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit();
}

// Ambil data berdasarkan ID
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM mata_kuliah WHERE id=$id");
$data = mysqli_fetch_assoc($result);

// Update data
if (isset($_POST['update'])) {
    $kode_mk = $_POST['kode_mk'];
    $nama_mk = $_POST['nama_mk'];
    $sks = $_POST['sks'];
    $semester = $_POST['semester'];
    
    $sql = "UPDATE mata_kuliah SET 
            kode_mk='$kode_mk', 
            nama_mk='$nama_mk', 
            sks='$sks', 
            semester='$semester' 
            WHERE id=$id";
    
    if (mysqli_query($conn, $sql)) {
        header('Location: dashboard.php');
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <style>
        body { font-family: Arial; margin: 50px; }
        .form { width: 400px; padding: 20px; border: 1px solid #ccc; }
        input { width: 100%; padding: 8px; margin: 5px 0; }
        button { background: blue; color: white; padding: 10px; border: none; }
    </style>
</head>
<body>
    <center>
        <div class="form">
            <h2>Edit Mata Kuliah</h2>
            <form method="POST">
                <input type="text" name="kode_mk" value="<?php echo $data['kode_mk']; ?>" required>
                <input type="text" name="nama_mk" value="<?php echo $data['nama_mk']; ?>" required>
                <input type="number" name="sks" value="<?php echo $data['sks']; ?>" required>
                <input type="number" name="semester" value="<?php echo $data['semester']; ?>" required>
                <button type="submit" name="update">Update</button>
                <a href="dashboard.php" style="padding: 10px; background: gray; color: white; text-decoration: none;">Batal</a>
            </form>
        </div>
    </center>
</body>
</html>