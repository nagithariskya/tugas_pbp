<?php
// --- KONFIGURASI DATABASE ---
$host   = "localhost";
$user   = "root";
$pass   = "";
$db     = "db_mahasiswa";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// --- PROSES TAMBAH DATA ---
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $kegiatan = $_POST['kegiatan'];

    $query = "INSERT INTO users (nama, kegiatan) VALUES ('$nama', '$kegiatan')";
    mysqli_query($koneksi, $query);
    
    // Refresh halaman agar data baru muncul
    header("Location: Tugas5.php");
}

// --- PROSES HAPUS DATA ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM users WHERE id=$id");
    header("Location: Tugas5.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Web Database Sederhana</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        .container { background: white; padding: 20px; border-radius: 8px; max-width: 600px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #eee; }
        .btn-hapus { color: red; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>Daftar Kegiatan</h2>

    <form action="" method="POST">
        <input type="text" name="nama" placeholder="Nama Anda" required>
        <input type="text" name="kegiatan" placeholder="Kegiatan" required>
        <button type="submit" name="submit">Simpan</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Kegiatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $ambil_data = mysqli_query($koneksi, "SELECT * FROM users ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($ambil_data)) {
                echo "<tr>
                        <td>{$row['nama']}</td>
                        <td>{$row['kegiatan']}</td>
                        <td><a href='index.php?hapus={$row['id']}' class='btn-hapus'>Hapus</a></td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>