<?php
include_once('conn.php');
ini_set('display_errors', 0);

// Tambah buku
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $keterangan = $_POST['keterangan'];
    $gambar = $_FILES['gambar']['name'];
    $target = "uploads/" . basename($gambar);

    $sql = "INSERT INTO buku (nama, keterangan, gambar) VALUES ('$nama', '$keterangan', '$gambar')";
    if ($conn->query($sql) === TRUE) {
        move_uploaded_file($_FILES['gambar']['tmp_name'], $target);
        $success = "📚 Buku berhasil ditambahkan!";
    } else {
        $error = "❌ Gagal menambahkan buku: " . $conn->error;
    }
}

// Hapus buku
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM buku WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        $success = "🗑️ Buku berhasil dihapus!";
    } else {
        $error = "❌ Gagal menghapus buku: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Manajemen Buku | MyBookStore</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
        .navbar-custom { background-color: #1E1E2F; }
        .navbar-custom .navbar-brand, .navbar-custom .nav-link { color: #fff !important; }
        .card { border-radius: 12px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
        .table img { border-radius: 8px; }
        .btn-custom { background: #ffce00; color: #1E1E2F; font-weight: bold; }
        .btn-custom:hover { background: #e0b800; color: #1E1E2F; }
        .alert { border-radius: 12px; }
        footer { background-color: #1E1E2F; color: #fff; text-align: center; padding: 20px 0; margin-top: 40px; }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">📘 MyBookStore Admin</a>
            <div class="collapse navbar-collapse justify-content-end">
                <a href="index.php" class="btn btn-custom fw-semibold"><i class="fas fa-arrow-left me-2"></i>Kembali ke Toko</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <?php if(isset($success)): ?>
            <div class="alert alert-success text-center"><?= $success ?></div>
        <?php elseif(isset($error)): ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
        <?php endif; ?>

        <!-- Tambah Buku -->
        <div class="card p-4 mb-5">
            <h4 class="fw-bold mb-4"><i class="fas fa-plus-circle me-2 text-warning"></i>Tambah Buku Baru</h4>
            <form method="post" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nama Buku</label>
                        <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama buku">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" required placeholder="Masukkan deskripsi singkat">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Gambar</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="mt-4 text-end">
                    <button type="submit" name="tambah" class="btn btn-custom px-4"><i class="fas fa-save me-2"></i>Tambah Buku</button>
                </div>
            </form>
        </div>

        <!-- Daftar Buku -->
        <div class="card p-4">
            <h4 class="fw-bold mb-4"><i class="fas fa-book me-2 text-warning"></i>Daftar Buku</h4>
            <div class="table-responsive">
                <table class="table align-middle table-bordered text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Keterangan</th>
                            <th>Gambar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $sql = "SELECT * FROM buku ORDER BY id DESC";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0):
                        while($row = $result->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['keterangan']) ?></td>
                            <td><img src="uploads/<?= $row['gambar'] ?>" width="90" height="90" class="img-thumbnail"></td>
                            <td>
                                <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus buku ini?')" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php
                        endwhile;
                    else:
                        echo "<tr><td colspan='5' class='text-muted'>Belum ada data buku.</td></tr>";
                    endif;
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer>
        &copy; <?= date('Y') ?> MyBookStore Admin Panel | Designed by <strong>Lutfi Fuat Azhar</strong>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
