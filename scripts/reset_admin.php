<?php

require_once __DIR__ . '/../app/config/database.php';

echo "<h2>Pemeriksaan Akun TOKO SHINTA</h2>";

// Cari akun admin
$stmt = $pdo->prepare(
    "SELECT * FROM users WHERE username = ? LIMIT 1"
);

$stmt->execute(['admin']);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("GAGAL: Username admin tidak ditemukan di database.");
}

echo "1. Username admin ditemukan.<br>";

// Buat password baru
$passwordBaru = 'Admin123!';

$hash = password_hash(
    $passwordBaru,
    PASSWORD_DEFAULT
);

// Simpan password baru
$update = $pdo->prepare(
    "UPDATE users SET password = ? WHERE username = ?"
);

$update->execute([$hash, 'admin']);

// Ambil ulang data dari database
$cek = $pdo->prepare(
    "SELECT password FROM users WHERE username = ?"
);

$cek->execute(['admin']);

$data = $cek->fetch(PDO::FETCH_ASSOC);

// Uji password
if (password_verify($passwordBaru, $data['password'])) {

    echo "2. Password berhasil disimpan.<br>";
    echo "3. Verifikasi password berhasil.<br>";
    echo "<h3 style='color:green'>SILAKAN COBA LOGIN!</h3>";

} else {

    echo "<h3 style='color:red'>PASSWORD MASIH GAGAL!</h3>";

}

?>