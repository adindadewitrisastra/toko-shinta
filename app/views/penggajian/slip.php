<h1>Slip Gaji Saya</h1>

<div class="panel">

    <h2>Riwayat Slip Gaji</h2>

    <div class="scroll">

        <table>

            <tr>
                <th>Periode</th>
                <th>Nama</th>
                <th>NIK</th>
                <th>Gaji Pokok</th>
                <th>Tunjangan</th>
                <th>Lembur</th>
                <th>Potongan</th>
                <th>Gaji Bersih</th>
            </tr>

            <?php foreach ($data as $row): ?>

            <tr>

                <td>
                    <?= e($row['bulan']) ?>/<?= e($row['tahun']) ?>
                </td>

                <td><?= e($row['nama']) ?></td>

                <td><?= e($row['nik']) ?></td>

                <td><?= rupiah($row['gaji_pokok']) ?></td>

                <td><?= rupiah($row['tunjangan']) ?></td>

                <td><?= rupiah($row['upah_lembur']) ?></td>

                <td><?= rupiah($row['potongan']) ?></td>

                <td>
                    <b><?= rupiah($row['gaji_bersih']) ?></b>
                </td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

    <br>

    <button onclick="window.print()">
        Cetak Slip Gaji
    </button>

</div>