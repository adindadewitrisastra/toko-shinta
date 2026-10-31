<?php

class Penggajian {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Proses perhitungan gaji
    public function proses($id, $bulan, $tahun) {

        // Mengambil data karyawan
        $stmt = $this->db->prepare(
            "SELECT * FROM karyawan WHERE id=?"
        );

        $stmt->execute([$id]);

        $karyawan = $stmt->fetch();

        if (!$karyawan) {
            throw new Exception("Karyawan tidak ditemukan.");
        }

        // Mengambil jam lembur
        $stmt = $this->db->prepare(
            "SELECT jam_lembur FROM absensi
             WHERE karyawan_id=?
             AND bulan=?
             AND tahun=?"
        );

        $stmt->execute([$id, $bulan, $tahun]);

        $absensi = $stmt->fetch();

        $jamLembur = $absensi
            ? $absensi['jam_lembur']
            : 0;

        $upahLembur =
            $jamLembur * $karyawan['tarif_lembur'];

        // Menghitung kasbon pada periode tersebut
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(jumlah),0)
             FROM kasbon
             WHERE karyawan_id=?
             AND status='Belum dipotong'
             AND MONTH(tanggal)=?
             AND YEAR(tanggal)=?"
        );

        $stmt->execute([$id, $bulan, $tahun]);

        $potongan = $stmt->fetchColumn();

        // Menghitung gaji bersih
        $gajiBersih =
            $karyawan['gaji_pokok']
            + $karyawan['tunjangan']
            + $upahLembur
            - $potongan;

        // Menyimpan hasil penggajian
        $sql = "INSERT INTO penggajian
                (karyawan_id,bulan,tahun,gaji_pokok,
                tunjangan,upah_lembur,potongan,gaji_bersih)
                VALUES (?,?,?,?,?,?,?,?)

                ON DUPLICATE KEY UPDATE
                gaji_pokok=VALUES(gaji_pokok),
                tunjangan=VALUES(tunjangan),
                upah_lembur=VALUES(upah_lembur),
                potongan=VALUES(potongan),
                gaji_bersih=VALUES(gaji_bersih)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $id,
            $bulan,
            $tahun,
            $karyawan['gaji_pokok'],
            $karyawan['tunjangan'],
            $upahLembur,
            $potongan,
            $gajiBersih
        ]);

        // Tandai kasbon sebagai sudah dipotong
        $stmt = $this->db->prepare(
            "UPDATE kasbon
             SET status='Sudah dipotong'
             WHERE karyawan_id=?
             AND status='Belum dipotong'
             AND MONTH(tanggal)=?
             AND YEAR(tanggal)=?"
        );

        $stmt->execute([$id, $bulan, $tahun]);

        return $gajiBersih;

    }

    // Semua riwayat penggajian
    public function all() {

        $sql = "SELECT penggajian.*, karyawan.nama, karyawan.nik
                FROM penggajian
                JOIN karyawan
                ON penggajian.karyawan_id=karyawan.id
                ORDER BY tahun DESC, bulan DESC";

        return $this->db->query($sql)->fetchAll();

    }

    // Slip gaji milik karyawan
    public function milikKaryawan($id) {

        $stmt = $this->db->prepare(
            "SELECT penggajian.*, karyawan.nama,
                    karyawan.nik, karyawan.jabatan
             FROM penggajian
             JOIN karyawan
             ON penggajian.karyawan_id=karyawan.id
             WHERE penggajian.karyawan_id=?
             ORDER BY tahun DESC, bulan DESC"
        );

        $stmt->execute([$id]);

        return $stmt->fetchAll();

    }

}