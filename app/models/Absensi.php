<?php

class Absensi {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Menyimpan absensi
    public function simpan($data) {

        $sql = "INSERT INTO absensi
                (karyawan_id,bulan,tahun,hadir,
                izin,sakit,alpa,jam_lembur)
                VALUES (?,?,?,?,?,?,?,?)

                ON DUPLICATE KEY UPDATE
                hadir=VALUES(hadir),
                izin=VALUES(izin),
                sakit=VALUES(sakit),
                alpa=VALUES(alpa),
                jam_lembur=VALUES(jam_lembur)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $data['karyawan_id'],
            $data['bulan'],
            $data['tahun'],
            $data['hadir'],
            $data['izin'],
            $data['sakit'],
            $data['alpa'],
            $data['jam_lembur']
        ]);

    }

    // Menampilkan semua absensi
    public function all() {

        $sql = "SELECT absensi.*, karyawan.nama
                FROM absensi
                JOIN karyawan
                ON absensi.karyawan_id=karyawan.id
                ORDER BY tahun DESC, bulan DESC";

        return $this->db->query($sql)->fetchAll();

    }

    // Mengambil absensi sesuai periode
    public function periode($id, $bulan, $tahun) {

        $stmt = $this->db->prepare(
            "SELECT * FROM absensi
             WHERE karyawan_id=?
             AND bulan=?
             AND tahun=?"
        );

        $stmt->execute([$id, $bulan, $tahun]);

        return $stmt->fetch();

    }

}