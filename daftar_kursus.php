<?php include "includes/header.php"; ?>

<div class="container mt-5">
    <a href="index.php" class="btn btn-secondary mb-3">← Kembali</a>

    <h3>Pendaftaran Kursus</h3>

    <form action="process/daftar_kursus.php" method="POST">

        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label d-block">Jenis Kelamin</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" 
                    type="radio" 
                    name="jenis_kelamin" 
                    id="jk_laki" 
                    value="Laki-laki" 
                    required>
                    <label class="form-check-label" for="jk_laki">
                    Laki-laki
                    </label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" 
                    type="radio" 
                    name="jenis_kelamin" 
                    id="jk_perempuan" 
                    value="Perempuan">
                    <label class="form-check-label" for="jk_perempuan">
                    Perempuan
                    </label>
                </div>
        </div>

        <div class="mb-3">
            <label>Alamat Lengkap</label>
            <textarea name="alamat" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label>No HP / WhatsApp</label>
            <input type="text" name="no_hp" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Pilih Kursus</label>
            <select name="kursus" class="form-control" required>
                <option value="">-- Pilih Kursus --</option>
                <option value="Web Programming">Web Programming</option>
                <option value="Desain Grafis">Desain Grafis</option>
                <option value="Microsoft Office">Microsoft Office</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Daftar Sekarang
        </button>

    </form>
</div>
