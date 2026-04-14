<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Data Siswa</title></head>
<body>
    <h2>Data Siswa</h2>
    <a href="tambah.php">+ Tambah Siswa Baru</a><br><br>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th><th>Nama</th><th>Kelas</th><th>NIS</th><th>Alamat</th><th>Aksi</th>
        </tr>
        <?php
        $query = mysqli_query($conn, "SELECT * FROM siswa");
        while($row = mysqli_fetch_assoc($query)) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nama']}</td>
                <td>{$row['kelas']}</td>
                <td>{$row['nis']}</td>
                <td>{$row['alamat']}</td>
                <td>
                    <a href='edit.php?id={$row['id']}'>Edit</a> | 
                    <a href='hapus.php?id={$row['id']}' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>