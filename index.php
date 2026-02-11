<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Puskesmas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .hero-section {
            padding: 100px 0;
        }
        .card-login {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: transform 0.3s;
        }
        .card-login:hover {
            transform: translateY(-10px);
        }
        .card-admin { border-top: 5px solid #dc3545; }
        .card-dokter { border-top: 5px solid #198754; }
        .card-pasien { border-top: 5px solid #0d6efd; }
        .icon-large {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        .btn-login {
            border-radius: 25px;
            padding: 10px 30px;
        }
        .navbar-brand img {
            height: 40px;
        }
        .footer {
            background: rgba(0,0,0,0.2);
            padding: 20px 0;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-hospital-alt me-2"></i>
                PUSKESMAS SEHAT
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#layanan">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="text-center text-white mb-5">
                <h1 class="display-4 fw-bold">Selamat Datang di Puskesmas Sehat</h1>
                <p class="lead">Sistem Informasi Pelayanan Kesehatan Terpadu</p>
            </div>
            
            <div class="row justify-content-center g-4">
                <!-- Card Admin -->
                <div class="col-md-4">
                    <div class="card card-login card-admin text-center p-4">
                        <div class="card-body">
                            <i class="fas fa-user-shield icon-large text-danger"></i>
                            <h4 class="card-title">Administrator</h4>
                            <p class="card-text text-muted">Kelola sistem, data dokter, dan pengguna</p>
                            <a href="login.php?role=admin" class="btn btn-danger btn-login">
                                <i class="fas fa-sign-in-alt me-2"></i>Masuk
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Card Dokter -->
                <div class="col-md-4">
                    <div class="card card-login card-dokter text-center p-4">
                        <div class="card-body">
                            <i class="fas fa-user-md icon-large text-success"></i>
                            <h4 class="card-title">Dokter</h4>
                            <p class="card-text text-muted">Periksa pasien dan kelola rekam medis</p>
                            <a href="login.php?role=dokter" class="btn btn-success btn-login">
                                <i class="fas fa-sign-in-alt me-2"></i>Masuk
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Card Pasien -->
                <div class="col-md-4">
                    <div class="card card-login card-pasien text-center p-4">
                        <div class="card-body">
                            <i class="fas fa-user icon-large text-primary"></i>
                            <h4 class="card-title">Pasien</h4>
                            <p class="card-text text-muted">Daftar berobat dan lihat riwayat kesehatan</p>
                            <a href="login.php?role=pasien" class="btn btn-primary btn-login">
                                <i class="fas fa-sign-in-alt me-2"></i>Masuk
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Layanan Section -->
    <section id="layanan" class="py-5 bg-white">
        <div class="container">
            <h2 class="text-center mb-5">Layanan Kami</h2>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="text-center">
                        <i class="fas fa-stethoscope fa-3x text-primary mb-3"></i>
                        <h5>Pemeriksaan Umum</h5>
                        <p class="text-muted">Layanan pemeriksaan kesehatan umum</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <i class="fas fa-baby fa-3x text-success mb-3"></i>
                        <h5>Kesehatan Ibu & Anak</h5>
                        <p class="text-muted">Layanan KIA dan imunisasi</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <i class="fas fa-tooth fa-3x text-warning mb-3"></i>
                        <h5>Kesehatan Gigi</h5>
                        <p class="text-muted">Pemeriksaan dan perawatan gigi</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <i class="fas fa-pills fa-3x text-danger mb-3"></i>
                        <h5>Farmasi</h5>
                        <p class="text-muted">Pelayanan obat dan resep</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="kontak" class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-hospital-alt me-2"></i>Puskesmas Sehat</h5>
                    <p>Jl. Kesehatan No. 123<br>Telp: (021) 1234567<br>Email: info@puskesmas-sehat.com</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h5>Jam Operasional</h5>
                    <p>Senin - Jumat: 08:00 - 16:00<br>Sabtu: 08:00 - 12:00<br>Minggu & Libur: Tutup</p>
                </div>
            </div>
            <hr>
            <p class="text-center mb-0">&copy; 2026 Puskesmas Sehat. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
