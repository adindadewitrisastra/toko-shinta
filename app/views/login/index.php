<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login TOKO SHINTA</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="login-bg">

<div class="login-box">

    <h1>TOKO SHINTA</h1>

    <p>Sistem Informasi Penggajian Karyawan</p>

    <?php if ($error): ?>

        <div class="alert">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <label>Username</label>

        <input
            type="text"
            name="username"
            placeholder="Masukkan username"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            placeholder="Masukkan password"
            required
        >

        <button type="submit">
            LOGIN
        </button>

    </form>

</div>

</body>
</html>