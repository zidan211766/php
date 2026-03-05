<?php

include 'koneksi.php';

if (isset($_POST['btn_simpan'])) {


    $nis         = trim($_POST['nis']);
    $id_kategori = $_POST['id_kategori'];
    $lokasi      = trim($_POST['lokasi']);
    $ket         = trim($_POST['ket']);

 
    $cek_siswa = mysqli_query($koneksi, "SELECT * FROM Siswa WHERE nis='$nis'");
    if (mysqli_num_rows($cek_siswa) == 0) {
        echo "<script>
                alert('NIS tidak ada di database!');
                window.history.back();
              </script>";
        exit; 
    }

   
    $stmt = mysqli_prepare($koneksi, 
        "INSERT INTO Input_Aspirasi (nis, id_kategori, lokasi, ket) 
         VALUES (?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param($stmt, "ssss", $nis, $id_kategori, $lokasi, $ket);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
                alert('Pengaduan berhasil disimpan!');
                window.location='input_pengaduan.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menyimpan data: ". mysqli_error($koneksi) ."');
              </script>";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Aspirasi Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .kategori-group .btn {
    border-radius: 12px;
    margin-right: 8px;
    margin-bottom: 8px;
    padding: 8px 16px;
    font-weight: 500;
    transition: 0.3s ease;
}

.kategori-group .btn:hover {
    transform: translateY(-2px);
}

.kategori-group .btn-check:checked + .btn {
    background-color: #0d6efd;
    color: #fff;
    border-color: #0d6efd;
}

    </style>
</head>

<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Form Input Pengaduan Sarana</h4>
        </div>

        <div class="card-body">
            <form method="POST">

    
                <div class="mb-3">
                    <label class="form-label fw-bold">Pilih Siswa (NIS)</label>
                    <input type="text" name="nis" class="form-control" placeholder="Masukkan NIS" required>
                    <div class="form-text text-muted">
                        Pastikan NIS terdaftar di tabel Siswa.
                    </div>
                </div>

                <div class="mb-3">
    <label class="form-label fw-bold">Kategori Masalah</label>

    <div class="kategori-group">
        <?php
        $tampil_kat = mysqli_query($koneksi, "SELECT * FROM Kategori ORDER BY ket_kategori ASC");
        while ($data_k = mysqli_fetch_assoc($tampil_kat)) {
        ?>
            <input type="radio"
                   class="btn-check"
                   name="id_kategori"
                   id="kat<?= $data_k['id_kategori']; ?>"
                   value="<?= $data_k['id_kategori']; ?>"
                   required>

            <label class="btn btn-outline-primary"
                   for="kat<?= $data_k['id_kategori']; ?>">
                <?= $data_k['ket_kategori']; ?>
            </label>
        <?php } ?>
    </div>
</div>

                <!-- Lokasi -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Lokasi Kejadian</label>
                    <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Gedung B, Ruang 10" required>
                </div>

                <!-- Keterangan -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Keterangan / Detail Laporan</label>
                    <textarea name="ket" class="form-control" rows="4" placeholder="Jelaskan detail kerusakan atau keluhan..." required></textarea>
                </div>

                <!-- Tombol -->
                <div class="d-grid gap-2">
                    <button type="submit" name="btn_simpan" class="btn btn-primary">Simpan Pengaduan</button>
                    <button type="reset" class="btn btn-secondary">Reset Form</button>
                        
                </div>

            </form>
        </div>
    </div>
</div>


<!-- FOOTER -->
<footer class="footer  text-white pt-5 pb-3 "  style="background-color: #0f172a; border: 1px solid black;">
    <div class="container">
        <div class="footer-content d-flex flex-column flex-md-row justify-content-between align-items-start gap-4">

            <!-- Brand -->
            <div class="footer-brand d-flex align-items-start gap-3">
                <img src="smk.png" alt="Logo Pemerintah Provinsi Jawa Barat" class="footer-logo" style="width:80px; height:auto;">
                <div class="brand-text">
                    <h3 class="mb-0">SMK Negeri</h3>
                    <h2 class="mb-1">7 Bandar Lampung</h2>
                    <h3 class="mb-0">Alamat</h3>
                    <h2 class="mb-1" style="font-size:15px;">
                    Jl. Pendidikan No.Kel, Sukarame, Kec. Sukarame, Kota Bandar Lampung, Lampung
                    </h2>

               
                </div>
            </div>

            <!-- Links -->
            <div class="footer-links d-flex gap-5 flex-wrap">
                
              
             
            </div>

        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom mt-4 pt-3 border-top border-white d-flex flex-column flex-md-row justify-content-between align-items-center"  style="background-color: #0f172a; border: 1px solid black;">
            <p class="mb-2 mb-md-0">&copy; 2026 SMK Negeri 7 Bandar Lampung</p>
            <a  href="index.php" class="back-button text-white text-decoration-none d-flex align-items-center gap-1">
               
                Kembali ke halaman utama    
            </a>
        </div>
    </div>
    
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>