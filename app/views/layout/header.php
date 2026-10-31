<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>TOKO SHINTA</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<header class="topbar">

    <a href="index.php?page=dashboard" class="brand">
        TOKO SHINTA
    </a>

    <nav>

        <a href="index.php?page=dashboard">
            Dashboard
        </a>

        <?php if ($_SESSION['user']['role'] === 'admin'): ?>

            <a href="index.php?page=karyawan">
                Karyawan
            </a>

            <a href="index.php?page=absensi">
                Absensi
            </a>

            <a href="index.php?page=kasbon">
                Kasbon
            </a>

            <a href="index.php?page=penggajian">
                Penggajian
            </a>

            <a href="index.php?page=laporan">
                Laporan
            </a>

        <?php else: ?>

            <a href="index.php?page=slip">
                Slip Gaji
            </a>

        <?php endif; ?>

        <a href="index.php?page=logout">
            Logout
        </a>

    </nav>

</header>

<main class="container">

<?php show_flash(); ?>