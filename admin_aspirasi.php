<?php
session_start();
include 'koneksi.php';

// Cek apakah user sudah login
if ($_SESSION['status'] != "login") {
    header("location:login.php?pesan=belum_login");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pengaduan Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
        <a class="navbar-brand" href="#">
  <img src="smk.png" alt="Logo smk" width="40">
  Halaman Admin
</a>
            <a href="logout.php" class="btn btn-danger btn-sm" >
            <i class="fa-solid fa-arrow-right-from-bracket"></i>logout
            </a>
        </div>
    </nav>
    <div class="container mt-4">

     <div class="card shadow-lg border-0" style="border-radius:20px; overflow:hidden;">


        <div class="card-header text-white"
             style="background: linear-gradient(135deg, #0d6efd, #0a58ca); padding:20px;">
            <h5 style="margin:0; font-weight:600;">
            <i class="fa-regular fa-comments"></i>
                Daftar Aspirasi Masuk
            </h5>
            <small>Selamat datang admin, berikut daftar aspirasi dari siswa</small>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table align-middle"
                       style="border-radius:15px; overflow:hidden;">

                    <thead style="background-color:#212529; color:white; text-align:center;">
                        <tr>
                            <th>No</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Lokasi & Keterangan</th>
                            <th>Status</th>
                            <th>Feedback</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $query = "
                            SELECT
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
                            ORDER BY ia.id_pelaporan DESC
                        ";

                        $tampil = mysqli_query($koneksi, $query);
                        $no = 1;

                        while ($data = mysqli_fetch_array($tampil)) {

                            $badge = "background-color:#6c757d;";
                            $status_text = "<i class='fa-solid fa-clock-rotate-left'></i> Menunggu";

                            if ($data['status'] == 'Proses') {
                                $badge = "background-color:#ffc107; color:black;";
                                $status_text = "<i class='fa-solid fa-hourglass'></i> Proses";
                            } elseif ($data['status'] == 'Selesai') {
                                $badge = "background-color:#198754;";
                                $status_text = "<i class='fa-regular fa-calendar-check'></i> Selesai";
                            }

                            $fb = empty($data['feedback']) ? "<i style='color:gray;'>Belum ada respon</i>" : $data['feedback'];
                        ?>

                        <tr style="transition:0.3s;"
                            onmouseover="this.style.background='#f8f9fa'"
                            onmouseout="this.style.background='white'">

                            <td style="text-align:center; font-weight:bold;">
                                <?php echo $no++; ?>
                            </td>

                            <td>
                                <div style="font-weight:600;">
                                    NIS: <?php echo $data['nis']; ?>
                                </div>
                                <small style="color:gray;">
                                    Kelas: <?php echo $data['kelas']; ?>
                                </small>
                            </td>

                            <td>
                                <span style="background:#0dcaf0; color:black; padding:6px 12px; border-radius:20px; font-size:13px;">
                                    <?php echo $data['ket_kategori']; ?>
                                </span>
                            </td>

                            <td>
                                <div style="font-weight:600;">
                                <i class="fa-solid fa-location-dot"></i>  <?php echo $data['lokasi']; ?>
                                </div>
                                <small style="color:#6c757d;">
                                    <?php echo $data['ket']; ?>
                                </small>
                            </td>

                            <td style="text-align:center;">
                                <span style="<?php echo $badge; ?> padding:6px 14px; border-radius:20px; font-size:13px;">
                                    <?php echo $status_text; ?>
                                </span>
                            </td>

                            <td>
                                <small><?php echo $fb; ?></small>
                            </td>

                            <td style="text-align:center;">
                                <a href="update_aspirasi.php?id=<?php echo $data['id_pelaporan']; ?>"
                                   style="background:#0d6efd; color:white; padding:6px 14px; border-radius:20px; text-decoration:none; font-size:13px; transition:0.3s;"
                                   onmouseover="this.style.background='#0b5ed7'"
                                   onmouseout="this.style.background='#0d6efd'">
                                   <i class="fa-solid fa-pencil"></i>Update
                                </a>
                               
                                
                            </td>

                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>
        </div>
    </div>
 </div>
        </div>
    </div>
</body>
</html>