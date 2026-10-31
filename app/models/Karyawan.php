<?php

class Karyawan {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Mengambil semua data karyawan
    public function all() {

        $sql = "SELECT * FROM karyawan ORDER BY nama";

        return $this->db->query($sql)->fetchAll();

    }

    // Mengambil karyawan aktif
    public function aktif() {

        $sql = "SELECT * FROM karyawan
                WHERE status='Aktif'
                ORDER BY nama";

        return $this->db->query($sql)->fetchAll();

    }

    // Mencari karyawan berdasarkan ID
    public function find($id) {

        $stmt = $this->db->prepare(
            "SELECT * FROM karyawan WHERE id=?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch();

    }

    // Menambah atau mengedit karyawan
    public function save($data) {

        if (!empty($data['id'])) {

            $sql = "UPDATE karyawan SET
                    nik=?,
                    nama=?,
                    jabatan=?,
                    gaji_pokok=?,
                    tunjangan=?,
                    tarif_lembur=?,
                    no_rekening=?,
                    status=?
                    WHERE id=?";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                $data['nik'],
                $data['nama'],
                $data['jabatan'],
                $data['gaji_pokok'],
                $data['tunjangan'],
                $data['tarif_lembur'],
                $data['no_rekening'],
                $data['status'],
                $data['id']
            ]);

        } else {

            $sql = "INSERT INTO karyawan
                    (nik,nama,jabatan,gaji_pokok,
                    tunjangan,tarif_lembur,no_rekening,status)
                    VALUES (?,?,?,?,?,?,?,?)";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                $data['nik'],
                $data['nama'],
                $data['jabatan'],
                $data['gaji_pokok'],
                $data['tunjangan'],
                $data['tarif_lembur'],
                $data['no_rekening'],
                $data['status']
            ]);

        }

    }

    // Menonaktifkan karyawan
    public function nonaktifkan($id) {

        $stmt = $this->db->prepare(
            "UPDATE karyawan
             SET status='Nonaktif'
             WHERE id=?"
        );

        $stmt->execute([$id]);

    }

}