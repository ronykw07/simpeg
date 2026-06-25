<?php
$statusLabels = $statusLabels ?? ProposalModel::STATUS_LABELS;
$statusBadge = static function (?string $status): string {
    return match ($status) {
        'draft' => 'secondary',
        'diajukan' => 'info',
        'verifikasi_admin' => 'primary',
        'revisi' => 'warning',
        'disetujui' => 'success',
        'ditolak' => 'danger',
        'selesai' => 'dark',
        default => 'secondary',
    };
};
$editableStatuses = ['draft', 'diajukan', 'revisi'];
$approvalStatuses = [
    'verifikasi_admin' => $statusLabels['verifikasi_admin'] ?? 'Verifikasi Kabiro',
    'revisi' => $statusLabels['revisi'] ?? 'Revisi',
    'disetujui' => $statusLabels['disetujui'] ?? 'Disetujui',
    'ditolak' => $statusLabels['ditolak'] ?? 'Ditolak',
    'selesai' => $statusLabels['selesai'] ?? 'Selesai',
];
?>

<style>
    .proposal-track-summary {
        background: #f8fbff;
        border: 1px solid #e7eef8;
        border-radius: 8px;
        padding: 16px;
    }
    .proposal-track-summary-grid {
        display: grid;
        gap: 12px;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    }
    .proposal-track-summary-grid > div > span {
        color: #7b8794;
        display: block;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 4px;
    }
    .proposal-track-summary-grid > div > strong {
        color: #1f2d3d;
        display: block;
        font-size: 14px;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }
    .proposal-track-timeline {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-top: 18px;
    }
    .proposal-track-item {
        display: grid;
        gap: 14px;
        grid-template-columns: 42px minmax(0, 1fr);
        position: relative;
    }
    .proposal-track-item:not(:last-child)::before {
        background: #dfe7f1;
        bottom: -14px;
        content: "";
        left: 20px;
        position: absolute;
        top: 42px;
        width: 2px;
    }
    .proposal-track-marker {
        align-items: center;
        background: #eef4ff;
        border: 3px solid #fff;
        border-radius: 50%;
        box-shadow: 0 0 0 1px #dce6f3, 0 8px 20px rgba(31, 45, 61, .08);
        color: #1572e8;
        display: inline-flex;
        height: 42px;
        justify-content: center;
        position: relative;
        width: 42px;
        z-index: 1;
    }
    .proposal-track-card {
        background: #fff;
        border: 1px solid #edf1f5;
        border-radius: 8px;
        box-shadow: 0 8px 22px rgba(31, 45, 61, .05);
        padding: 14px 16px;
    }
    .proposal-track-card-head {
        align-items: flex-start;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: space-between;
        margin-bottom: 8px;
    }
    .proposal-track-note {
        color: #334155;
        line-height: 1.55;
        margin-bottom: 8px;
        overflow-wrap: anywhere;
    }
    .proposal-track-meta {
        color: #7b8794;
        display: flex;
        flex-wrap: wrap;
        font-size: 12px;
        gap: 8px;
    }
    .proposal-track-empty {
        align-items: center;
        background: #f8fafc;
        border: 1px dashed #d9e2ec;
        border-radius: 8px;
        color: #7b8794;
        display: flex;
        gap: 10px;
        padding: 16px;
    }
    @media (max-width: 575.98px) {
        .proposal-track-item {
            grid-template-columns: 34px minmax(0, 1fr);
            gap: 10px;
        }
        .proposal-track-marker {
            height: 34px;
            width: 34px;
        }
        .proposal-track-item:not(:last-child)::before {
            left: 16px;
            top: 34px;
        }
        .proposal-track-card {
            padding: 12px;
        }
    }
</style>

<div class="page-inner">
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1"><?= e($title ?? 'Proposal Mahasiswa') ?></h3>
            <p class="text-muted mb-0"><?= e($subtitle ?? 'Kelola proposal mahasiswa.') ?></p>
        </div>
        <?php if (!empty($canCreate)): ?>
            <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#createProposalModal">
                <i class="fas fa-plus me-1"></i> Buat Proposal
            </button>
        <?php endif; ?>
    </div>

    <?php require APP_PATH . '/views/partials/alert.php'; ?>

    <?php if (empty($canManage) && empty($unit)): ?>
        <div class="alert alert-warning">
            Akun mahasiswa ini belum terhubung dengan Unit Mahasiswa. Hubungi Super Admin agar pengajuan bisa dibuat.
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card card-stats card-round h-100"><div class="card-body"><div class="d-flex align-items-center"><div class="icon-big text-center icon-primary bubble-shadow-small"><i class="fas fa-file-alt"></i></div><div class="numbers ms-3"><p class="card-category">Total Proposal</p><h4 class="card-title"><?= count($items ?? []) ?></h4></div></div></div></div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card card-stats card-round h-100"><div class="card-body"><div class="d-flex align-items-center"><div class="icon-big text-center icon-info bubble-shadow-small"><i class="fas fa-paper-plane"></i></div><div class="numbers ms-3"><p class="card-category">Diajukan</p><h4 class="card-title"><?= count(array_filter($items ?? [], static fn($r) => ($r['status'] ?? '') === 'diajukan')) ?></h4></div></div></div></div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card card-stats card-round h-100"><div class="card-body"><div class="d-flex align-items-center"><div class="icon-big text-center icon-warning bubble-shadow-small"><i class="fas fa-edit"></i></div><div class="numbers ms-3"><p class="card-category">Revisi</p><h4 class="card-title"><?= count(array_filter($items ?? [], static fn($r) => ($r['status'] ?? '') === 'revisi')) ?></h4></div></div></div></div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card card-stats card-round h-100"><div class="card-body"><div class="d-flex align-items-center"><div class="icon-big text-center icon-success bubble-shadow-small"><i class="fas fa-check-circle"></i></div><div class="numbers ms-3"><p class="card-category">Disetujui</p><h4 class="card-title"><?= count(array_filter($items ?? [], static fn($r) => in_array(($r['status'] ?? ''), ['disetujui', 'selesai'], true))) ?></h4></div></div></div></div>
        </div>
    </div>

    <div class="card card-round">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <div class="card-title mb-0">Daftar Proposal</div>
                <small class="text-muted"><?= !empty($canApprove) ? 'Mode approval Kabiro Kemahasiswaan' : (!empty($canManage) ? 'Mode pengelola proposal' : 'Mode akun unit mahasiswa') ?></small>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="display table table-striped table-hover js-datatable align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Unit</th>
                            <th>Judul</th>
                            <th>Kegiatan</th>
                            <th>Anggaran</th>
                            <th>Status</th>
                            <th>Catatan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($items ?? []) as $index => $item): ?>
                            <?php
                                $status = (string)($item['status'] ?? '');
                                $studentEditable = empty($canManage) && !empty($canUpdate) && in_array($status, $editableStatuses, true);
                                $tracks = $trackingMap[(int)$item['id']] ?? [];
                            ?>
                            <tr>
                                <td><?= e($index + 1) ?></td>
                                <td><strong><?= e($item['kode_proposal']) ?></strong><br><small class="text-muted"><?= e(date('d M Y', strtotime($item['created_at'] ?? 'now'))) ?></small></td>
                                <td><?= e($item['nama_unit'] ?? '-') ?><br><small class="text-muted"><?= e($item['pengaju'] ?? '-') ?></small></td>
                                <td style="min-width:260px"><?= e($item['judul'] ?? '-') ?></td>
                                <td>
                                    <?= e($item['jenis_kegiatan'] ?: '-') ?><br>
                                    <small class="text-muted"><?= e($item['tanggal_kegiatan'] ?: '-') ?> - <?= e($item['lokasi_kegiatan'] ?: '-') ?></small>
                                </td>
                                <td>Rp <?= e(number_format((float)($item['anggaran'] ?? 0), 0, ',', '.')) ?></td>
                                <td><span class="badge bg-<?= e($statusBadge($status)) ?>"><?= e($item['status_label'] ?? ($statusLabels[$status] ?? ucfirst($status))) ?></span></td>
                                <td style="min-width:220px"><?= e($item['catatan'] ?: '-') ?></td>
                                <td class="text-end">
                                    <button class="btn btn-icon btn-round btn-secondary btn-sm" type="button" title="Tracking" data-bs-toggle="modal" data-bs-target="#trackingProposal<?= (int)$item['id'] ?>">
                                        <i class="fas fa-history"></i>
                                    </button>
                                    <?php if ($studentEditable): ?>
                                        <button class="btn btn-icon btn-round btn-primary btn-sm" type="button" title="Edit Proposal" data-bs-toggle="modal" data-bs-target="#editProposal<?= (int)$item['id'] ?>">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                    <?php endif; ?>
                                    <?php if (!empty($canApprove)): ?>
                                        <button class="btn btn-icon btn-round btn-success btn-sm" type="button" title="Approval Kabiro" data-bs-toggle="modal" data-bs-target="#statusProposal<?= (int)$item['id'] ?>">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    <?php endif; ?>
                                    <?php if (!empty($canDelete)): ?>
                                        <form class="d-inline" method="post" action="<?= url('/proposal/delete') ?>" onsubmit="return confirm('Hapus proposal ini?')">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                                            <button class="btn btn-icon btn-round btn-danger btn-sm" type="submit" title="Hapus">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($items)): ?>
                            <tr><td colspan="9" class="text-center text-muted py-4">Belum ada proposal.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($canCreate)): ?>
<div class="modal fade" id="createProposalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" method="post" action="<?= url('/proposal/store') ?>">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Buat Proposal Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <?php if (!empty($canManage)): ?>
                        <div class="col-md-6 form-group">
                            <label>Unit Mahasiswa</label>
                            <select class="form-select form-control" name="unit_mahasiswa_id" required>
                                <option value="">- Pilih -</option>
                                <?php foreach (($unitOptions ?? []) as $id => $label): ?>
                                    <option value="<?= e($id) ?>"><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Status</label>
                            <select class="form-select form-control" name="status" required>
                                <?php foreach ($statusLabels as $key => $label): ?>
                                    <option value="<?= e($key) ?>" <?= $key === 'diajukan' ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php else: ?>
                        <input type="hidden" name="unit_mahasiswa_id" value="<?= e($unit['id'] ?? '') ?>">
                        <input type="hidden" name="user_id" value="<?= e(Auth::id()) ?>">
                    <?php endif; ?>
                    <div class="col-md-12 form-group">
                        <label>Judul Proposal</label>
                        <input class="form-control" type="text" name="judul" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Jenis Kegiatan</label>
                        <input class="form-control" type="text" name="jenis_kegiatan">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Tanggal Kegiatan</label>
                        <input class="form-control" type="date" name="tanggal_kegiatan">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Lokasi Kegiatan</label>
                        <input class="form-control" type="text" name="lokasi_kegiatan">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Anggaran</label>
                        <input class="form-control" type="number" step="0.01" name="anggaran" required>
                    </div>
                    <div class="col-md-12 form-group">
                        <label>Catatan</label>
                        <textarea class="form-control" name="catatan" rows="3"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Ajukan Proposal</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php foreach (($items ?? []) as $item): ?>
    <?php
        $status = (string)($item['status'] ?? '');
        $tracks = $trackingMap[(int)$item['id']] ?? [];
        $studentEditable = empty($canManage) && !empty($canUpdate) && in_array($status, $editableStatuses, true);
    ?>

    <div class="modal fade" id="trackingProposal<?= (int)$item['id'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title mb-1">Tracking <?= e($item['kode_proposal']) ?></h5>
                        <small class="text-muted"><?= e($item['judul'] ?? '-') ?></small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="proposal-track-summary">
                        <div class="proposal-track-summary-grid">
                            <div>
                                <span>Unit</span>
                                <strong><?= e($item['nama_unit'] ?? '-') ?></strong>
                            </div>
                            <div>
                                <span>Pengaju</span>
                                <strong><?= e($item['pengaju'] ?? '-') ?></strong>
                            </div>
                            <div>
                                <span>Anggaran</span>
                                <strong>Rp <?= e(number_format((float)($item['anggaran'] ?? 0), 0, ',', '.')) ?></strong>
                            </div>
                            <div>
                                <span>Status Saat Ini</span>
                                <strong><span class="badge bg-<?= e($statusBadge($status)) ?>"><?= e($statusLabels[$status] ?? ucfirst($status)) ?></span></strong>
                            </div>
                        </div>
                    </div>

                    <?php if (empty($tracks)): ?>
                        <div class="proposal-track-empty mt-3">
                            <i class="fas fa-history"></i>
                            <span>Tracking belum tersedia.</span>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($tracks)): ?>
                        <div class="proposal-track-timeline">
                            <?php foreach ($tracks as $track): ?>
                                <?php $trackStatus = (string)($track['status'] ?? ''); ?>
                                <div class="proposal-track-item">
                                    <span class="proposal-track-marker">
                                        <i class="fas fa-check"></i>
                                    </span>
                                    <div class="proposal-track-card">
                                        <div class="proposal-track-card-head">
                                            <span class="badge bg-<?= e($statusBadge($trackStatus)) ?>"><?= e($statusLabels[$trackStatus] ?? ucfirst($trackStatus)) ?></span>
                                            <small class="text-muted"><?= e(date('d M Y H:i', strtotime($track['created_at'] ?? 'now'))) ?></small>
                                        </div>
                                        <div class="proposal-track-note"><?= e($track['catatan'] ?: '-') ?></div>
                                        <div class="proposal-track-meta">
                                            <span><i class="fas fa-user me-1"></i><?= e($track['updated_by_name'] ?? '-') ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <?php if ($studentEditable): ?>
        <div class="modal fade" id="editProposal<?= (int)$item['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <form class="modal-content" method="post" action="<?= url('/proposal/update') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Proposal <?= e($item['kode_proposal']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <?php if ($status === 'revisi'): ?>
                            <div class="alert alert-warning">
                                <strong>Catatan revisi Kabiro Kemahasiswaan:</strong><br><?= e($item['catatan'] ?: 'Silakan perbaiki proposal sesuai arahan.') ?>
                            </div>
                        <?php endif; ?>
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label>Judul Proposal</label>
                                <input class="form-control" type="text" name="judul" value="<?= e($item['judul']) ?>" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Jenis Kegiatan</label>
                                <input class="form-control" type="text" name="jenis_kegiatan" value="<?= e($item['jenis_kegiatan']) ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Tanggal Kegiatan</label>
                                <input class="form-control" type="date" name="tanggal_kegiatan" value="<?= e($item['tanggal_kegiatan']) ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Lokasi Kegiatan</label>
                                <input class="form-control" type="text" name="lokasi_kegiatan" value="<?= e($item['lokasi_kegiatan']) ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Anggaran</label>
                                <input class="form-control" type="number" step="0.01" name="anggaran" value="<?= e($item['anggaran']) ?>" required>
                            </div>
                            <div class="col-md-12 form-group">
                                <label>Catatan Mahasiswa</label>
                                <textarea class="form-control" name="catatan" rows="3"><?= e($status === 'revisi' ? '' : ($item['catatan'] ?? '')) ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan dan Ajukan</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($canApprove)): ?>
        <div class="modal fade" id="statusProposal<?= (int)$item['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <form class="modal-content" method="post" action="<?= url('/proposal/status') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                    <div class="modal-header">
                        <h5 class="modal-title">Approval Proposal <?= e($item['kode_proposal']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3 p-3 rounded bg-light">
                            <strong><?= e($item['judul']) ?></strong><br>
                            <small class="text-muted"><?= e($item['nama_unit'] ?? '-') ?> - Rp <?= e(number_format((float)($item['anggaran'] ?? 0), 0, ',', '.')) ?></small>
                        </div>
                        <div class="row">
                            <div class="col-md-5 form-group">
                                <label>Status Approval</label>
                                <select class="form-select form-control" name="status" required>
                                    <?php foreach ($approvalStatuses as $key => $label): ?>
                                        <option value="<?= e($key) ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-7 form-group">
                                <label>Catatan Kabiro</label>
                                <textarea class="form-control" name="catatan" rows="4"><?= e($item['catatan'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan Status</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; ?>
