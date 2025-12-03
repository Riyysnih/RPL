<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h1 class="mb-4">Daftar Pesanan Customer</h1>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Customer</th>
                <th>No HP</th>
                <th>Paket</th>
                <th>Harga</th>
                <th>Tanggal Pesan</th>
            </tr>
        </thead>
        <tbody>
        <?php if(!empty($pesanan)): ?>
            <?php foreach($pesanan as $p): ?>
            <tr>
                <td><?= $p['id']; ?></td>
                <td><?= esc($p['nama_customer']); ?></td>
                <td><?= esc($p['nohp']); ?></td>
                <td><?= esc($p['nama_paket']); ?></td>
                <td>Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
                <td><?= $p['created_at']; ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center">Belum ada pesanan.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <a href="<?= base_url('katalog'); ?>" class="btn btn-secondary">Kembali ke Katalog</a>

</body>
</html>
