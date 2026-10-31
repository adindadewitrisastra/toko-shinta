<?php

class KaryawanController {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function index() {

        require_once __DIR__ . '/../models/Karyawan.php';

        $model = new Karyawan($this->db);

        // Menyimpan data
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            try {

                $model->save($_POST);

                flash("Data karyawan berhasil disimpan!");

            } catch (PDOException $e) {

                flash("Gagal menyimpan. Periksa NIK karyawan.");

            }

            redirect("index.php?page=karyawan");

        }

        // Menonaktifkan karyawan
        if (isset($_GET['nonaktif'])) {

            $model->nonaktifkan((int)$_GET['nonaktif']);

            redirect("index.php?page=karyawan");

        }

        // Mengambil data untuk diedit
        $edit = isset($_GET['edit'])
            ? $model->find((int)$_GET['edit'])
            : null;

        // Mengambil seluruh karyawan
        $data = $model->all();

        require __DIR__ . '/../views/karyawan/index.php';

    }

}