<?php
$user = $_SESSION['user'] ?? [];
?>

<h1>Dashboard TOKO SHINTA</h1>

<h2>Selamat Datang, <?= e($user['username'] ?? 'Admin') ?>!</h2>

<p>Jumlah Karyawan Aktif:
    <?= (int)$jumlahKaryawan ?>
</p>

<p>Jumlah Data Penggajian:
    <?= (int)$jumlahPenggajian ?>
</p>

<p>Total Kasbon Belum Dipotong:
    <?= rupiah($totalKasbon) ?>
</p>

<a href="index.php?page=karyawan">Data Karyawan</a>
<br><br>

<a href="index.php?page=absensi">Data Absensi</a>
<br><br>

<a href="index.php?page=kasbon">Data Kasbon</a>
<br><br>

<a href="index.php?page=penggajian">Penggajian</a>
<br><br>

<a href="index.php?page=logout">Logout</a>