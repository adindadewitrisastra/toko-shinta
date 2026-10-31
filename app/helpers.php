<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mengamankan tampilan teks
function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Format rupiah
function rupiah($angka) {
    return "Rp " . number_format(
        (float)$angka,
        0,
        ',',
        '.'
    );
}

// Redirect halaman
function redirect($url) {
    header("Location: $url");
    exit;
}

// Mengecek login
function logged_in() {
    return !empty($_SESSION['user']);
}

// Halaman khusus admin
function admin_only() {

    if (!logged_in()) {
        redirect("index.php?page=login");
    }

    if ($_SESSION['user']['role'] !== 'admin') {
        exit("Akses hanya untuk admin!");
    }
}

// Wajib login
function login_only() {

    if (!logged_in()) {
        redirect("index.php?page=login");
    }

}

// Pesan notifikasi
function flash($message) {
    $_SESSION['flash'] = $message;
}

function show_flash() {

    if (!empty($_SESSION['flash'])) {

        echo '<div class="notice">'
            . e($_SESSION['flash']) .
            '</div>';

        unset($_SESSION['flash']);
    }

}