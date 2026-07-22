<link rel="stylesheet" href="/css/style.css">
<h2>Tambah Barang</h2>

<?php if (session('errors')): ?>
    <ul style="color:red">
        <?php foreach (session('errors') as $err): ?><li><?= esc($err) ?></li><?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="/admin/barang/simpan" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="text" name="nama_barang" placeholder="Nama Barang" required><br>
    <textarea name="deskripsi" placeholder="Deskripsi"></textarea><br>
    <input type="file" name="gambar" accept="image/*" required><br>
    <button type="submit">Simpan</button>
</form>
<a href="/admin/barang">Kembali</a>