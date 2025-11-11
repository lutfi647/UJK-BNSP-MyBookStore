<?php
include_once('conn.php');

// Ambil data buku berdasarkan nama yang dikirim lewat URL
$nama = isset($_GET['nama']) ? $conn->real_escape_string($_GET['nama']) : '';

if ($nama) {
    $sql = "SELECT * FROM buku WHERE nama='$nama' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $harga = $row['harga'];
        $gambar = $row['gambar'];
        $keterangan = $row['keterangan'];
    } else {
        $nama = "Buku tidak ditemukan";
        $harga = 0;
        $gambar = "default.jpg";
        $keterangan = "";
    }
} else {
    $nama = "Belum ada buku";
    $harga = 0;
    $gambar = "default.jpg";
    $keterangan = "";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout | MyBookStore</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
.navbar-custom { background-color: #1E1E2F; }
.navbar-custom .navbar-brand { color: #fff; }
.navbar-custom .nav-link { color: #fff; margin-right: 15px; }
.navbar-custom .nav-link:hover { color: #ffce00; }
.card { border-radius: 12px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
.card img { border-radius: 12px; max-height: 300px; object-fit: cover; margin-bottom: 20px; }
.btn-custom { background: #ffce00; color: #1E1E2F; font-weight: bold; }
.btn-back { background: #1E1E2F; color: #ffce00; font-weight: bold; }
footer { background-color: #1E1E2F; color: #fff; text-align: center; padding: 20px 0; margin-top: 40px; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">📘 MyBookStore</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto fw-bold">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="setting.php"><i class="fas fa-shopping-cart me-1"></i>Cart</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#login">Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Checkout Card -->
<div class="container my-5">
    <div class="card p-4 mx-auto text-center" style="max-width:600px;">
        <h3 class="fw-bold mb-4"><i class="fas fa-shopping-cart me-2"></i>Checkout</h3>
        <img src="uploads/<?= htmlspecialchars($gambar) ?>" alt="<?= htmlspecialchars($nama) ?>" class="img-fluid">
        <p class="fw-semibold"><strong>Buku:</strong> <?= htmlspecialchars($nama) ?></p>
        <p class="fw-semibold"><strong>Harga:</strong> Rp <?= number_format($harga, 0, ',', '.') ?></p>
        <p><?= htmlspecialchars($keterangan) ?></p>
        <div class="d-grid gap-2 mt-4">
            <a href="#" class="btn btn-custom"><i class="fas fa-credit-card me-2"></i>Bayar Sekarang</a>
            <a href="index.php" class="btn btn-back"><i class="fas fa-arrow-left me-2"></i>Kembali ke Home</a>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    &copy; <?= date('Y') ?> MyBookStore | Designed by <strong>Lutfi Fuat Azhar</strong>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
