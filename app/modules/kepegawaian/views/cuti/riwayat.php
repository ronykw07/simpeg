<?php
$monthTime = strtotime(($month ?? date('Y-m')) . '-01');
$monthLabel = date('F Y', $monthTime);
$prevMonth = date('Y-m', strtotime('-1 month', $monthTime));
$nextMonth = date('Y-m', strtotime('+1 month', $monthTime));
$daysInMonth = (int)date('t', $monthTime);
$firstDay = (int)date('N', $monthTime);
$cutiByDate = [];

foreach ($calendarItems ?? [] as $item) {
    $start = strtotime($item['tanggal_mulai']);
    $end = strtotime($item['tanggal_selesai']);
    for ($day = $start; $day <= $end; $day = strtotime('+1 day', $day)) {
        if (date('Y-m', $day) !== ($month ?? date('Y-m'))) {
            continue;
        }
        $key = date('Y-m-d', $day);
        $cutiByDate[$key][] = $item;
    }
}

$statusBadge = static function (?string $status): string {
    $status = (string)$status;
    $map = [
        'diajukan' => 'warning',
        'disetujui_atasan' => 'info',
        'disetujui_hr' => 'success',
        'ditolak' => 'danger',
        'dibatalkan' => 'secondary',
        'approved' => 'success',
        'rejected' => 'danger',
        'pending' => 'warning',
    ];
    $label = [
        'diajukan' => 'Diajukan',
        'disetujui_atasan' => 'Approval 1',
        'disetujui_hr' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'dibatalkan' => 'Dibatalkan',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'pending' => 'Menunggu',
    ][$status] ?? ($status ? ucwords(str_replace('_', ' ', $status)) : '-');

    return '<span class="badge bg-' . ($map[$status] ?? 'secondary') . '">' . e($label) . '</span>';
};

$approvalText = static function (?string $label, ?string $status) use ($statusBadge): string {
    if (!$label && !$status) {
        return '<span class="text-muted">Belum ada</span>';
    }
    return '<div class="fw-semibold">' . e($label ?: 'Approval') . '</div><div class="mt-1">' . $statusBadge($status) . '</div>';
};
?>

<div class="row">
    <div class="col-12">
        <div class="card app-card-soft mb-4">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h4 class="card-title mb-1">Kalender Cuti Pegawai</h4>
                    <p class="text-muted mb-0"><?= e($isBiro ? 'Menampilkan semua riwayat cuti tendik dan dosen.' : 'Menampilkan riwayat cuti akun pegawai Anda.') ?></p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a class="btn btn-outline-primary btn-sm" href="<?= url('/riwayat-cuti?bulan=' . $prevMonth) ?>"><i class="fas fa-chevron-left me-1"></i>Sebelumnya</a>
                    <form method="get" action="<?= url('/riwayat-cuti') ?>" class="d-flex gap-2">
                        <input type="month" name="bulan" class="form-control form-control-sm" value="<?= e($month) ?>">
                        <button class="btn btn-primary btn-sm" type="submit">Tampilkan</button>
                    </form>
                    <a class="btn btn-outline-primary btn-sm" href="<?= url('/riwayat-cuti?bulan=' . $nextMonth) ?>">Berikutnya<i class="fas fa-chevron-right ms-1"></i></a>
                </div>
            </div>
            <div class="card-body">
                <div class="leave-calendar">
                    <?php foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $dayName): ?>
                        <div class="leave-calendar-head"><?= e($dayName) ?></div>
                    <?php endforeach; ?>

                    <?php for ($blank = 1; $blank < $firstDay; $blank++): ?>
                        <div class="leave-calendar-day is-empty"></div>
                    <?php endfor; ?>

                    <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
                        <?php $dateKey = date('Y-m-', $monthTime) . str_pad((string)$day, 2, '0', STR_PAD_LEFT); ?>
                        <div class="leave-calendar-day <?= !empty($cutiByDate[$dateKey]) ? 'has-leave' : '' ?>">
                            <div class="leave-date-number"><?= $day ?></div>
                            <?php foreach (array_slice($cutiByDate[$dateKey] ?? [], 0, 3) as $leave): ?>
                                <div class="leave-chip" title="<?= e($leave['nama'] . ' - ' . $leave['jenis_cuti']) ?>">
                                    <span><?= e($leave['nama']) ?></span>
                                </div>
                            <?php endforeach; ?>
                            <?php if (count($cutiByDate[$dateKey] ?? []) > 3): ?>
                                <small class="text-muted">+<?= count($cutiByDate[$dateKey]) - 3 ?> lainnya</small>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card app-card-soft">
            <div class="card-header">
                <h4 class="card-title mb-1">Daftar Riwayat Cuti</h4>
                <p class="text-muted mb-0">Data approval 1, approval 2, dan tanggal approval mengikuti log approval cuti.</p>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle js-datatable">
                        <thead>
                        <tr>
                            <th>Nama Pegawai</th>
                            <th>Jabatan</th>
                            <th>Jenis Cuti</th>
                            <th>Tanggal Cuti</th>
                            <th>Approval 1</th>
                            <th>Approval 2</th>
                            <th>Tanggal Approval</th>
                            <th>Status</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($items)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Belum ada data cuti pada periode ini.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= e($item['nama']) ?></div>
                                    <small class="text-muted"><?= e(($item['tipe_pegawai'] ?? '') === 'dosen' ? 'NIDN' : 'NIP') ?>: <?= e((($item['tipe_pegawai'] ?? '') === 'dosen' ? ($item['nidn'] ?? '') : ($item['nip'] ?? '')) ?: '-') ?></small>
                                </td>
                                <td><?= e($item['jabatan_dosen'] ?: 'Pegawai') ?></td>
                                <td><?= e(ucwords(str_replace('_', ' ', $item['jenis_cuti']))) ?></td>
                                <td>
                                    <div><?= e(tanggal_id($item['tanggal_mulai'])) ?> - <?= e(tanggal_id($item['tanggal_selesai'])) ?></div>
                                    <small class="text-muted"><?= e($item['jumlah_hari']) ?> hari</small>
                                </td>
                                <td><?= $approvalText($item['approval_1'] ?? null, $item['approval_1_status'] ?? null) ?></td>
                                <td><?= $approvalText($item['approval_2'] ?? null, $item['approval_2_status'] ?? null) ?></td>
                                <td>
                                    <div>Approval 1: <?= e(tanggal_id($item['approval_1_tanggal'] ?? null)) ?></div>
                                    <div>Approval 2: <?= e(tanggal_id($item['approval_2_tanggal'] ?? null)) ?></div>
                                </td>
                                <td><?= $statusBadge($item['status'] ?? null) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
