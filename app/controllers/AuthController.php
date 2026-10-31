<?php

class AuthController {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function login() {

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $stmt = $this->db->prepare(
                "SELECT * FROM users WHERE username = ? LIMIT 1"
            );

            $stmt->execute([$username]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {

                $error = "PEMERIKSAAN: Username tidak ditemukan.";

            } elseif (
                !password_verify($password, $user['password'])
            ) {

                $error = "PEMERIKSAAN: Password tidak cocok.";

            } else {

                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role'],
                    'karyawan_id' => $user['karyawan_id']
                ];

                redirect("index.php?page=dashboard");

            }
        }

        require __DIR__ . '/../views/login/index.php';
    }
}