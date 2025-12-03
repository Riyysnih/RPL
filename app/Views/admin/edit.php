<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Paket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h1 class="mb-4">Edit Paket Wedding</h1>

    <form action="<?= base_url('admin/update/' . $item['id']); ?>" method="post" enctype="multipart/form-data" class="card p-4 shadow-sm">
        <input type="hidden" name="gambar_lama" value="<?= $item['gambar']; ?>">

        <div class="mb-3">
            <label class="form-label">Nama Paket</label>
            <input type="text" name="nama_paket" value="<?= esc($item['nama_paket']); ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" required><?= esc($item['deskripsi']); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" value="<?= esc($item['harga']); ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Saat Ini</label><br>
            <?php if($item['gambar']): ?>
                <img src="<?= base_url('uploads/' . $item['gambar']); ?>" alt="gambar" width="150" class="img-thumbnail mb-2">
            <?php else: ?>
                <p class="text-muted">Belum ada gambar</p>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Ganti Gambar</label>
            <input type="file" name="gambar" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-warning">Update</button>
        <a href="<?= base_url('admin'); ?>" class="btn btn-secondary">Kembali</a>
    </form>

</body>
</html>
