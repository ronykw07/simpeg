<?php
$statusLabels = [
    'diajukan' => 'Belum Dijawab',
    'diproses' => 'Sedang Dikerjakan',
    'dijawab' => 'Sudah Dijawab',
    'selesai' => 'Selesai Dikerjakan',
];
$badgeClass = static function (?string $status): string {
    return match ($status) {
        'selesai' => 'success',
        'dijawab' => 'info',
        'diproses' => 'primary',
        'diajukan' => 'warning',
        default => 'secondary',
    };
};
$statusIcon = static function (?string $status): string {
    return match ($status) {
        'selesai' => 'fas fa-check-circle',
        'dijawab' => 'fas fa-comment-dots',
        'diproses' => 'fas fa-tools',
        'diajukan' => 'fas fa-hourglass-half',
        default => 'fas fa-circle',
    };
};
?>

<div class="page-inner">
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1"><?= e($title ?? 'Komplain Sarpras') ?></h3>
            <p class="text-muted mb-0">
                <?= $canApprove ? 'Monitoring seluruh komplain dan berikan jawaban/solusi sebagai Kepala Biro Sarpras.' : 'Ajukan komplain dan pantau riwayat penyelesaian komplain Anda.' ?>
            </p>
        </div>
        <?php if (!empty($canCreate)): ?>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahKomplain">
                <i class="fas fa-plus me-1"></i> Buat Komplain
            </button>
        <?php endif; ?>
    </div>

    <?php require APP_PATH . '/views/partials/alert.php'; ?>

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card card-stats card-round h-100"><div class="card-body"><div class="d-flex align-items-center"><div class="icon-big text-center icon-primary bubble-shadow-small"><i class="fas fa-inbox"></i></div><div class="numbers ms-3"><p class="card-category">Total Komplain</p><h4 class="card-title"><?= count($items ?? []) ?></h4></div></div></div></div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card card-stats card-round h-100"><div class="card-body"><div class="d-flex align-items-center"><div class="icon-big text-center icon-warning bubble-shadow-small"><i class="fas fa-hourglass-half"></i></div><div class="numbers ms-3"><p class="card-category">Belum Dijawab</p><h4 class="card-title"><?= count(array_filter($items ?? [], static fn($r) => ($r['status'] ?? '') === 'diajukan')) ?></h4></div></div></div></div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card card-stats card-round h-100"><div class="card-body"><div class="d-flex align-items-center"><div class="icon-big text-center icon-info bubble-shadow-small"><i class="fas fa-comment-dots"></i></div><div class="numbers ms-3"><p class="card-category">Sudah Dijawab</p><h4 class="card-title"><?= count(array_filter($items ?? [], static fn($r) => ($r['status'] ?? '') === 'dijawab')) ?></h4></div></div></div></div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card card-stats card-round h-100"><div class="card-body"><div class="d-flex align-items-center"><div class="icon-big text-center icon-success bubble-shadow-small"><i class="fas fa-check-circle"></i></div><div class="numbers ms-3"><p class="card-category">Selesai</p><h4 class="card-title"><?= count(array_filter($items ?? [], static fn($r) => ($r['status'] ?? '') === 'selesai')) ?></h4></div></div></div></div>
        </div>
    </div>

    <div class="card card-round">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="card-title mb-0">Riwayat Komplain</div>
            <span class="badge badge-light border"><?= $canApprove ? 'Mode Kepala Biro Sarpras' : 'Mode Pelapor' ?></span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Lokasi & Judul</th>
                            <th>Status</th>
                            <th>Jawaban/Solusi</th>
                            <th>Tracking</th>
                            <?php if (!empty($canApprove)): ?><th>Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($items)): ?>
                            <tr><td colspan="<?= !empty($canApprove) ? 8 : 7 ?>" class="text-center text-muted py-4">Belum ada data komplain.</td></tr>
                        <?php endif; ?>
                        <?php foreach (($items ?? []) as $item): ?>
                            <?php
                                $status = $item['status'] ?: 'diajukan';
                                $tracks = $trackingMap[(int)$item['id']] ?? [];
                            ?>
                            <tr>
                                <td><strong><?= e($item['kode_komplain']) ?></strong><br><small class="text-muted"><?= e(date('d M Y', strtotime($item['created_at'] ?? 'now'))) ?></small></td>
                                <td>
                                    <strong><?= e($item['pelapor']) ?></strong><br>
                                    <small class="text-muted"><?= e(ucfirst($item['tipe_pegawai'] ?? '-')) ?> - <?= e($item['jabatan_pelapor'] ?? '-') ?></small>
                                </td>
                                <td><?= e($item['nama_kategori']) ?></td>
                                <td><strong><?= e($item['judul']) ?></strong><br><small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i><?= e($item['lokasi']) ?></small></td>
                                <td><span class="badge badge-<?= $badgeClass($status) ?>"><i class="<?= e($statusIcon($status)) ?> me-1"></i><?= e($statusLabels[$status] ?? ucfirst((string)$status)) ?></span></td>
                                <td style="min-width:240px">
                                    <?php if (!empty($item['solusi'])): ?>
                                        <div class="fw-semibold text-dark mb-1"><?= e($item['solusi']) ?></div>
                                        <small class="text-muted">
                                            Dijawab oleh <?= e($item['solusi_oleh'] ?? 'Kepala Biro Sarpras') ?>
                                            <?= !empty($item['solusi_at']) ? 'pada ' . e(date('d M Y H:i', strtotime($item['solusi_at']))) : '' ?>
                                        </small>
                                    <?php else: ?>
                                        <span class="text-muted">Belum dijawab Kepala Biro Sarpras.</span>
                                    <?php endif; ?>
                                </td>
                                <td style="min-width:260px">
                                    <div class="komplain-timeline-mini">
                                        <?php if (empty($tracks)): ?>
                                            <div class="text-muted small">Tracking belum tersedia.</div>
                                        <?php endif; ?>
                                        <?php foreach ($tracks as $track): ?>
                                            <div class="komplain-track-item">
                                                <span class="komplain-track-dot bg-<?= $badgeClass($track['status'] ?? '') ?>"></span>
                                                <div>
                                                    <strong><?= e($statusLabels[$track['status']] ?? ucfirst((string)$track['status'])) ?></strong>
                                                    <small class="d-block text-muted"><?= e(date('d M Y H:i', strtotime($track['created_at'] ?? 'now'))) ?> oleh <?= e($track['updated_by_name'] ?? '-') ?></small>
                                                    <?php if (!empty($track['catatan'])): ?><small class="d-block"><?= e($track['catatan']) ?></small><?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                                <?php if (!empty($canApprove)): ?>
                                    <td>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#jawabKomplain<?= (int)$item['id'] ?>"><i class="fas fa-reply"></i></button>
                                        <form method="post" action="<?= url('/komplain/delete') ?>" class="d-inline" onsubmit="return confirm('Hapus komplain ini?')">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($canCreate)): ?>
<div class="modal fade" id="modalTambahKomplain" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="<?= url('/komplain/store') ?>">
                <?= csrf_field() ?>
                <div class="modal-header"><h5 class="modal-title">Buat Komplain Sarpras</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body">
                    <div class="alert alert-info">Pelapor otomatis menggunakan akun yang sedang login.</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <select name="kategori_id" class="form-control" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach (($kategoriOptions ?? []) as $kategori): ?>
                                    <option value="<?= (int)$kategori['id'] ?>"><?= e($kategori['nama_kategori']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Gedung A Lantai 2" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Judul Komplain</label>
                            <input type="text" name="judul" class="form-control" placeholder="Contoh: AC ruang kelas tidak dingin" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="4" placeholder="Jelaskan detail kendala sarpras" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Ajukan Komplain</button></div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (!empty($canApprove)): ?>
    <?php foreach (($items ?? []) as $item): ?>
        <div class="modal fade" id="jawabKomplain<?= (int)$item['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <form method="post" action="<?= url('/komplain/update') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                        <div class="modal-header"><h5 class="modal-title">Jawab Komplain <?= e($item['kode_komplain']) ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                        <div class="modal-body">
                            <div class="mb-3 p-3 rounded bg-light">
                                <strong><?= e($item['judul']) ?></strong><br>
                                <small class="text-muted"><?= e($item['pelapor']) ?> - <?= e($item['lokasi']) ?></small>
                                <p class="mb-0 mt-2"><?= e($item['deskripsi']) ?></p>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Status Pengerjaan</label>
                                    <select name="status" class="form-control" required>
                                        <?php foreach ($statusLabels as $key => $label): ?>
                                            <option value="<?= e($key) ?>" <?= ($item['status'] ?? '') === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">Jawaban / Solusi Kepala Biro Sarpras</label>
                                    <textarea name="solusi" class="form-control" rows="4" placeholder="Tulis solusi, tindak lanjut, atau keterangan pengerjaan..." required><?= e($item['solusi'] ?? $item['catatan_admin'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan Jawaban</button></div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
