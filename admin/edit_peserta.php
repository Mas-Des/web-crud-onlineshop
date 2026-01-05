<?php
include "includes/auth.php";
include "../config/database.php";

$id = $_GET['id'] ?? 0;

$data = mysqli_query($conn,
    "SELECT * FROM pendaftaran_kursus WHERE id=$id"
);

$peserta = mysqli_fetch_assoc($data);

if (!$peserta) {
    echo "Data tidak ditemukan";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Peserta Kursus</title>
    <link rel="stylesheet" href="assets/css/peserta.css">
</head>
<body>

<div class="admin-container">
    <div class="admin-card">

        <!-- HEADER -->
        <div class="card-header">
            <div>
                <a href="peserta.php" class="back-link">← Kembali ke Data Peserta</a>
                <h2>Edit Peserta Kursus</h2>
                <p>Perbarui informasi peserta yang terdaftar</p>
            </div>
        </div>

        <!-- FORM -->
        <form action="../process/update_peserta.php" method="POST" class="form-grid">

            <input type="hidden" name="id" value="<?= $peserta['id'] ?>">

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama"
                       value="<?= htmlspecialchars($peserta['nama']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       value="<?= htmlspecialchars($peserta['email']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="jenis_kelamin"
                               value="Laki-laki"
                               <?= $peserta['jenis_kelamin']=='Laki-laki'?'checked':'' ?>>
                        Laki-laki
                    </label>
                    <label>
                        <input type="radio" name="jenis_kelamin"
                               value="Perempuan"
                               <?= $peserta['jenis_kelamin']=='Perempuan'?'checked':'' ?>>
                        Perempuan
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label>No HP / WhatsApp</label>
                <input type="text" name="no_hp"
                       value="<?= htmlspecialchars($peserta['no_hp']) ?>"
                       required>
            </div>

            <div class="form-group full">
                <label>Alamat Lengkap</label>
                <textarea name="alamat" rows="3" required><?= htmlspecialchars($peserta['alamat']) ?></textarea>
            </div>

            <div class="form-group full">
                <label>Pilihan Kursus</label>
                <select name="kursus" required>
                    <option value="">-- Pilih Kursus --</option>
                    <option value="Web Programming"
                        <?= $peserta['kursus']=='Web Programming'?'selected':'' ?>>
                        Web Programming
                    </option>
                    <option value="Desain Grafis"
                        <?= $peserta['kursus']=='Desain Grafis'?'selected':'' ?>>
                        Desain Grafis
                    </option>
                    <option value="Microsoft Office"
                        <?= $peserta['kursus']=='Microsoft Office'?'selected':'' ?>>
                        Microsoft Office
                    </option>
                </select>
            </div>

            <!-- ACTION -->
            <div class="form-action">
                <button type="submit" class="action-btn action-edit">
                    💾 Simpan Perubahan
                </button>

                <a href="peserta.php" class="action-btn action-delete">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

</body>
</html>
