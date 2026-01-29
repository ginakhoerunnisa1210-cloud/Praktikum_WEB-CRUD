<?php
require 'koneksi.php';
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit();
}

// Hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM mata_kuliah WHERE id=$id");
    header('Location: dashboard.php');
}

// Ambil data
$data = mysqli_query($conn, "SELECT * FROM mata_kuliah ORDER BY id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .header { background: blue; color: white; padding: 10px; display: flex; justify-content: space-between; }
        .logout { background: red; color: white; padding: 5px 10px; text-decoration: none; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #f2f2f2; }
        .btn { padding: 5px 10px; color: white; text-decoration: none; border-radius: 3px; }
        .edit { background: orange; }
        .hapus { background: red; }
        .tambah { background: green; padding: 10px; display: inline-block; margin: 10px 0; }
        .form { background: #f9f9f9; padding: 20px; margin: 20px 0; }
        input { padding: 5px; margin: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Daftar Mata Kuliah</h2>
        <div>
            <span>Welcome, <?php echo $_SESSION['username']; ?> | </span>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>

    <!-- Form Tambah Data -->
    <div class="form">
        <h3>Tambah Mata Kuliah</h3>
        <form method="POST" action="tambah_mk.php">
            <input type="text" name="kode_mk" placeholder="Kode MK" required>
            <input type="text" name="nama_mk" placeholder="Nama Mata Kuliah" required>
            <input type="number" name="sks" placeholder="SKS" required>
            <input type="number" name="semester" placeholder="Semester" required>
            <input type="submit" value="Simpan" style="background: blue; color: white; padding: 5px 15px;">
        </form>
    </div>

    <!-- Tabel Data -->
    <table>
        <tr>
            <th>No</th>
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Semester</th>
            <th>Aksi</th>
        </tr>
        <?php $no=1; while($row = mysqli_fetch_array($data)) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['kode_mk']; ?></td>
            <td><?php echo $row['nama_mk']; ?></td>
            <td><?php echo $row['sks']; ?> SKS</td>
            <td>Semester <?php echo $row['semester']; ?></td>
            <td>
                <a href="edit_mk.php?id=<?php echo $row['id']; ?>" class="btn edit">Edit</a>
                <a href="dashboard.php?hapus=<?php echo $row['id']; ?>" 
                   class="btn hapus" 
                   onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>