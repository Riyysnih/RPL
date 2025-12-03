<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pesan Paket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h1>Pesan Paket: <?= esc($item['nama_paket']); ?></h1>

    <?php if($item['gambar']): ?>
        <img src="<?= base_url('uploads/' . $item['gambar']); ?>" width="200" class="mb-3">
    <?php endif; ?>

    <p><strong>Deskripsi:</strong> <?= esc($item['deskripsi']); ?></p>
    <p><strong>Harga:</strong> Rp <?= number_format($item['harga'], 0, ',', '.'); ?></p>

    <!-- ✅ Form yang dipakai -->
    <form action="<?= base_url('customer/storePesanan'); ?>" method="post" class="card p-4">
        <input type="hidden" name="id_katalog" value="<?= $item['id']; ?>">

        <div class="mb-3">
            <label>Nama Anda</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="nohp" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Konfirmasi Pesanan</button>
    </form>

    <a href="<?= base_url('/'); ?>" class="btn btn-secondary mt-3">Kembali</a>

</body>
</html>
