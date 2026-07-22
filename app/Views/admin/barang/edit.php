<link rel="stylesheet" href="/css/style.css">
<h2>Edit Barang</h2>

<form method="post" action="/admin/barang/update/<?= $item['id'] ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="text" name="nama_barang" value="<?= esc($item['nama_barang']) ?>" required><br>
    <textarea name="deskripsi"><?= esc($item['deskripsi']) ?></textarea><br>
    <?php if ($item['gambar']): ?>
        <img src="/uploads/<?= esc($item['gambar']) ?>" width="100"><br>
    <?php endif; ?>
    <input type="file" name="gambar" accept="image/*"> <small>(kosongkan jika tidak ganti gambar)</small><br>
    <button type="submit">Update</button>
</form>
<a href="/admin/barang">Kembali</a>