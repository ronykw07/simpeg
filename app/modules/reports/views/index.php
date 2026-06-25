<?php
$filters = $filters ?? [];
$reportTypes = $reportTypes ?? [];
$statusOptions = $statusOptions ?? [];
$summary = $summary ?? [];
$breakdowns = $breakdowns ?? [];
$table = $table ?? ['title' => 'Laporan', 'headers' => [], 'rows' => []];
$unitKerjaOptions = $unitKerjaOptions ?? [];
$unitMahasiswaOptions = $unitMahasiswaOptions ?? [];
$exportUrl = url('/reports/export') . '?' . http_build_query(array_filter($filters, static fn ($value) => $value !== '' && $value !== null && $value !== 0));

$badgeClass = static function (string $status): string {
    return match ($status) {
        'disetujui', 'disetujui_hr', 'selesai' => 'success',
        'ditolak', 'dibatalkan' => 'danger',
        'revisi' => 'warning',
        'diproses', 'verifikasi_admin', 'disetujui_atasan' => 'primary',
        'diajukan', 'dijawab' => 'info',
        'draft' => 'secondary',
        default => 'light text-dark',
    };
};
?>

<style>
    .report-filter .form-label { font-weight: 600; color: #3f4254; }
    .report-summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 16px; }
    .report-stat { border: 1px solid #edf0f5; border-radius: 8px; background: #fff; }
    .report-stat .card-body { display: flex; gap: 14px; align-items: center; }
    .report-icon { width: 48px; height: 48px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; }
    .report-breakdown { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; }
</style>

<div class="card card-round report-filter mb-4">
    <div class="card-body">
        <form method="get" action="<?= url('/reports') ?>" class="row g-3 align-items-end">
            <div class="col-lg-3 col-md-6">
                <label class="form-label" for="type">Jenis Laporan</label>
                <select class="form-select form-control" id="type" name="type">
                    <?php foreach ($reportTypes as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= ($filters['type'] ?? 'overview') === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-2 col-md-6">
                <label class="form-label" for="date_from">Dari Tanggal</label>
                <input class="form-control" type="date" id="date_from" name="date_from" value="<?= e($filters['date_from'] ?? '') ?>">
            </div>
            <div class="col-lg-2 col-md-6">
                <label class="form-label" for="date_to">Sampai Tanggal</label>
                <input class="form-control" type="date" id="date_to" name="date_to" value="<?= e($filters['date_to'] ?? '') ?>">
            </div>
            <div class="col-lg-2 col-md-6">
                <label class="form-label" for="status">Status</label>
                <select class="form-select form-control" id="status" name="status">
                    <option value="">Semua Status</option>
                    <?php foreach ($statusOptions as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= ($filters['status'] ?? '') === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label" for="unit_kerja_id">Unit Kerja</label>
                <select class="form-select form-control" id="unit_kerja_id" name="unit_kerja_id">
                    <option value="0">Semua Unit Kerja</option>
                    <?php foreach ($unitKerjaOptions as $unit): ?>
                        <option value="<?= (int)$unit['id'] ?>" <?= (int)($filters['unit_kerja_id'] ?? 0) === (int)$unit['id'] ? 'selected' : '' ?>><?= e($unit['nama_unit']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label" for="unit_mahasiswa_id">Unit Mahasiswa</label>
                <select class="form-select form-control" id="unit_mahasiswa_id" name="unit_mahasiswa_id">
                    <option value="0">Semua Unit Mahasiswa</option>
                    <?php foreach ($unitMahasiswaOptions as $unit): ?>
                        <option value="<?= (int)$unit['id'] ?>" <?= (int)($filters['unit_mahasiswa_id'] ?? 0) === (int)$unit['id'] ? 'selected' : '' ?>><?= e($unit['nama_unit']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-9 col-md-6 d-flex gap-2 justify-content-md-end">
                <a class="btn btn-light" href="<?= url('/reports') ?>">
                    <i class="fas fa-undo me-1"></i> Reset
                </a>
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-filter me-1"></i> Terapkan
                </button>
                <a class="btn btn-success" href="<?= e($exportUrl) ?>">
                    <i class="fas fa-file-csv me-1"></i> Export CSV
                </a>
            </div>
        </form>
    </div>
</div>

<div class="report-summary mb-4">
    <?php foreach ($summary as $item): ?>
        <div class="card report-stat">
            <div class="card-body">
                <span class="report-icon bg-<?= e($item['color']) ?>">
                    <i class="<?= e($item['icon']) ?>"></i>
                </span>
                <div>
                    <p class="card-category mb-1"><?= e($item['label']) ?></p>
                    <h3 class="card-title mb-0"><?= e(number_format((int)$item['total'], 0, ',', '.')) ?></h3>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="report-breakdown mb-4">
    <?php foreach ($breakdowns as $title => $items): ?>
        <div class="card card-round h-100">
            <div class="card-header">
                <div class="card-title mb-0"><?= e($title) ?></div>
            </div>
            <div class="card-body">
                <?php if (empty($items)): ?>
                    <span class="text-muted">Belum ada data.</span>
                <?php endif; ?>
                <?php foreach ($items as $item): ?>
                    <div class="d-flex align-items-center justify-content-between border-bottom py-2">
                        <span class="badge bg-<?= e($badgeClass((string)$item['status'])) ?>"><?= e($item['label']) ?></span>
                        <strong><?= e(number_format((int)$item['total'], 0, ',', '.')) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card card-round">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <div class="card-title mb-0"><?= e($table['title'] ?? 'Detail Laporan') ?></div>
            <small class="text-muted">Data mengikuti filter periode dan pilihan laporan.</small>
        </div>
        <a class="btn btn-sm btn-success" href="<?= e($exportUrl) ?>">
            <i class="fas fa-download me-1"></i> Unduh CSV
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="display table table-striped table-hover js-datatable align-middle">
                <thead>
                    <tr>
                        <th class="no-col">No</th>
                        <?php foreach (($table['headers'] ?? []) as $header): ?>
                            <th><?= e($header) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (($table['rows'] ?? []) as $index => $row): ?>
                        <tr>
                            <td><?= e($index + 1) ?></td>
                            <?php foreach ($row as $cell): ?>
                                <td><?= e($cell) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($table['rows'])): ?>
                        <tr>
                            <td colspan="<?= count($table['headers'] ?? []) + 1 ?>" class="text-center text-muted py-4">Belum ada data untuk filter ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
