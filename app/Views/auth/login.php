<!DOCTYPE html>
<html>
<head><title>Login</title>
<link rel="stylesheet" href="/css/style.css"></head>
<body>
    <h2>Login</h2>

    <?= session('error') ? '<p style="color:red">'.session('error').'</p>' : '' ?>
    <?= session('success') ? '<p style="color:green">'.session('success').'</p>' : '' ?>

    <form method="post" action="/login">
        <?= csrf_field() ?>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>
    <p>Belum punya akun? <a href="/register">Register</a></p>
</body>
</html>