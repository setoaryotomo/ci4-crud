<!DOCTYPE html>
<html>
<head><title>Dashboard User</title>
<link rel="stylesheet" href="/css/style.css"></head>
<body>
    <h2>Halo, <?= esc(session('name')) ?> (User)</h2>
    <a href="/logout">Logout</a>

    <h3>Daftar Barang</h3>
    <table border="1" cellpadding="8" style="width:100%; border-collapse:collapse">
        <tr>
            <th>No</th><th>Gambar</th><th>Nama Barang</th><th>Deskripsi</th>
        </tr>
        <?php foreach ($items as $i => $item): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td>
                <?php if ($item['gambar']): ?>
                    <img src="/uploads/<?= esc($item['gambar']) ?>" width="80">
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td><?= esc($item['nama_barang']) ?></td>
            <td><?= esc($item['deskripsi']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>