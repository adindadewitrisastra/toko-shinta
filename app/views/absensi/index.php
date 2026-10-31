<h1>Data Absensi Karyawan</h1>

<div class="panel">

    <h2>Input Absensi Bulanan</h2>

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

        <label>
            Jumlah Hadir

            <input type="number" name="hadir" min="0" value="0">
        </label>

        <label>
            Izin

            <input type="number" name="izin" min="0" value="0">
        </label>

        <label>
            Sakit

            <input type="number" name="sakit" min="0" value="0">
        </label>

        <label>
            Alpa

            <input type="number" name="alpa" min="0" value="0">
        </label>

        <label>
            Jam Lembur

            <input
                type="number"
                name="jam_lembur"
                min="0"
                step="0.5"
                value="0"
            >
        </label>

        <button type="submit">
            Simpan Absensi
        </button>

    </form>

</div>

<div class="panel">

    <h2>Riwayat Absensi</h2>

    <div class="scroll">

        <table>

            <tr>
                <th>Nama</th>
                <th>Bulan</th>
                <th>Tahun</th>
                <th>Hadir</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Alpa</th>
                <th>Lembur</th>
            </tr>

            <?php foreach ($data as $row): ?>

            <tr>

                <td><?= e($row['nama']) ?></td>

                <td><?= e($row['bulan']) ?></td>

                <td><?= e($row['tahun']) ?></td>

                <td><?= e($row['hadir']) ?></td>

                <td><?= e($row['izin']) ?></td>

                <td><?= e($row['sakit']) ?></td>

                <td><?= e($row['alpa']) ?></td>

                <td><?= e($row['jam_lembur']) ?></td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>