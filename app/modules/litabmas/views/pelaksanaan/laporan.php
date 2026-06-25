<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title"><?= e($title) ?></h4>
    </div>

    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Unggah Laporan <?= e($jenisLabel) ?></div>
                </div>
                <div class="card-body">
                    <?php if ($laporan): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> Anda telah mengunggah laporan ini pada <strong><?= date('d/m/Y H:i', strtotime($laporan['created_at'])) ?></strong>.
                        </div>
                        <div class="mb-4">
                            <strong>Ringkasan:</strong><br>
                            <p class="text-muted"><?= nl2br(e($laporan['ringkasan'])) ?></p>
                            <a href="<?= url('/' . $laporan['file_laporan']) ?>" target="_blank" class="btn btn-info">
                                <i class="fas fa-download"></i> Unduh Laporan Tersimpan
                            </a>
                        </div>
                        <hr>
                        <h5>Perbarui Laporan</h5>
                    <?php endif; ?>

                    <form action="<?= url('/litabmas/pelaksanaan/' . $jenis . '/store') ?>" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= $proposal['id'] ?>">
                        <?php if ($laporan): ?>
                            <input type="hidden" name="existing_laporan" value="1">
                        <?php endif; ?>
                        <div class="form-group">
                            <label>Ringkasan Laporan</label>
                            <textarea name="ringkasan" class="form-control" rows="5" placeholder="Tuliskan intisari/ringkasan pencapaian dari laporan ini..."><?= $laporan ? e($laporan['ringkasan']) : '' ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>File Laporan (PDF) <span class="text-danger">*</span></label>
                            <input type="file" name="file_laporan" class="form-control" accept=".pdf" <?= $laporan ? '' : 'required' ?>>
                            <small class="text-muted">Maksimal 10MB.</small>
                        </div>
                        <div class="form-group mt-3 text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload"></i> <?= $laporan ? 'Perbarui' : 'Unggah' ?> Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
