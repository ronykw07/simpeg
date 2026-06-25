<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title"><?= e($title) ?></h4>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Tambah Periode Baru</h4>
                </div>
                <div class="card-body">
                    <form action="<?= url('/litabmas/lppm/settings') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label>Tahun</label>
                            <input type="number" name="tahun" class="form-control" value="<?= date('Y') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-select">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary w-100">Simpan Periode</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Riwayat Periode</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Tahun</th>
                                    <th>Tgl Mulai</th>
                                    <th>Tgl Selesai</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($periodeList as $p): ?>
                                <tr>
                                    <td><?= e($p['tahun']) ?></td>
                                    <td><?= e($p['tanggal_mulai']) ?></td>
                                    <td><?= e($p['tanggal_selesai']) ?></td>
                                    <td>
                                        <span class="badge badge-<?= $p['status'] === 'aktif' ? 'success' : 'secondary' ?>">
                                            <?= e(strtoupper($p['status'])) ?>
                                        </span>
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
