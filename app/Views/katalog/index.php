<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Katalog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h1 class="mb-4">Daftar Paket Wedding</h1>

    <a href="<?= base_url('katalog/create') ?>" class="btn btn-primary mb-3">+ Tambah Paket</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Paket</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if(!empty($katalog)): ?>
            <?php foreach($katalog as $item): ?>
            <tr>
                <td><?= $item['id']; ?></td>
                <td><?= esc($item['nama_paket']); ?></td>
                <td><?= esc($item['deskripsi']); ?></td>
                <td>Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                <td>
                    <?php if($item['gambar']): ?>
                        <img src="<?= base_url('uploads/' . $item['gambar']); ?>" 
                             alt="gambar" width="100" class="img-thumbnail">
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td>
                    <a href="<?= base_url('katalog/edit/' . $item['id']); ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="<?= base_url('katalog/delete/' . $item['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center">Belum ada data.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
