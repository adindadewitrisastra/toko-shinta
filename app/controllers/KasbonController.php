<?php

class KasbonController {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function index() {

        require_once __DIR__ . '/../models/Karyawan.php';

        $model = new Karyawan($this->db);

        $karyawan = $model->aktif();

        // Menyimpan kasbon
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $stmt = $this->db->prepare(
                "INSERT INTO kasbon
                (karyawan_id,tanggal,jumlah,keterangan)
                VALUES (?,?,?,?)"
            );

            $stmt->execute([
                $_POST['karyawan_id'],
                $_POST['tanggal'],
                $_POST['jumlah'],
                $_POST['keterangan']
            ]);

            flash("Kasbon berhasil dicatat!");

            redirect("index.php?page=kasbon");

        }

        // Menampilkan kasbon
        $data = $this->db->query(
            "SELECT kasbon.*, karyawan.nama
             FROM kasbon
             JOIN karyawan
             ON kasbon.karyawan_id=karyawan.id
             ORDER BY tanggal DESC"
        )->fetchAll();

        require __DIR__ . '/../views/kasbon/index.php';

    }

}