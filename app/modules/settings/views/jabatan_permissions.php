<h1>Permission Jabatan Struktural</h1>

<div class="card">
    <p>Gunakan halaman ini untuk memberi akses modul berdasarkan jabatan struktural. Contoh: dosen yang menjabat Kepala Biro Kemahasiswaan otomatis bisa mengelola proposal mahasiswa.</p>
</div>

<?php foreach ($jabatan as $j): ?>
    <div class="card">
        <h3><?= e($j['nama_jabatan']) ?> <span class="badge"><?= e($j['level_jabatan']) ?></span></h3>

        <form method="post" action="<?= url('/jabatan-permissions') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="jabatan_struktural_id" value="<?= e($j['id']) ?>">

            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px">
                <?php foreach ($permissions as $permission): ?>
                    <?php
                        $checked = in_array($permission['id'], $selected[$j['id']] ?? [], true) ? 'checked' : '';
                    ?>
                    <label style="background:#f7f8fb;padding:8px;border-radius:6px">
                        <input type="checkbox" name="permission_ids[]" value="<?= e($permission['id']) ?>" <?= $checked ?>>
                        <?= e($permission['module'] . '.' . $permission['action']) ?>
                        <br><small><?= e($permission['label']) ?></small>
                    </label>
                <?php endforeach; ?>
            </div>

            <br>
            <button class="btn" type="submit">Simpan Permission Jabatan</button>
        </form>
    </div>
<?php endforeach; ?>
