<?php

// Memanggil koneksi database
require_once __DIR__ . '/../app/config/database.php';

// Memanggil helpers
require_once __DIR__ . '/../app/helpers.php';

// Memanggil semua controller
foreach (
    glob(__DIR__ . '/../app/controllers/*.php')
    as $file
) {
    require_once $file;
}

// Menentukan halaman yang dibuka
$page = $_GET['page'] ?? (
    logged_in() ? 'dashboard' : 'login'
);

// PROSES LOGOUT
if ($page === 'logout') {

    $_SESSION = [];

    session_destroy();

    redirect("index.php?page=login");

}

// PROSES LOGIN
if ($page === 'login') {

    $controller = new AuthController($pdo);

    $controller->login();

    exit;

}

// Semua halaman selain login wajib masuk
login_only();

// Halaman khusus admin
$adminPages = [
    'karyawan',
    'absensi',
    'kasbon',
    'penggajian',
    'laporan'
];

if (in_array($page, $adminPages, true)) {

    admin_only();

}

// Halaman yang boleh dibuka
$routes = [

    'dashboard' => function() use ($pdo) {

        (new DashboardController($pdo))->index();

    },

    'karyawan' => function() use ($pdo) {

        (new KaryawanController($pdo))->index();

    },

    'absensi' => function() use ($pdo) {

        (new AbsensiController($pdo))->index();

    },

    'kasbon' => function() use ($pdo) {

        (new KasbonController($pdo))->index();

    },

    'penggajian' => function() use ($pdo) {

        (new PenggajianController($pdo))->index();

    },

    'slip' => function() use ($pdo) {

        (new PenggajianController($pdo))->slip();

    },

    'laporan' => function() use ($pdo) {

        (new LaporanController($pdo))->index();

    }

];

// Jika halaman tidak ditemukan
if (!isset($routes[$page])) {

    $page = 'dashboard';

}

// Memanggil header
require __DIR__ . '/../app/views/layout/header.php';

// Menjalankan halaman
$routes[$page]();

// Memanggil footer
require __DIR__ . '/../app/views/layout/footer.php';

?>