<h1>Workflow Builder Approval Cuti</h1>

<div class="card">
    <h3>Tambah Rule Approval Cuti</h3>
    <form method="post" action="<?= url('/approval-workflow-builder/rule') ?>">
        <?= csrf_field() ?>

        <label>Nama Rule</label>
        <input type="text" name="nama_rule" placeholder="Contoh: Cuti Dosen Biasa" required>

        <label>Tipe Pegawai</label>
        <select name="tipe_pegawai" required>
            <option value="tendik">Tendik</option>
            <option value="dosen">Dosen</option>
        </select>

        <label>Berlaku untuk Jabatan Struktural Tertentu</label>
        <select name="jabatan_struktural_id">
            <option value="">Semua / Tidak spesifik</option>
            <?php foreach ($jabatan as $j): ?>
                <option value="<?= e($j['id']) ?>"><?= e($j['nama_jabatan']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Berlaku untuk Unit Kerja Tertentu</label>
        <select name="unit_kerja_id">
            <option value="">Semua / Tidak spesifik</option>
            <?php foreach ($units as $u): ?>
                <option value="<?= e($u['id']) ?>"><?= e($u['nama_unit']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Status</label>
        <select name="aktif">
            <option value="ya">Aktif</option>
            <option value="tidak">Tidak Aktif</option>
        </select>

        <button class="btn" type="submit">Tambah Rule</button>
    </form>
</div>

<div class="card">
    <h3>Tambah Step Approval</h3>
    <form method="post" action="<?= url('/approval-workflow-builder/step') ?>">
        <?= csrf_field() ?>

        <label>Rule</label>
        <select name="rule_id" required>
            <?php foreach ($rules as $rule): ?>
                <option value="<?= e($rule['id']) ?>"><?= e($rule['nama_rule']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Urutan</label>
        <input type="number" name="urutan" value="1" min="1" required>

        <label>Tipe Approver</label>
        <select name="approver_type" required>
            <option value="jabatan_struktural">Berdasarkan Jabatan Struktural</option>
            <option value="role">Berdasarkan Role</option>
            <option value="user">User Spesifik</option>
        </select>

        <label>Approver Jabatan Struktural</label>
        <select name="approver_jabatan_struktural_id">
            <option value="">Pilih jika tipe approver jabatan</option>
            <?php foreach ($jabatan as $j): ?>
                <option value="<?= e($j['id']) ?>"><?= e($j['nama_jabatan']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Approver Role</label>
        <select name="approver_role_id">
            <option value="">Pilih jika tipe approver role</option>
            <?php foreach ($roles as $r): ?>
                <option value="<?= e($r['id']) ?>"><?= e($r['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Approver User</label>
        <select name="approver_user_id">
            <option value="">Pilih jika tipe approver user</option>
            <?php foreach ($users as $u): ?>
                <option value="<?= e($u['id']) ?>"><?= e($u['name'] . ' - ' . $u['email']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Label Step</label>
        <input type="text" name="label" placeholder="Contoh: Approval Dekan">

        <button class="btn" type="submit">Tambah Step</button>
    </form>
</div>

<div class="card">
    <h3>Daftar Rule</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Rule</th>
                <th>Tipe</th>
                <th>Jabatan Spesifik</th>
                <th>Unit Spesifik</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($rules as $rule): ?>
            <tr>
                <td><?= e($rule['nama_rule']) ?></td>
                <td><?= e($rule['tipe_pegawai']) ?></td>
                <td><?= e($rule['nama_jabatan'] ?: '-') ?></td>
                <td><?= e($rule['nama_unit'] ?: '-') ?></td>
                <td><?= e($rule['aktif']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <h3>Daftar Step Approval</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Rule</th>
                <th>Urutan</th>
                <th>Tipe</th>
                <th>Approver</th>
                <th>Label</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($steps as $s): ?>
            <?php
                $approver = '-';
                if ($s['approver_type'] === 'jabatan_struktural') $approver = $s['approver_jabatan'];
                if ($s['approver_type'] === 'role') $approver = $s['approver_role'];
                if ($s['approver_type'] === 'user') $approver = $s['approver_user'];
            ?>
            <tr>
                <td><?= e($s['nama_rule']) ?></td>
                <td><?= e($s['urutan']) ?></td>
                <td><?= e($s['approver_type']) ?></td>
                <td><?= e($approver) ?></td>
                <td><?= e($s['label']) ?></td>
                <td>
                    <form method="post" action="<?= url('/approval-workflow-builder/delete-step') ?>" style="display:inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= e($s['id']) ?>">
                        <button class="btn" type="submit" onclick="return confirm('Hapus step ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
