<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title"><?= e($title) ?></h4>
    </div>
    
    <div class="row">
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body ">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-primary bubble-shadow-small">
                                <i class="fas fa-file-alt"></i>
                            </div>
                        </div>
                        <div class="col col-stats ms-3 ms-sm-0">
                            <div class="numbers">
                                <p class="card-category">Total Usulan</p>
                                <h4 class="card-title"><?= $stats['total'] ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-warning bubble-shadow-small">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                        <div class="col col-stats ms-3 ms-sm-0">
                            <div class="numbers">
                                <p class="card-category">Menunggu (Diajukan)</p>
                                <h4 class="card-title"><?= $stats['pending'] ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-success bubble-shadow-small">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                        <div class="col col-stats ms-3 ms-sm-0">
                            <div class="numbers">
                                <p class="card-category">Disetujui/Direview</p>
                                <h4 class="card-title"><?= $stats['approved'] ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-danger bubble-shadow-small">
                                <i class="fas fa-times-circle"></i>
                            </div>
                        </div>
                        <div class="col col-stats ms-3 ms-sm-0">
                            <div class="numbers">
                                <p class="card-category">Ditolak</p>
                                <h4 class="card-title"><?= $stats['rejected'] ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">Daftar Proposal (LPPM)</h4>
                        <a href="<?= url('/litabmas/lppm/pengaturan') ?>" class="btn btn-info btn-round ms-auto">
                            <i class="fas fa-cogs"></i> Pengaturan Periode
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Tahun</th>
                                    <th>Pengusul</th>
                                    <th>Judul</th>
                                    <th>Dana Usulan</th>
                                    <th>Status</th>
                                    <th>Aksi (Approve / Assign)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($proposals as $item): ?>
                                    <?php if ($item['status'] !== 'draft'): ?>
                                    <tr>
                                        <td><?= e($item['tahun']) ?></td>
                                        <td><?= e($item['pengusul']) ?></td>
                                        <td>
                                            <?= e($item['judul']) ?> <br>
                                            <small class="text-muted"><?= e(ucfirst($item['jenis_kegiatan'])) ?></small>
                                        </td>
                                        <td>Rp <?= number_format($item['dana_usulan'], 0, ',', '.') ?></td>
                                        <td><span class="badge badge-info"><?= e(strtoupper(str_replace('_', ' ', $item['status']))) ?></span></td>
                                        <td>
                                            <?php if ($item['file_proposal']): ?>
                                                <a href="<?= url('/' . $item['file_proposal']) ?>" target="_blank" class="btn btn-sm btn-info" title="Unduh Proposal"><i class="fas fa-download"></i></a>
                                            <?php endif; ?>

                                            <?php if ($item['status'] === 'diajukan' && Auth::can('litabmas.approve')): ?>
                                                <form action="<?= url('/litabmas/lppm/approve') ?>" method="POST" class="d-inline">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                                    <input type="hidden" name="status" value="disetujui_lppm">
                                                    <button type="submit" class="btn btn-sm btn-success" title="Setujui"><i class="fas fa-check"></i></button>
                                                </form>
                                                <form action="<?= url('/litabmas/lppm/approve') ?>" method="POST" class="d-inline">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                                    <input type="hidden" name="status" value="ditolak_lppm">
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Tolak"><i class="fas fa-times"></i></button>
                                                </form>
                                            <?php elseif ($item['status'] === 'diajukan'): ?>
                                                <span class="badge badge-warning">Menunggu Approval Ketua</span>
                                            <?php endif; ?>

                                            <?php if ($item['status'] === 'disetujui_lppm'): ?>
                                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal-assign-<?= $item['id'] ?>">Assign Reviewer</button>

                                                <!-- Modal Assign -->
                                                <div class="modal fade" id="modal-assign-<?= $item['id'] ?>" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Tugaskan Reviewer</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <form action="<?= url('/litabmas/lppm/assign') ?>" method="POST">
                                                                <?= csrf_field() ?>
                                                                <input type="hidden" name="proposal_id" value="<?= $item['id'] ?>">
                                                                <div class="modal-body">
                                                                    <div class="form-group">
                                                                        <label>Pilih Reviewer</label>
                                                                        <select name="reviewer_id" class="form-select" required>
                                                                            <option value="">-- Pilih Reviewer --</option>
                                                                            <?php foreach ($reviewers as $rev): ?>
                                                                                <option value="<?= $rev['id'] ?>"><?= e($rev['name']) ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="submit" class="btn btn-primary">Tugaskan</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
