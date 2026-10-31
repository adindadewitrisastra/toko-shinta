<?php

class DashboardController {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function index() {

        // Jumlah karyawan aktif
        $jumlahKaryawan = $this->db->query(
            "SELECT COUNT(*) FROM karyawan
             WHERE status='Aktif'"
        )->fetchColumn();

        // Jumlah data penggajian
        $jumlahPenggajian = $this->db->query(
            "SELECT COUNT(*) FROM penggajian"
        )->fetchColumn();

        // Total kasbon belum dipotong
        $totalKasbon = $this->db->query(
            "SELECT COALESCE(SUM(jumlah),0)
             FROM kasbon
             WHERE status='Belum dipotong'"
        )->fetchColumn();

        require __DIR__ . '/../views/dashboard/index.php' ;

    }

}