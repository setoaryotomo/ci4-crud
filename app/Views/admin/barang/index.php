<link rel="stylesheet" href="/css/style.css">
<h2>Daftar Barang</h2>
<a href="/admin/barang/tambah">+ Tambah Barang</a>
<a href="/logout" style="float:right">Logout</a>

<?= session('success') ? '<p style="color:green">'.session('success').'</p>' : '' ?>

<table border="1" cellpadding="8" style="width:100%; border-collapse:collapse">
    <tr>
        <th>No</th><th>Gambar</th><th>Nama Barang</th><th>Deskripsi</th><th>Aksi</th>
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
        <td>
            <a href="/admin/barang/edit/<?= $item['id'] ?>">Edit</a> |
            <a href="/admin/barang/hapus/<?= $item['id'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>