<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h1 class="mb-4">Dashboard Admin</h1>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success'); ?></div>
    <?php endif; ?>

    <a href="<?= base_url('admin/create'); ?>" class="btn btn-primary mb-3">+ Tambah Paket</a>
    <a href="<?= base_url('logout'); ?>" class="btn btn-danger mb-3 float-end">Logout</a>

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
            <?php foreach($katalog as $row): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= esc($row['nama_paket']); ?></td>
                <td><?= esc($row['deskripsi']); ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td>
                    <?php if($row['gambar']): ?>
                        <img src="<?= base_url('uploads/' . $row['gambar']); ?>" 
                             alt="gambar" width="100" class="img-thumbnail">
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td>
                    <a href="<?= base_url('admin/edit/' . $row['id']); ?>" 
                       class="btn btn-sm btn-warning">Edit</a>

                    <!-- 🔹 Tombol hapus dengan konfirmasi -->
                    <a href="<?= base_url('admin/delete/' . $row['id']); ?>" 
                       class="btn btn-sm btn-danger" 
                       onclick="return confirm('Yakin hapus paket ini?')">Hapus</a>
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
