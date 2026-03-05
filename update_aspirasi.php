<?php
session_start();
include 'koneksi.php';

// Cek Login
if ($_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}

// Ambil ID dari URL
$id_pelaporan = $_GET['id'];

// Ambil data laporan untuk ditampilkan (readonly)
$query_detail = mysqli_query($koneksi, "
    SELECT * 
    FROM Input_Aspirasi
    JOIN Kategori ON Input_Aspirasi.id_kategori = Kategori.id_kategori
    WHERE id_pelaporan='$id_pelaporan'
");
$data_laporan = mysqli_fetch_array($query_detail);

// Ambil data aspirasi/respon jika sudah ada sebelumnya
$query_respon = mysqli_query($koneksi, "SELECT * FROM Aspirasi WHERE id_aspirasi='$id_pelaporan'");
$data_respon = mysqli_fetch_array($query_respon);

// Set nilai default form
$status_current = isset($data_respon['status']) ? $data_respon['status'] : '';
$feedback_current = isset($data_respon['feedback']) ? $data_respon['feedback'] : '';

// --- PROSES SIMPAN DATA ---
if (isset($_POST['btn_update'])) {
    $status_baru = $_POST['status'];
    $feedback_baru = $_POST['feedback'];
    $id_kategori = $data_laporan['id_kategori']; // ID Kategori diambil dari data laporan asli

    // Cek apakah data sudah ada di tabel Aspirasi
    $cek = mysqli_query($koneksi, "SELECT * FROM Aspirasi WHERE id_aspirasi='$id_pelaporan'");

    if (mysqli_num_rows($cek) > 0) {
        // JIKA SUDAH ADA -> LAKUKAN UPDATE
        $query_simpan = "
            UPDATE Aspirasi SET
                status='$status_baru',
                feedback='$feedback_baru'
            WHERE id_aspirasi='$id_pelaporan'
        ";
    } else {
        // JIKA BELUM ADA -> LAKUKAN INSERT
        $query_simpan = "
            INSERT INTO Aspirasi (id_aspirasi, status, id_kategori, feedback)
            VALUES ('$id_pelaporan', '$status_baru', '$id_kategori', '$feedback_baru')
        ";
    }

    if (mysqli_query($koneksi, $query_simpan)) {
        echo "<script>
                alert('Status berhasil diperbarui!');
                window.location='admin_aspirasi.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal: " . mysqli_error($koneksi) . "');
              </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Aspirasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Respon Pengaduan</h5>
                    </div>
                    <div class="card-body">

                        <div class="alert alert-secondary">
                            <strong>Keluhan Siswa:</strong><br>
                            "<?php echo $data_laporan['ket']; ?>"<br>
                            <small>
                                Lokasi: <?php echo $data_laporan['lokasi']; ?> |
                                Kategori: <?php echo $data_laporan['ket_kategori']; ?>
                            </small>
                        </div>

                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Update Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="Menunggu" <?php if($status_current=='Menunggu') echo 'selected'; ?>>
                                        Menunggu
                                    </option>
                                    <option value="Proses" <?php if($status_current=='Proses') echo 'selected'; ?>>
                                        Sedang Diproses
                                    </option>
                                    <option value="Selesai" <?php if($status_current=='Selesai') echo 'selected'; ?>>
                                        Selesai
                                    </option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Feedback / Tanggapan Admin</label>
                                <textarea name="feedback" class="form-control" rows="4" placeholder="Tulis tanggapan untuk siswa..."><?php echo $feedback_current; ?></textarea>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="admin_aspirasi.php" class="btn btn-secondary">Kembali</a>
                                <button type="submit" name="btn_update" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>