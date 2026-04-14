<?php include 'koneksi.php';
$id = $_GET['id'];
if(isset($_POST['update'])) {
    $nama = $_POST['nama']; $kelas = $_POST['kelas'];
    $nis = $_POST['nis']; $alamat = $_POST['alamat'];
    mysqli_query($conn, "UPDATE siswa SET nama='$nama', kelas='$kelas', nis='$nis', alamat='$alamat' WHERE id=$id");
    header("Location: index.php");
}
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE id=$id"));
?>
<form method="POST">
    Nama: <input type="text" name="nama" value="<?=$data['nama']?>" required><br>
    Kelas: <input type="text" name="kelas" value="<?=$data['kelas']?>" required><br>
    NIS: <input type="text" name="nis" value="<?=$data['nis']?>" required><br>
    Alamat: <input type="text" name="alamat" value="<?=$data['alamat']?>" required><br>
    <button type="submit" name="update">Update</button>
</form>