<?php
ob_start();
session_start();

if (!isset($_SESSION['admin'])) {
    exit;
}

include "../config/database.php";

require_once __DIR__ . '/dompdf/autoload.inc.php';
use Dompdf\Dompdf;

$data = mysqli_query($conn, "SELECT * FROM pendaftaran_kursus ORDER BY id DESC");

$html = '
<!DOCTYPE html>
<html>
<head>
<style>
body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
table { border-collapse: collapse; width: 100%; }
th, td { border: 1px solid #000; padding: 5px; }
th { background: #eee; }
</style>
</head>
<body>

<h3 style="text-align:center;">Data Peserta Kursus</h3>

<table>
<thead>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Email</th>
    <th>JK</th>
    <th>Alamat</th>
    <th>No HP</th>
    <th>Kursus</th>
    <th>Tgl Daftar</th>
</tr>
</thead>
<tbody>';

$no = 1;
while ($p = mysqli_fetch_assoc($data)) {
    $html .= "
    <tr>
        <td>{$no}</td>
        <td>{$p['nama']}</td>
        <td>{$p['email']}</td>
        <td>{$p['jenis_kelamin']}</td>
        <td>{$p['alamat']}</td>
        <td>{$p['no_hp']}</td>
        <td>{$p['kursus']}</td>
        <td>".date('d-m-Y', strtotime($p['created_at']))."</td>
    </tr>";
    $no++;
}

$html .= '
</tbody>
</table>

</body>
</html>';

$pdf = new Dompdf();
$pdf->loadHtml($html);
$pdf->setPaper('A4', 'landscape');
$pdf->render();

ob_end_clean();
$pdf->stream("Data_Peserta_Kursus.pdf", ["Attachment" => true]);
