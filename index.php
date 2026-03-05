<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lapor Sarpras - Modern Minimalis</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Inter', sans-serif;
    background: #f8f9fa;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.card-home {
    background: #ffffff;
    border-radius: 15px;
    padding: 40px 30px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
}

.card-home:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.1);
}

.card-home img {
    width: 90px;
    margin-bottom: 20px;
}

.card-home h2 {
    font-weight: 700;
    color: #212529;
}

.card-home p {
    color: #6c757d;
    margin-bottom: 30px;
}

.btn-custom {
    border-radius: 8px;
    padding: 10px 25px;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-primary.btn-custom {
    background-color: #0d6efd;
    border-color: #0d6efd;
    color: #fff;
}

.btn-primary.btn-custom:hover {
    background-color: #0b5ed7;
    border-color: #0b5ed7;
}

.btn-success.btn-custom {
    background-color: #198754;
    border-color: #198754;
    color: #fff;
}

.btn-success.btn-custom:hover {
    background-color: #157347;
    border-color: #157347;
}

.btn-outline-dark.btn-custom {
    border-radius: 8px;
    border-color: #212529;
    color: #212529;
}

.btn-outline-dark.btn-custom:hover {
    background-color: #212529;
    color: #fff;
}

.footer-text {
    color: #adb5bd;
    font-size: 0.85rem;
    margin-top: 30px;
}


</style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card-home">
                <img src="smk.png" alt="Logo smk">
                <h2>Lapor Sarpras</h2>
                <p>Aplikasi Pengaduan Sarana & Prasarana Sekolah</p>

                <div class="d-grid gap-3">
                    <a href="input_pengaduan.php" class="btn btn-primary btn-custom btn-lg">
                        <i class="fas fa-edit me-2"></i> Input Aspirasi
                    </a>
                    <a href="daftar_aspirasi.php" class="btn btn-success btn-custom btn-lg">
                        <i class="fas fa-list-alt me-2"></i> Lihat Daftar Aspirasi
                    </a>

                    <div class="text-center my-2 text-muted small">-- Login Petugas --</div>

                    <a href="login.php" class="btn btn-outline-dark btn-custom">
                        <i class="fas fa-user-lock me-2"></i> Login Admin
                    </a>
                </div>

                <div class="footer-text text-center">
                    &copy; 2026
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>