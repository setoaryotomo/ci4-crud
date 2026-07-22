<!DOCTYPE html>
<html>
<head><title>Dashboard Admin</title>
<link rel="stylesheet" href="/css/style.css"></head>
<body>
    <h2>Halo, <?= esc(session('name')) ?> (Admin)</h2>
    <a href="/logout">Logout</a>
    <p><a href="/admin/barang">Kelola Barang (CRUD)</a></p>
</body>
</html>