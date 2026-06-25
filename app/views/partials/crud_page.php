<?php
$columns = $columns ?? [];
$fields = $fields ?? [];
$createUrl = $createUrl ?? '#';
$updateUrl = $updateUrl ?? '#';
$deleteUrl = $deleteUrl ?? '#';
$canCreate = $canCreate ?? false;
$canUpdate = $canUpdate ?? false;
$canDelete = $canDelete ?? false;
$customActions = $customActions ?? null;
$emptyMessage = $emptyMessage ?? 'Belum ada data.';
$context = get_defined_vars();
$hasCustomActions = is_callable($customActions);

$renderField = static function (array $field, array $item = [], string $prefix = 'create'): void {
    $name = $field['name'];
    $type = $field['type'] ?? 'text';
    $label = $field['label'] ?? $name;
    $required = !empty($field['required']);
    $value = $item[$name] ?? ($field['default'] ?? '');
    $inputId = $prefix . '-' . $name . '-' . ($item['id'] ?? 'new');

    if ($type === 'hidden') {
        ?>
        <input type="hidden" name="<?= e($name) ?>" value="<?= e($value) ?>">
        <?php
        return;
    }
    ?>
    <div class="form-group px-0">
        <label for="<?= e($inputId) ?>"><?= e($label) ?></label>
        <?php if ($type === 'textarea'): ?>
            <textarea class="form-control" id="<?= e($inputId) ?>" name="<?= e($name) ?>" rows="<?= e($field['rows'] ?? 3) ?>" <?= $required ? 'required' : '' ?>><?= e($value) ?></textarea>
        <?php elseif ($type === 'select'): ?>
            <select class="form-select form-control" id="<?= e($inputId) ?>" name="<?= e($name) ?>" <?= $required ? 'required' : '' ?>>
                <?php if (empty($field['required'])): ?>
                    <option value="">- Pilih -</option>
                <?php endif; ?>
                <?php foreach (($field['options'] ?? []) as $optionValue => $optionLabel): ?>
                    <option value="<?= e($optionValue) ?>" <?= (string)$value === (string)$optionValue ? 'selected' : '' ?>>
                        <?= e($optionLabel) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        <?php else: ?>
            <input
                class="form-control"
                id="<?= e($inputId) ?>"
                type="<?= e($type) ?>"
                name="<?= e($name) ?>"
                value="<?= e($type === 'password' ? '' : $value) ?>"
                <?= $required ? 'required' : '' ?>
                <?= isset($field['step']) ? 'step="' . e($field['step']) . '"' : '' ?>
                <?= isset($field['min']) ? 'min="' . e($field['min']) . '"' : '' ?>
                placeholder="<?= e($field['placeholder'] ?? '') ?>"
            >
        <?php endif; ?>
    </div>
    <?php
};
?>

<?php if (isset($timelineItems)): ?>
    <?php require APP_PATH . '/views/partials/tracking_timeline.php'; ?>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
            <div>
                <h4 class="card-title mb-1"><?= e($title ?? 'Data') ?></h4>
                <p class="card-category mb-0"><?= e($subtitle ?? 'Kelola data pada modul ini.') ?></p>
            </div>
            <?php if ($canCreate): ?>
                <button class="btn btn-primary btn-round" type="button" data-bs-toggle="modal" data-bs-target="#createCrudModal">
                    <i class="fa fa-plus me-1"></i> Tambah
                </button>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="display table table-striped table-hover js-datatable">
                <thead>
                <tr>
                    <?php foreach ($columns as $column): ?>
                        <th class="<?= ($column['key'] ?? '') === 'id' ? 'text-center no-col' : '' ?>">
                            <?= e(($column['key'] ?? '') === 'id' ? 'NO' : $column['label']) ?>
                        </th>
                    <?php endforeach; ?>
                    <?php if ($canUpdate || $canDelete || $hasCustomActions): ?>
                        <th class="text-end table-actions-col">Aksi</th>
                    <?php endif; ?>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $index => $item): ?>
                    <tr>
                        <?php foreach ($columns as $column): ?>
                            <?php if (($column['key'] ?? '') === 'id'): ?>
                                <td class="text-center no-col"><?= e($index + 1) ?></td>
                            <?php else: ?>
                                <?php if (!empty($column['render']) && is_callable($column['render'])): ?>
                                    <td><?= $column['render']($item, $index, $context) ?></td>
                                <?php else: ?>
                                    <?php $value = $item[$column['key']] ?? null; ?>
                                    <td><?= e($value === null || $value === '' ? '-' : $value) ?></td>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <?php if ($canUpdate || $canDelete || $hasCustomActions): ?>
                            <td class="text-end table-actions">
                                <?php if ($hasCustomActions): ?>
                                    <?= $customActions($item, $index, $context) ?>
                                <?php endif; ?>
                                <?php if ($canUpdate): ?>
                                    <button class="btn btn-icon btn-round btn-primary btn-sm" type="button" title="Edit" data-bs-toggle="modal" data-bs-target="#editCrudModal<?= e($item['id']) ?>">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                <?php endif; ?>
                                <?php if ($canDelete): ?>
                                    <form class="d-inline" method="post" action="<?= e($deleteUrl) ?>" onsubmit="return confirm('Hapus data ini?')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                                        <button class="btn btn-icon btn-round btn-danger btn-sm" type="submit" title="Hapus">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="<?= e(count($columns) + (($canUpdate || $canDelete || $hasCustomActions) ? 1 : 0)) ?>" class="text-center text-muted py-4">
                            <?= e($emptyMessage) ?>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($canCreate): ?>
    <div class="modal fade" id="createCrudModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form class="modal-content" method="post" action="<?= e($createUrl) ?>">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title">Tambah <?= e($title ?? 'Data') ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <?php foreach ($fields as $field): ?>
                            <div class="<?= e($field['col'] ?? 'col-md-6') ?>">
                                <?php $renderField($field); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php if ($canUpdate): ?>
    <?php foreach ($items as $item): ?>
        <div class="modal fade" id="editCrudModal<?= e($item['id']) ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <form class="modal-content" method="post" action="<?= e($updateUrl) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit <?= e($title ?? 'Data') ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <?php foreach ($fields as $field): ?>
                                <?php
                                $editField = $field;
                                if (($editField['type'] ?? '') === 'password') {
                                    $editField['required'] = false;
                                    $editField['placeholder'] = $editField['placeholder'] ?? 'Kosongkan jika tidak diubah';
                                }
                                ?>
                                <div class="<?= e($editField['col'] ?? 'col-md-6') ?>">
                                    <?php $renderField($editField, $item, 'edit'); ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
