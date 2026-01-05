<?php
include "includes/auth.php";
include "../config/database.php";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=data_peserta_kursus.xls");

$data = mysqli_query($conn, "SELECT * FROM pendaftaran_kursus ORDER BY id DESC");
?>

<table border="1">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Jenis Kelamin</th>
        <th>Alamat</th>
        <th>No HP</th>
        <th>Kursus</th>
        <th>Tanggal Daftar</th>
    </tr>

<?php $no=1; while($p=mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $p['nama'] ?></td>
    <td><?= $p['email'] ?></td>
    <td><?= $p['jenis_kelamin'] ?></td>
    <td><?= $p['alamat'] ?></td>
    <td><?= $p['no_hp'] ?></td>
    <td><?= $p['kursus'] ?></td>
    <td><?= date('d-m-Y', strtotime($p['created_at'])) ?></td>
</tr>
<?php endwhile; ?>
</table>
