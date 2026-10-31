<?php

class AbsensiController {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function index() {

        require_once __DIR__ . '/../models/Absensi.php';
        require_once __DIR__ . '/../models/Karyawan.php';

        $model = new Absensi($this->db);

        $modelKaryawan = new Karyawan($this->db);

        $karyawan = $modelKaryawan->aktif();

        // Menyimpan absensi
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $model->simpan($_POST);

            flash("Data absensi berhasil disimpan!");

            redirect("index.php?page=absensi");

        }

        $data = $model->all();

        require __DIR__ . '/../views/absensi/index.php';

    }

}