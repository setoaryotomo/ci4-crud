<!DOCTYPE html>
<html>
<head><title>Register</title>
<link rel="stylesheet" href="/css/style.css"></head>
<body>
    <h2>Register</h2>

    <?php if (session('errors')): ?>
        <ul style="color:red">
            <?php foreach (session('errors') as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="/register">
        <?= csrf_field() ?>
        <input type="text" name="name" placeholder="Nama" value="<?= old('name') ?>" required><br>
        <input type="email" name="email" placeholder="Email" value="<?= old('email') ?>" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Daftar</button>
    </form>
    <p>Sudah punya akun? <a href="/login">Login</a></p>
</body>
</html>