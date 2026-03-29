<?php
require_once 'koneksi.php';

$query_profile = "SELECT * FROM profile LIMIT 1";
$result_profile = mysqli_query($koneksi, $query_profile);
$profile = mysqli_fetch_assoc($result_profile);

$query_pengalaman = "SELECT * FROM pengalaman ORDER BY urutan ASC";
$result_pengalaman = mysqli_query($koneksi, $query_pengalaman);

$query_skills = "SELECT * FROM skills ORDER BY urutan ASC";
$result_skills = mysqli_query($koneksi, $query_skills);

$query_cert = "SELECT * FROM certificates ORDER BY urutan ASC";
$result_cert = mysqli_query($koneksi, $query_cert);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - <?php echo htmlspecialchars($profile['nama'] ?? 'Loading...'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar fixed-top custom-navbar py-3">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold" href="#home">Portofolio</a>
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link" href="#home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#about">About Me</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#certificates">Certificates</a>
                </li>
            </ul>
        </div>
    </nav>

    <section id="home" class="hero-section d-flex align-items-center">
        <div class="container text-center text-md-start">
            <div class="row align-items-center mt-5">

                <div class="col-md-6 order-2 order-md-1 mt-4 mt-md-0">
                    <h1 class="fw-bold">
                        Halo, Saya
                        <span class="text-highlight">
                            <?php echo htmlspecialchars($profile['nama']); ?>
                        </span>
                    </h1>
                    <p class="lead mt-3">
                        <?php echo htmlspecialchars($profile['tagline']); ?>
                    </p>
                    <a href="#about" class="btn btn-custom btn-lg mt-2">Kenali Saya Lebih Lanjut</a>
                </div>

                <div class="col-md-6 order-1 order-md-2 text-center">
                    <img
                        src="<?php echo htmlspecialchars($profile['foto']); ?>"
                        alt="Foto Profil <?php echo htmlspecialchars($profile['nama']); ?>"
                        class="img-fluid rounded-circle profile-img shadow"
                    >
                </div>

            </div>
        </div>
    </section>

    <section id="about" class="py-5 about-section">
        <div class="container py-4">
            <h2 class="text-center mb-5 fw-bold">About Me</h2>
            <div class="row">

                <div class="col-md-6 mb-4">
                    <h4 class="fw-semibold">Deskripsi Diri &amp; Pengalaman</h4>

                    <p><?php echo htmlspecialchars($profile['deskripsi']); ?></p>

                    <p><strong>Pengalaman:</strong></p>
                    <ul>
                        <?php while ($row = mysqli_fetch_assoc($result_pengalaman)) : ?>
                            <li><?php echo htmlspecialchars($row['judul']); ?></li>
                        <?php endwhile; ?>
                    </ul>
                </div>

                <div class="col-md-6">
                    <h4 class="fw-semibold">Skills</h4>

                    <?php while ($skill = mysqli_fetch_assoc($result_skills)) : ?>
                        <div class="mb-3">
                            <span><?php echo htmlspecialchars($skill['nama_skill']); ?></span>
                            <div class="progress custom-progress">
                                <div
                                    class="progress-bar custom-bar"
                                    role="progressbar"
                                    style="width: <?php echo (int)$skill['persentase']; ?>%;"
                                    aria-valuenow="<?php echo (int)$skill['persentase']; ?>"
                                    aria-valuemin="0"
                                    aria-valuemax="100"
                                >
                                    <?php echo (int)$skill['persentase']; ?>%
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

            </div>
        </div>
    </section>

    <section id="certificates" class="py-5 cert-section">
        <div class="container py-4">
            <h2 class="text-center mb-5 fw-bold">Certificates</h2>
            <div class="row g-4">

                <?php while ($cert = mysqli_fetch_assoc($result_cert)) : ?>
                    <div class="col-md-4">
                        <div class="card h-100 shadow custom-card">
                            <?php if (!empty($cert['gambar'])) : ?>
                                <img
                                    src="<?php echo htmlspecialchars($cert['gambar']); ?>"
                                    class="card-img-top"
                                    alt="<?php echo htmlspecialchars($cert['judul']); ?>"
                                >
                            <?php else : ?>
                                <div class="card-img-placeholder d-flex align-items-center justify-content-center">
                                    <span>📄 Gambar belum tersedia</span>
                                </div>
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title fw-bold">
                                    <?php echo htmlspecialchars($cert['judul']); ?>
                                </h5>
                                <p class="card-text">
                                    <?php echo htmlspecialchars($cert['deskripsi']); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>

            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php mysqli_close($koneksi); ?>
