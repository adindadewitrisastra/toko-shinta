<?php

class LaporanController {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function index() {

        $bulan = (int)($_GET['bulan'] ?? date('n'));

        $tahun = (int)($_GET['tahun'] ?? date('Y'));

        $stmt = $this->db->prepare(
            "SELECT penggajian.*, karyawan.nama, karyawan.nik
             FROM penggajian
             JOIN karyawan
             ON penggajian.karyawan_id=karyawan.id
             WHERE bulan=? AND tahun=?
             ORDER BY karyawan.nama"
        );

        $stmt->execute([$bulan, $tahun]);

        $data = $stmt->fetchAll();

        // Ekspor laporan CSV
        if (isset($_GET['csv'])) {

            header('Content-Type: text/csv; charset=utf-8');

            header(
                "Content-Disposition: attachment; filename=laporan-gaji.csv"
            );

            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, [
                'NIK',
                'Nama',
                'Gaji Pokok',
                'Tunjangan',
                'Lembur',
                'Potongan',
                'Gaji Bersih'
            ]);

            foreach ($data as $r) {

                fputcsv($file, [
                    $r['nik'],
                    $r['nama'],
                    $r['gaji_pokok'],
                    $r['tunjangan'],
                    $r['upah_lembur'],
                    $r['potongan'],
                    $r['gaji_bersih']
                ]);

            }

            fclose($file);

            exit;

        }

        require __DIR__ . '/../views/laporan/index.php';

    }

}