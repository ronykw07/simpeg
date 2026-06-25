<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title"><?= e($title) ?></h4>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Tambah Catatan</div>
                </div>
                <div class="card-body">
                    <form action="<?= url('/litabmas/pelaksanaan/catatan/store') ?>" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= $proposal['id'] ?>">
                        <div class="form-group">
                            <label>Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control" required value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="form-group">
                            <label>Uraian Kegiatan <span class="text-danger">*</span></label>
                            <textarea name="kegiatan" class="form-control" rows="4" required placeholder="Apa yang Anda kerjakan hari ini?"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Persentase Progress Keseluruhan (%)</label>
                            <input type="number" name="persentase" class="form-control" min="0" max="100" value="0">
                        </div>
                        <div class="form-group">
                            <label>Lampiran / Bukti Kegiatan (Opsional)</label>
                            <input type="file" name="file_lampiran" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            <small class="text-muted">Maksimal 5MB.</small>
                        </div>
                        <div class="form-group mt-3">
                            <button type="submit" class="btn btn-primary w-100">Simpan Catatan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Riwayat Catatan Harian (Logbook)</div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th width="15%">Tanggal</th>
                                    <th width="50%">Uraian Kegiatan</th>
                                    <th width="15%">Progress</th>
                                    <th width="20%">Lampiran</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($catatan)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Belum ada catatan harian. Mulai tambahkan catatan pertama Anda!</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($catatan as $cat): ?>
                                        <tr>
                                            <td><?= date('d/m/Y', strtotime($cat['tanggal'])) ?></td>
                                            <td><?= nl2br(e($cat['kegiatan'])) ?></td>
                                            <td>
                                                <div class="progress" style="height: 10px; margin-bottom: 5px;">
                                                    <div class="progress-bar bg-success" role="progressbar" style="width: <?= $cat['persentase'] ?>%" aria-valuenow="<?= $cat['persentase'] ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <small><?= $cat['persentase'] ?>%</small>
                                            </td>
                                            <td>
                                                <?php if ($cat['file_lampiran']): ?>
                                                    <a href="<?= url('/' . $cat['file_lampiran']) ?>" target="_blank" class="btn btn-sm btn-info" title="Unduh"><i class="fas fa-download"></i> Lihat</a>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
