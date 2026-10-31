<h1>Data Karyawan</h1>

<div class="panel">

    <h2>
        <?= $edit ? 'Edit Karyawan' : 'Tambah Karyawan' ?>
    </h2>

    <form method="POST" class="grid">

        <input
            type="hidden"
            name="id"
            value="<?= e($edit['id'] ?? '') ?>"
        >

        <label>
            NIK

            <input
                type="text"
                name="nik"
                value="<?= e($edit['nik'] ?? '') ?>"
                required
            >
        </label>

        <label>
            Nama Karyawan

            <input
                type="text"
                name="nama"
                value="<?= e($edit['nama'] ?? '') ?>"
                required
            >
        </label>

        <label>
            Jabatan

            <input
                type="text"
                name="jabatan"
                value="<?= e($edit['jabatan'] ?? '') ?>"
            >
        </label>

        <label>
            Gaji Pokok

            <input
                type="number"
                name="gaji_pokok"
                min="0"
                value="<?= e($edit['gaji_pokok'] ?? '0') ?>"
                required
            >
        </label>

        <label>
            Tunjangan

            <input
                type="number"
                name="tunjangan"
                min="0"
                value="<?= e($edit['tunjangan'] ?? '0') ?>"
            >
        </label>

        <label>
            Tarif Lembur per Jam

            <input
                type="number"
                name="tarif_lembur"
                min="0"
                value="<?= e($edit['tarif_lembur'] ?? '0') ?>"
            >
        </label>

        <label>
            Nomor Rekening

            <input
                type="text"
                name="no_rekening"
                value="<?= e($edit['no_rekening'] ?? '') ?>"
            >
        </label>

        <label>
            Status

            <select name="status">

                <option value="Aktif">Aktif</option>

                <option
                    value="Nonaktif"
                    <?= ($edit['status'] ?? '') === 'Nonaktif'
                        ? 'selected'
                        : '' ?>
                >
                    Nonaktif
                </option>

            </select>
        </label>

        <button type="submit">
            Simpan Data
        </button>

    </form>

</div>

<div class="panel">

    <h2>Daftar Karyawan</h2>

    <div class="scroll">

        <table>

            <tr>
                <th>NIK</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Gaji Pokok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            <?php foreach ($data as $row): ?>

            <tr>

                <td><?= e($row['nik']) ?></td>

                <td><?= e($row['nama']) ?></td>

                <td><?= e($row['jabatan']) ?></td>

                <td><?= rupiah($row['gaji_pokok']) ?></td>

                <td><?= e($row['status']) ?></td>

                <td>

                    <a href="?page=karyawan&edit=<?= $row['id'] ?>">
                        Edit
                    </a>

                    |

                    <a
                        href="?page=karyawan&nonaktif=<?= $row['id'] ?>"
                        onclick="return confirm('Nonaktifkan karyawan ini?')"
                    >
                        Nonaktifkan
                    </a>

                </td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>