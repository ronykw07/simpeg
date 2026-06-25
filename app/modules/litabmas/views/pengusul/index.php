<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title"><?= e($title) ?></h4>
    </div>
    
    <?php if ($periode): ?>
        <div class="alert alert-info">
            <strong>Periode Aktif:</strong> Tahun <?= e($periode['tahun']) ?> (<?= e($periode['tanggal_mulai']) ?> s/d <?= e($periode['tanggal_selesai']) ?>)
            <br>
            <strong>Maksimal Dana Usulan Anda:</strong> Rp <?= number_format($maxBudget, 0, ',', '.') ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            Belum ada periode pengajuan Litabmas yang aktif saat ini.
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">Daftar Proposal Saya</h4>
                        <?php if ($canCreate): ?>
                            <a href="<?= url('/litabmas/create') ?>" class="btn btn-primary btn-round ms-auto">
                                <i class="fa fa-plus"></i> Usulkan Proposal
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Tahun</th>
                                    <th>Judul</th>
                                    <th>Jenis</th>
                                    <th>Dana Usulan</th>
                                    <th>Status</th>
                                    <th>File</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($proposals as $item): ?>
                                    <tr>
                                        <td><?= e($item['tahun']) ?></td>
                                        <td><?= e($item['judul']) ?></td>
                                        <td><?= e(ucfirst($item['jenis_kegiatan'])) ?></td>
                                        <td>Rp <?= number_format($item['dana_usulan'], 0, ',', '.') ?></td>
                                        <td>
                                            <span class="badge badge-<?= $item['status'] === 'draft' ? 'secondary' : ($item['status'] === 'diajukan' ? 'warning' : 'info') ?>">
                                                <?= e(strtoupper(str_replace('_', ' ', $item['status']))) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($item['file_proposal']): ?>
                                                <a href="<?= url('/' . $item['file_proposal']) ?>" target="_blank" class="btn btn-sm btn-info"><i class="fas fa-download"></i></a>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($item['status'] === 'draft'): ?>
                                                <form action="<?= url('/litabmas/submit') ?>" method="POST" class="d-inline">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Yakin ingin mengajukan proposal ini ke LPPM?')">Ajukan</button>
                                                </form>
                                                <form action="<?= url('/litabmas/delete') ?>" method="POST" class="d-inline">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus draft ini?')"><i class="fas fa-trash"></i></button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
