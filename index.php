<?php
include_once('conn.php');
ini_set('display_errors', 0);

// Ambil data buku (pencarian)
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
if($search != ''){
    $sql = "SELECT * FROM buku WHERE nama LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM buku";
}
$result = $conn->query($sql);
$array_buku = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $array_buku[] = $row;
    }
}

// Proses form kontak admin
$contact_success = false;
if(isset($_POST['contact_submit'])){
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    // Simpan ke database (opsional) atau kirim email
    // Contoh: simpan ke tabel contact
    $sql_contact = "INSERT INTO contact (name, email, message) VALUES ('$name','$email','$message')";
    if($conn->query($sql_contact)){
        $contact_success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>MyBookStore</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
/* Navbar */
.navbar-custom { background-color: #1E1E2F; }
.navbar-custom .nav-link { color: #fff; font-weight: 500; margin-right: 15px; }
.navbar-custom .nav-link:hover { color: #ffce00; }

/* Header */
.header-section { position: relative; height: 60vh; overflow: hidden; }
.header-section img { width: 100%; height: 100%; object-fit: cover; filter: brightness(70%); }
.header-caption { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: #fff; text-align: center; }
.header-caption h1 { font-size: 3rem; font-weight: bold; }
.header-caption p { font-size: 1.2rem; }

/* Products */
.card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.2); transition: 0.3s; }
.card-img-top { height: 250px; object-fit: cover; }
.section-title { text-align: center; margin-bottom: 2rem; }

/* About, Login, Contact */
.bg-light-custom { background-color: #f9f9f9; }
footer { background-color: #1E1E2F; color: #fff; text-align: center; padding: 20px 0; }
.card-feature { border-radius: 12px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); padding: 20px; text-align: center; margin-bottom: 20px; }
.card-feature i { font-size: 2rem; margin-bottom: 10px; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">MyBookStore</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto fw-bold me-3">
                <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="setting.php"><i class="fas fa-shopping-cart me-1"></i>Cart</a></li>
                <li class="nav-item"><a class="nav-link" href="#login">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="#features">Fitur</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact Admin</a></li>
            </ul>
            <!-- Form Pencarian -->
            <form class="d-flex" method="GET" action="">
                <input class="form-control me-2" type="search" name="search" placeholder="Cari Buku..." aria-label="Search" value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-warning" type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>
</nav>

<!-- Header -->
<section class="header-section mb-5">
    <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=1950&q=80" alt="Header Image">
    <div class="header-caption">
        <h1>Jembatan Dunia Melalui Buku</h1>
        <p>Buka wawasanmu, jelajahi dunia baru 📚✨</p>
    </div>
</section>

<!-- Products Section -->
<section class="container py-5">
    <h2 class="section-title">Buku Tersedia</h2>
    <div class="row g-4">
        <?php if(!empty($array_buku)): ?>
            <?php foreach($array_buku as $buku): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card h-100">
                        <img src="uploads/<?=$buku['gambar']?>" class="card-img-top" alt="<?=$buku['nama']?>">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?=$buku['nama']?></h5>
                            <p class="card-text"><?= $buku['keterangan'] ?? 'Deskripsi tidak tersedia' ?></p>
                            <a href="checkout.php?nama=<?= urlencode($buku['nama']) ?>&harga=<?= $buku['harga'] ?>" class="btn btn-warning w-100">
                                <i class="fas fa-cart-plus me-1"></i> Beli Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center"><p>Buku tidak ditemukan.</p></div>
        <?php endif; ?>
    </div>
</section>

<!-- About Section -->
<section id="about" class="bg-light-custom py-5">
    <div class="container">
        <h2 class="section-title">Tentang MyBookStore</h2>
        <p>MyBookStore adalah platform buku modern yang menyediakan berbagai kategori buku untuk semua kalangan. Dari buku pelajaran, novel, hingga buku inspiratif, semuanya tersedia untuk menambah wawasan dan hiburan Anda.</p>
        <p>Belanja buku kini lebih mudah, aman, dan cepat. Nikmati pengalaman membaca yang lebih seru bersama MyBookStore. 🌟📚</p>
    </div>
</section>

<!-- Fitur User Section -->
<section id="features" class="container py-5">
    <h2 class="section-title text-center mb-4">Fitur untuk Pengguna</h2>
    <p class="text-center mb-5">User: Seseorang yang ingin melakukan pembelian Buku.</p>
    <div class="row">
        <!-- Contoh fitur -->
        <div class="col-md-4">
            <div class="card-feature">
                <i class="fas fa-user-plus text-warning"></i>
                <h5>Registrasi User</h5>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-feature">
                <i class="fas fa-sign-in-alt text-primary"></i>
                <h5>Login User</h5>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-feature">
                <i class="fas fa-envelope text-danger"></i>
                <h5>Contact Admin</h5>
            </div>
        </div>
    </div>
</section>

<!-- Contact Admin Section -->
<section id="contact" class="bg-light-custom py-5">
    <div class="container" style="max-width:600px;">
        <h2 class="section-title text-center mb-4">Contact Admin</h2>
        <?php if($contact_success): ?>
            <div class="alert alert-success text-center">Pesan berhasil dikirim ke admin!</div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Pesan</label>
                <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
            </div>
            <button type="submit" name="contact_submit" class="btn btn-warning w-100"><i class="fas fa-paper-plane me-1"></i>Kirim Pesan</button>
        </form>
    </div>
</section>

<!-- Login Section -->
<section id="login" class="container py-5">
    <h2 class="section-title">Login</h2>
    <form class="mx-auto" style="max-width:400px;">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" placeholder="Masukkan username">
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" placeholder="Masukkan password">
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
</section>

<footer>
    &copy; 2025 MyBookStore | Designed by Lutfi Fuat Azhar
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>
