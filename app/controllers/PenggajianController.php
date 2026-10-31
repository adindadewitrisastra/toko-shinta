<?php

class PenggajianController {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Halaman penggajian admin
    public function index() {

        require_once __DIR__ . '/../models/Penggajian.php';
        require_once __DIR__ . '/../models/Karyawan.php';

        $model = new Penggajian($this->db);

        $modelKaryawan = new Karyawan($this->db);

        $karyawan = $modelKaryawan->aktif();

        $pesan = null;

        // Proses gaji
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            try {

                $hasil = $model->proses(
                    (int)$_POST['karyawan_id'],
                    (int)$_POST['bulan'],
                    (int)$_POST['tahun']
                );

                $pesan = "Gaji berhasil diproses: "
                    . rupiah($hasil);

            } catch (Throwable $e) {

                $pesan = "Gagal memproses penggajian.";

            }

        }

        $data = $model->all();

        require __DIR__ . '/../views/penggajian/index.php';

    }

    // Slip gaji karyawan
    public function slip() {

        require_once __DIR__ . '/../models/Penggajian.php';

        $id = (int)($_SESSION['user']['karyawan_id'] ?? 0);

        $model = new Penggajian($this->db);

        $data = $model->milikKaryawan($id);

        require __DIR__ . '/../views/penggajian/slip.php';

    }

}