<h1>Role Permission Builder</h1>

<div class="card">
    <p>Super Admin dapat mengatur hak akses setiap role tanpa mengubah database manual.</p>
</div>

<?php foreach ($roles as $role): ?>
    <div class="card">
        <h3><?= e($role['name']) ?> <span class="badge"><?= e($role['slug']) ?></span></h3>

        <form method="post" action="<?= url('/role-permissions') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="role_id" value="<?= e($role['id']) ?>">

            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px">
                <?php foreach ($permissions as $permission): ?>
                    <?php
                        $checked = in_array($permission['id'], $selected[$role['id']] ?? [], true) ? 'checked' : '';
                    ?>
                    <label style="background:#f7f8fb;padding:8px;border-radius:6px">
                        <input type="checkbox" name="permission_ids[]" value="<?= e($permission['id']) ?>" <?= $checked ?>>
                        <?= e($permission['module'] . '.' . $permission['action']) ?>
                        <br><small><?= e($permission['label']) ?></small>
                    </label>
                <?php endforeach; ?>
            </div>

            <br>
            <button class="btn" type="submit">Simpan Permission Role</button>
        </form>
    </div>
<?php endforeach; ?>
