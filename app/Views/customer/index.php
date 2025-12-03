<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Katalog Wedding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- 🔹 Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('/'); ?>">Wedding Organizer</a>
            <div class="d-flex">
                <a href="<?= base_url('login'); ?>" class="btn btn-outline-light">Login Admin</a>
            </div>
        </div>
    </nav>

    <!-- 🔹 Hero Section -->
    <div class="container text-center my-5">
        <h1 class="fw-bold">Daftar Paket Wedding</h1>
        <p class="text-muted">Pilih paket terbaik untuk momen spesial Anda 💍</p>
    </div>

    <!-- 🔹 Katalog Cards -->
    <div class="container">
        <div class="row">
            <?php if (!empty($katalog)): ?>
                <?php foreach ($katalog as $item): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm h-100">
                            <?php if ($item['gambar']): ?>
                                <img src="<?= base_url('uploads/' . $item['gambar']); ?>" 
                                     class="card-img-top" alt="gambar paket">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/400x250?text=No+Image" 
                                     class="card-img-top" alt="no image">
                            <?php endif; ?>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= esc($item['nama_paket']); ?></h5>
                                <p class="card-text small text-muted"><?= esc($item['deskripsi']); ?></p>
                                <p class="fw-bold text-success">Rp <?= number_format($item['harga'], 0, ',', '.'); ?></p>
                                <a href="<?= base_url('pesan/' . $item['id']); ?>" 
                                   class="btn btn-success mt-auto">Pesan Sekarang</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">Belum ada paket tersedia.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- 🔹 Footer -->
    <footer class="bg-dark text-light text-center py-3 mt-5">
        <p class="mb-0">&copy; <?= date('Y'); ?> Wedding Organizer. All Rights Reserved.</p>
    </footer>

</body>
</html>
