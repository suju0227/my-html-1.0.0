<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <?php
        // Judul halaman dinamis
        $pageTitle = "Belajar PHP & HTML — Halaman Utama";
    ?>
    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-..." crossorigin="anonymous">

    <!-- Optional: Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Custom Styles (muat setelah Bootstrap untuk override) -->
    <link rel="stylesheet" href="assets/css/style.css"/>
</head>
<body>
    <header class="site-header mb-4">
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="#">MySite</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="#">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Layanan</a></li>
                        <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero py-5 bg-light">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <h1 class="display-6 mb-3"><?php echo htmlspecialchars($pageTitle); ?></h1>
                        <p class="lead text-muted">Contoh halaman web standar dengan navigasi Bootstrap, area hero, fitur, dan footer. Dibuat dengan PHP + HTML + CSS sederhana.</p>
                        <p class="mt-4">
                            <a class="btn btn-primary me-2" href="#">Mulai</a>
                            <a class="btn btn-outline-secondary" href="#">Pelajari lebih lanjut</a>
                        </p>
                    </div>
                    <div class="col-lg-5 d-none d-lg-block">
                        <!-- Placeholder untuk ilustrasi atau gambar -->
                        <div class="bg-white rounded shadow-sm p-4 text-center">
                            <svg width="160" height="100" viewBox="0 0 160 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="160" height="100" rx="8" fill="#f1f5f9"/>
                            </svg>
                            <p class="small mt-3 text-muted">Ilustrasi/placeholder</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="features py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">Responsive</h5>
                                <p class="card-text text-muted">Desain responsif yang bekerja di desktop dan perangkat mobile menggunakan utilitas Bootstrap.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">Mudah Dikembangkan</h5>
                                <p class="card-text text-muted">Struktur sederhana sehingga mudah ditambahkan fitur baru atau diintegrasikan ke backend.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">Ringan</h5>
                                <p class="card-text text-muted">Memanfaatkan Bootstrap plus sedikit CSS/JS kustom untuk performa yang baik.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="about py-4">
            <div class="container">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2>Tentang Halaman Ini</h2>
                        <p class="text-muted">Halaman ini dibuat sebagai template dasar. Anda bisa mengganti teks, menambah halaman, atau menghubungkannya ke backend yang lebih kompleks memakai PHP atau framework.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="contact py-4">
            <div class="container">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2>Kontak</h2>
                        <form class="contact-form" action="#" method="post" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama</label>
                                    <input type="text" name="name" class="form-control" placeholder="Nama Anda" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" placeholder="email@domain.com" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Pesan</label>
                                    <textarea name="message" rows="4" class="form-control" placeholder="Tulis pesan..." required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">Kirim</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer py-3 mt-4 border-top">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> MySite. Semua hak dilindungi.</p>
            <small class="text-muted">Dibuat oleh suju0227</small>
        </div>
    </footer>

    <!-- Bootstrap Bundle JS (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-..." crossorigin="anonymous"></script>

    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
</body>
</html>