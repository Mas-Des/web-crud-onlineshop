<?php
include "includes/auth.php";
include "../config/database.php";

/* ================= SEARCH ================= */
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where  = '';

if ($search !== '') {
    $safe = mysqli_real_escape_string($conn, $search);
    $where = "WHERE nama LIKE '%$safe%' OR email LIKE '%$safe%'";
}

/* ================= PAGINATION ================= */
$limit = 10;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page  = ($page < 1) ? 1 : $page;

$offset = ($page - 1) * $limit;

/* total data */
$totalQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM pendaftaran_kursus $where"
);
$totalData = mysqli_fetch_assoc($totalQuery)['total'];
$totalPage = ceil($totalData / $limit);

/* ambil data */
$data = mysqli_query(
    $conn,
    "SELECT * FROM pendaftaran_kursus
     $where
     ORDER BY id DESC
     LIMIT $limit OFFSET $offset"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peserta Kursus</title>

    <!-- CSS ADMIN -->
    <link rel="stylesheet" href="assets/css/peserta.css">
</head>
<body>

<div class="admin-page">

    <!-- ================= HEADER ================= -->
    <a href="dashboard.php" class="back-btn">← Kembali</a>
    
    <div class="page-header">
        <h2>Data Peserta Kursus</h2>
    </div>

    <!-- ================= SEARCH ================= -->
    <form method="GET" class="search-form">
        <input type="text"
               name="search"
               placeholder="Cari nama atau email..."
               value="<?= htmlspecialchars($search) ?>">

        <button type="submit" class="action-btn action-edit">
            Cari
        </button>

        <?php if ($search !== ''): ?>
            <a href="peserta.php" class="reset-link">Reset</a>
        <?php endif; ?>
    </form>

    <!-- ================= EXPORT ================= -->
    <div class="export-bar">
        <a href="export_excel.php" class="action-btn action-edit">
            Export Excel
        </a>
        <a href="export_pdf.php" class="action-btn action-delete">
            Export PDF
        </a>
    </div>

    <!-- ================= TABLE ================= -->
    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th>No HP</th>
                <th>Kursus</th>
                <th>Tgl Daftar</th>
                <th>Aksi</th>
            </tr>
            </thead>

            <tbody>
            <?php
            $no = $offset + 1;
            while ($p = mysqli_fetch_assoc($data)):
            ?>
                <tr>
                    <td data-label="No"><?= $no++ ?></td>
                    <td data-label="Nama"><?= $p['nama'] ?></td>
                    <td data-label="Email"><?= $p['email'] ?></td>
                    <td data-label="JK"><?= $p['jenis_kelamin'] ?></td>
                    <td data-label="Alamat"><?= $p['alamat'] ?></td>
                    <td data-label="No HP"><?= $p['no_hp'] ?></td>
                    <td data-label="Kursus"><?= $p['kursus'] ?></td>
                    <td data-label="Tgl"><?= $p['created_at'] ?></td>
                    <td data-label="Aksi">
                        <a href="edit_peserta.php?id=<?= $p['id'] ?>"
                           class="action-btn action-edit">
                            Edit
                        </a>

                        <a href="../process/hapus_peserta.php?id=<?= $p['id'] ?>"
                           class="action-btn action-delete"
                           onclick="return confirm('Hapus data peserta ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>

            <?php if ($totalData == 0): ?>
                <tr>
                    <td colspan="9" class="empty-row">
                        Data tidak ditemukan
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- ================= PAGINATION ================= -->
    <?php if ($totalPage > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>">
                    « Prev
                </a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPage; $i++): ?>
                <?php if ($i == $page): ?>
                    <span class="active"><?= $i ?></span>
                <?php else: ?>
                    <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>">
                        <?= $i ?>
                    </a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $totalPage): ?>
                <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>">
                    Next »
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
