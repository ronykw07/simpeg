<?php
$statusLabels = PengajuanJafungModel::STATUS_LABELS;
$statusHelp = [
    'draft' => 'Masih tersimpan di akun dosen dan belum masuk antrean Biro Kepegawaian.',
    'diajukan' => 'Sudah dikirim ke Biro Kepegawaian untuk diperiksa.',
    'verifikasi_admin' => 'Berkas dinilai lengkap oleh Biro Kepegawaian.',
    'revisi' => 'Dikembalikan ke dosen. Perbaiki sesuai catatan lalu ajukan kembali.',
    'diproses' => 'Sedang diproses oleh Biro Kepegawaian.',
    'disetujui' => 'Pengajuan disetujui dan Jafung dosen diperbarui.',
    'ditolak' => 'Pengajuan ditolak oleh Biro Kepegawaian.',
];
?>
<div class="card jafung-hero-card mb-4">
    <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h4 class="mb-1"><i class="fas fa-user-graduate me-2"></i>Jafung Saya</h4>
            <p class="mb-0 text-muted">Ajukan kenaikan jabatan fungsional, pantau status, dan perbaiki pengajuan jika Biro Kepegawaian meminta revisi.</p>
        </div>
        <button class="btn btn-primary btn-round" type="button" data-bs-toggle="modal" data-bs-target="#createJafungModal">
            <i class="fa fa-plus me-1"></i> Buat Pengajuan
        </button>
    </div>
</div>

<?php
$currentJafungId = (int)($dosen['jabatan_fungsional_id'] ?? 0);
$currentOrder = null;
$nextLevel = null;
foreach (($jafungLevels ?? []) as $level) {
    if ((int)($level['id'] ?? 0) === $currentJafungId) {
        $currentOrder = (int)($level['urutan'] ?? 0);
        break;
    }
}
if ($currentOrder !== null) {
    foreach (($jafungLevels ?? []) as $level) {
        if ((int)($level['urutan'] ?? 0) > $currentOrder) {
            $nextLevel = $level;
            break;
        }
    }
}
$latestPengajuan = $items[0] ?? null;
?>

<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h4 class="card-title mb-1">Status Jafung Saat Ini</h4>
            <p class="card-category mb-0">Posisi jabatan fungsional dosen ditampilkan seperti tracking pada Data Dosen.</p>
        </div>
        <span class="badge bg-primary">
            <?= e($dosen['jabatan_fungsional'] ?? 'Belum ada Jafung') ?>
        </span>
    </div>
    <div class="card-body">
        <?php if (!$dosen): ?>
            <div class="alert alert-warning mb-0">Akun ini belum terhubung dengan data pegawai dosen.</div>
        <?php elseif (empty($jafungLevels)): ?>
            <div class="alert alert-info mb-0">Data jenjang jabatan fungsional belum tersedia.</div>
        <?php else: ?>
            <div class="jafung-ladder jafung-ladder-saya">
                <?php foreach ($jafungLevels as $level): ?>
                    <?php
                    $levelId = (int)($level['id'] ?? 0);
                    $levelOrder = (int)($level['urutan'] ?? 0);
                    $isCurrent = $currentJafungId > 0 && $levelId === $currentJafungId;
                    $isPassed = $currentOrder !== null && $levelOrder < $currentOrder;
                    $akMax = $level['angka_kredit_max'] ?? null;
                    $akText = number_format((float)($level['angka_kredit_min'] ?? 0), 0, ',', '.');
                    $akText .= $akMax === null || $akMax === '' ? '+' : ' - ' . number_format((float)$akMax, 0, ',', '.');
                    ?>
                    <div class="jafung-step <?= $isCurrent ? 'is-current' : ($isPassed ? 'is-passed' : '') ?>" title="<?= e($level['keterangan'] ?? '') ?>">
                        <span class="jafung-step-dot"><i class="fas fa-<?= $isCurrent ? 'flag' : ($isPassed ? 'check' : 'arrow-up') ?>"></i></span>
                        <span class="jafung-step-name"><?= e($level['nama_jabatan'] ?? '-') ?></span>
                        <span class="jafung-step-ak">AK <?= e($akText) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="jafung-note mt-3">
                <strong>Status:</strong> <?= e($dosen['jabatan_fungsional'] ?? 'Belum ada jafung') ?>
                <?php if (!empty($dosen['jafung_keterangan'])): ?>
                    <span class="text-muted">- <?= e($dosen['jafung_keterangan']) ?></span>
                <?php endif; ?>
                <?php if ($nextLevel): ?>
                    <br><span class="text-muted">Target berikutnya: <?= e($nextLevel['nama_jabatan']) ?>.</span>
                <?php else: ?>
                    <br><span class="text-muted">Sudah berada pada jenjang tertinggi atau belum ada target berikutnya.</span>
                <?php endif; ?>
                <?php if ($latestPengajuan): ?>
                    <br><span class="text-muted">Pengajuan terbaru: <?= e($latestPengajuan['kode_pengajuan']) ?> menuju <?= e($latestPengajuan['tujuan']) ?> - <span class="badge bg-<?= e($latestPengajuan['status_badge']) ?>"><?= e($latestPengajuan['status_label']) ?></span></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h4 class="card-title mb-1">Riwayat Pengajuan Jafung</h4>
        <p class="card-category mb-0">Akun dosen hanya dapat menyimpan status <strong>Draft</strong> atau <strong>Diajukan</strong>. Status <strong>Revisi</strong> berasal dari Biro Kepegawaian dan dapat diajukan ulang.</p>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="display table table-striped table-hover js-datatable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Jafung Saat Ini</th>
                        <th>Tujuan</th>
                        <th>AK</th>
                        <th>Status</th>
                        <th>Catatan Biro / Dosen</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $index => $item): ?>
                        <?php $editable = in_array($item['status'], ['draft', 'revisi'], true); ?>
                        <tr>
                            <td><?= e($index + 1) ?></td>
                            <td><?= e($item['kode_pengajuan']) ?></td>
                            <td><?= e($item['jafung_saat_ini']) ?></td>
                            <td><?= e($item['tujuan']) ?></td>
                            <td><?= e($item['angka_kredit_diajukan']) ?></td>
                            <td><span class="badge bg-<?= e($item['status_badge']) ?>"><?= e($item['status_label']) ?></span></td>
                            <td><?= e($item['catatan'] ?: '-') ?></td>
                            <td class="text-end">
                                <?php if ($editable): ?>
                                    <button class="btn btn-icon btn-round btn-primary btn-sm" type="button" title="Edit / Ajukan" data-bs-toggle="modal" data-bs-target="#editJafungModal<?= e($item['id']) ?>">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                <?php else: ?>
                                    <span class="text-muted small">Terkunci</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($items)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada pengajuan jafung.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="createJafungModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" method="post" action="<?= url('/pengajuan-jafung/store') ?>">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Buat Pengajuan Jafung</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Jabatan Fungsional Tujuan</label>
                        <select class="form-select form-control" name="jabatan_fungsional_tujuan_id" required>
                            <option value="">- Pilih -</option>
                            <?php foreach ($levels as $id => $label): ?>
                                <option value="<?= e($id) ?>"><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Angka Kredit Diajukan</label>
                        <input class="form-control" type="number" step="0.01" name="angka_kredit_diajukan" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Status</label>
                        <select class="form-select form-control" name="status" required>
                            <option value="draft">Draft</option>
                            <option value="diajukan">Ajukan ke Biro Kepegawaian</option>
                        </select>
                    </div>
                    <div class="col-md-12 form-group">
                        <label>Catatan Dosen</label>
                        <textarea class="form-control" name="catatan" rows="3" placeholder="Opsional: keterangan berkas atau catatan tambahan"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php foreach ($items as $item): ?>
    <?php if (!in_array($item['status'], ['draft', 'revisi'], true)) continue; ?>
    <div class="modal fade" id="editJafungModal<?= e($item['id']) ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form class="modal-content" method="post" action="<?= url('/pengajuan-jafung/update') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Edit / Ajukan Ulang Jafung</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <?php if ($item['status'] === 'revisi'): ?>
                        <div class="alert alert-warning">
                            <strong>Revisi dari Biro Kepegawaian:</strong><br><?= e($item['catatan'] ?: 'Silakan lengkapi kembali pengajuan.') ?>
                        </div>
                    <?php endif; ?>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Jabatan Fungsional Tujuan</label>
                            <select class="form-select form-control" name="jabatan_fungsional_tujuan_id" required>
                                <?php foreach ($levels as $id => $label): ?>
                                    <option value="<?= e($id) ?>" <?= (string)$item['jabatan_fungsional_tujuan_id'] === (string)$id ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Angka Kredit Diajukan</label>
                            <input class="form-control" type="number" step="0.01" name="angka_kredit_diajukan" value="<?= e($item['angka_kredit_diajukan']) ?>" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Status</label>
                            <select class="form-select form-control" name="status" required>
                                <option value="draft">Simpan sebagai Draft</option>
                                <option value="diajukan">Ajukan ke Biro Kepegawaian</option>
                            </select>
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Catatan Perbaikan</label>
                            <textarea class="form-control" name="catatan" rows="3"><?= e($item['status'] === 'draft' ? ($item['catatan'] ?? '') : '') ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan / Ajukan</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>
