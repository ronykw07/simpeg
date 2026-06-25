<h1>Role Tambahan User</h1>

<div class="card">
    <h3>Tambah Role Tambahan</h3>
    <form method="post" action="<?= url('/user-additional-roles') ?>">
        <?= csrf_field() ?>

        <label>User</label>
        <select name="user_id" required>
            <?php foreach ($users as $user): ?>
                <option value="<?= e($user['id']) ?>"><?= e($user['name'] . ' - ' . $user['email']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Role Tambahan</label>
        <select name="role_id" required>
            <?php foreach ($roles as $role): ?>
                <option value="<?= e($role['id']) ?>"><?= e($role['name'] . ' (' . $role['slug'] . ')') ?></option>
            <?php endforeach; ?>
        </select>

        <label>Tanggal Mulai</label>
        <input type="date" name="start_date">

        <label>Tanggal Selesai</label>
        <input type="date" name="end_date">

        <button class="btn" type="submit">Simpan</button>
    </form>
</div>

<div class="card">
    <h3>Daftar Role Tambahan</h3>
    <table class="table">
        <thead>
            <tr>
                <th>User</th>
                <th>Role</th>
                <th>Periode</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($assignments as $a): ?>
            <tr>
                <td><?= e($a['user_name']) ?></td>
                <td><?= e($a['role_name'] . ' (' . $a['role_slug'] . ')') ?></td>
                <td><?= e(($a['start_date'] ?: '-') . ' s/d ' . ($a['end_date'] ?: '-')) ?></td>
                <td><?= e($a['status']) ?></td>
                <td>
                    <?php if ($a['status'] === 'active'): ?>
                        <form method="post" action="<?= url('/user-additional-roles/delete') ?>" style="display:inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= e($a['id']) ?>">
                            <button class="btn" type="submit" onclick="return confirm('Nonaktifkan role tambahan ini?')">Nonaktifkan</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
