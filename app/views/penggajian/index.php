<h1>Penggajian Karyawan</h1>

<div class="panel">

    <h2>Proses Penggajian</h2>

    <?php if ($pesan): ?>

        <div class="notice">
            <?= e($pesan) ?>
        </div>

    <?php endif; ?>

    <form method="POST" class="grid">

        <label>
            Nama Karyawan

            <select name="karyawan_id" required>

                <?php foreach ($karyawan as $row): ?>

                    <option value="<?= $row['id'] ?>">
                        <?= e($row['nama']) ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </label>

        <label>
            Bulan

            <select name="bulan">

                <?php for ($i = 1; $i <= 12; $i++): ?>

                    <option value="<?= $i ?>">
                        <?= $i ?>
                    </option>

                <?php endfor; ?>

            </select>
        </label>

        <label>
            Tahun

            <input
                type="number"
                name="tahun"
                value="<?= date('Y') ?>"
                required
            >
        </label>

        <button type="submit">
            Hitung dan Simpan Gaji
        </button>

    </form>

</div>

<div class="panel">

    <h2>Riwayat Penggajian</h2>

    <div class="scroll">

        <table>

            <tr>
                <th>NIK</th>
                <th>Nama</th>
                <th>Periode</th>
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

                <td>
                    <?= e($row['bulan']) ?>/<?= e($row['tahun']) ?>
                </td>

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