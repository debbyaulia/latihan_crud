<?php include 'koneksi.php';
if(isset($_POST['submit'])) {
    $nama = $_POST['nama']; $kelas = $_POST['kelas'];
    $nis = $_POST['nis']; $alamat = $_POST['alamat'];
    mysqli_query($conn, "INSERT INTO siswa (nama, kelas, nis, alamat) VALUES ('$nama', '$kelas', '$nis', '$alamat')");
    header("Location: index.php");
}
?>
<form method="POST">
    Nama: <input type="text" name="nama" required><br>
    Kelas: <input type="text" name="kelas" required><br>
    NIS: <input type="text" name="nis" required><br>
    Alamat: <input type="text" name="alamat" required><br>
    <button type="submit" name="submit">Simpan</button>
</form>