<h1>Kasbon Karyawan</h1>

<div class="panel">

    <h2>Tambah Kasbon</h2>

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
            Tanggal Kasbon

            <input
                type="date"
                name="tanggal"
                value="<?= date('Y-m-d') ?>"
                required
            >
        </label>

        <label>
            Jumlah Kasbon

            <input
                type="number"
                name="jumlah"
                min="1"
                required
            >
        </label>

        <label>
            Keterangan

            <input
                type="text"
                name="keterangan"
            >
        </label>

        <button type="submit">
            Simpan Kasbon
        </button>

    </form>

</div>

<div class="panel">

    <h2>Daftar Kasbon</h2>

    <div class="scroll">

        <table>

            <tr>
                <th>Nama Karyawan</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
                <th>Status</th>
            </tr>

            <?php foreach ($data as $row): ?>

            <tr>

                <td><?= e($row['nama']) ?></td>

                <td><?= e($row['tanggal']) ?></td>

                <td><?= rupiah($row['jumlah']) ?></td>

                <td><?= e($row['keterangan']) ?></td>

                <td><?= e($row['status']) ?></td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>