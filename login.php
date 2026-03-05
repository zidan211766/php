<?php
session_start();
include 'koneksi.php';

if (isset($_POST['btn_login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Enkripsi inputan dengan MD5

    // Prepared Statement untuk keamanan
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM Admin WHERE username = ? AND password = ?");
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        // Login berhasil
        $_SESSION['admin_username'] = $username;
        $_SESSION['status'] = "login";
        header("Location: admin_aspirasi.php");
        exit();
    } else {
        // Login gagal
        echo "<script>alert('Username atau Password Salah!');</script>";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container1 {
            background-color: #e9ecef;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 63vh;
        }
        .card-login {
            max-width: 400px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container1">
    <div class="card card-login shadow">
        <div class="card-header text-center bg-primary text-white">
            <h4>Login Admin</h4>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" name="btn_login" class="btn btn-primary">MASUK</button>
                   
                </div>
            </form>
        </div>
        
    </div>
    </div>

<!-- FOOTER -->
<footer class="footer text-white pt-5 pb-3 fixed-bottom"  style="background-color: #0f172a; border: 1px solid black;">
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
        <div class="footer-bottom mt-4 pt-3 border-top border-white d-flex flex-column flex-md-row justify-content-between align-items-center">
            <p class="mb-2 mb-md-0">&copy; 2026 SMK Negeri 7 Bandar Lampung</p>
            <a  href="index.php" class="back-button text-white text-decoration-none d-flex align-items-center gap-1">
               
                Kembali ke halaman utama    
            </a>
        </div>
    </div>
    
</footer>


    
</body>
</html>