<h1>Laporan Penggajian</h1>

<div class="panel">

    <h2>Filter Laporan</h2>

    <form method="GET" class="inline">

        <input
            type="hidden"
            name="page"
            value="laporan"
        >

        <label>
            Bulan

            <input
                type="number"
                name="bulan"
                min="1"
                max="12"
                value="<?= e($bulan) ?>"
            >
        </label>

        <label>
            Tahun

            <input
                type="number"
                name="tahun"
                value="<?= e($tahun) ?>"
            >
        </label>

        <button type="submit">
            Tampilkan
        </button>

        <a
            class="button"
            href="?page=laporan&bulan=<?= $bulan ?>&tahun=<?= $tahun ?>&csv=1"
        >
            Export CSV
        </a>

    </form>

</div>

<div class="panel">

    <h2>Data Laporan Gaji</h2>

    <div class="scroll">

        <table>

            <tr>
                <th>NIK</th>
                <th>Nama</th>
                <th>Gaji Pokok</th>
                <th>Tunjangan</th>
                <th>Lembur</th>
                <th>Potongan</th>
                <th>Gaji Bersih</th>
            </tr>

            <?php foreach ($data as $row): ?>

            <tr>

                <td><?= e($row['nik']) ?></td>

                <td><?= e($row['nama']) ?></td>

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

</div>