<?php

include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Aspirasi Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
        <a class="navbar-brand" href="#">
  <img src="smk.png" alt="Logo smk" width="40">
  Pengaduan Sekolah
</a>
        </div>
    </nav>
    <div class="container">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-primary">Daftar Aspirasi Masuk</h5>
                <a href="input_pengaduan.php" class="btn btn-sm btn-success">
                    <i class="fas fa-plus me-1"></i> Buat Laporan Baru
                </a>
            </div>
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>No</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Keterangan / Keluhan</th>
                                <th>Status</th>
                                <th>Feedback Admin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // QUERY COMPLEX JOIN
                            // Menggabungkan Input_Aspirasi dengan Siswa, Kategori, dan Aspirasi
                            // LEFT JOIN digunakan pada tabel Aspirasi agar laporan yang BELUM direspon tetap muncul
                            $query = "SELECT
                                    ia.id_pelaporan,
                                    ia.nis,
                                    s.kelas,
                                    k.ket_kategori,
                                    ia.lokasi,
                                    ia.ket,
                                    a.status,
                                    a.feedback
                                    FROM Input_Aspirasi ia
                                    JOIN Siswa s ON ia.nis = s.nis
                                    JOIN Kategori k ON ia.id_kategori = k.id_kategori
                                    LEFT JOIN Aspirasi a ON ia.id_pelaporan = a.id_aspirasi
                                    ORDER BY ia.id_pelaporan DESC";

                            $tampil = mysqli_query($koneksi, $query);
                            $no = 1;
                            // Cek apakah ada data
                            if (mysqli_num_rows($tampil) > 0) {
                                while ($data = mysqli_fetch_array($tampil)) {

                                    // Logika Warna Badge Status
                                    $status_badge = "bg-secondary"; // Default (Menunggu)
                                    $status_text = "Menunggu";
                                    if ($data['status'] == 'Proses') {
                                        $status_badge = "bg-warning text-dark";
                                        $status_text = "Sedang Proses";
                                    } elseif ($data['status'] == 'Selesai') {
                                        $status_badge = "bg-success";
                                        $status_text = "Selesai";
                                    } elseif ($data['status'] == '') {
                                        // Jika belum ada data di tabel Aspirasi
                                        $status_text = "Menunggu";
                                    } else {
                                        $status_text = $data['status'];
                                    }
                                    // Cek Feedback (jika kosong, tampilkan strip)
                                    $feedback = !empty($data['feedback']) ? $data['feedback'] : '-';
                                    echo "<tr>";
                                    echo "<td class='text-center'>$no.</td>";
                                    echo "<td>$data[ket_kategori]</td>";
                                    echo "<td>$data[lokasi]</td>";
                                    echo "<td>$data[ket]</td>";
                                    echo "<td class='text-center'><span class='badge
                                     $status_badge'>$status_text</span></td>";
                                    echo "<td>$feedback</td>";
                                    echo "</tr>";
                                    $no++;
                                }
                            } else {
                                echo "<tr><td colspan='8' class='text-center text-muted'>Belum ada data pengaduanyang masuk.</td></tr>";
                            }
                            ?>
                        </tbody>
                        
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- FOOTER -->
    <footer class="footer  text-white pt-5 pb-3 fixed-bottom"  style="background-color: #0f172a; border: 1px solid black;">
        <div class="container">
            <div class="footer-content d-flex flex-column flex-md-row justify-content-between align-items-start gap-4">

                <!-- Brand -->
                <div class="footer-brand d-flex align-items-start gap-3">
                    <img src="smk.png" alt="Logo Pemerintah Provinsi Jawa Barat" class="footer-logo"
                        style="width:80px; height:auto;">
                    <div class="brand-text">
                        <h3 class="mb-0">SMK Negeri</h3>
                        <h2 class="mb-1">7 Bandar Lampung</h2>
                        <br>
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
            <div
                class="footer-bottom mt-4 pt-3 border-top border-white d-flex flex-column flex-md-row justify-content-between align-items-center">
                <p class="mb-2 mb-md-0">&copy; 2026 SMK Negeri 7 Bandar Lampung</p>
                <a href="index.php" class="back-button text-white text-decoration-none d-flex align-items-center gap-1">

                    Kembali ke halaman utama
                </a>
            </div>
        </div>

    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>