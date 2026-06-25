<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title"><?= e($title) ?></h4>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Daftar Proposal Untuk Direview</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Pengusul</th>
                                    <th>Judul & Abstrak</th>
                                    <th>Dana Usulan</th>
                                    <th>Status Review</th>
                                    <th>Nilai</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($assignments as $item): ?>
                                    <tr>
                                        <td><?= e($item['pengusul']) ?></td>
                                        <td>
                                            <strong><?= e($item['judul']) ?></strong><br>
                                            <small><?= e(substr($item['abstrak'], 0, 100)) ?>...</small>
                                        </td>
                                        <td>Rp <?= number_format($item['dana_usulan'], 0, ',', '.') ?></td>
                                        <td>
                                            <span class="badge badge-<?= $item['status_review'] === 'selesai' ? 'success' : 'warning' ?>">
                                                <?= e(strtoupper($item['status_review'])) ?>
                                            </span>
                                        </td>
                                        <td><?= e($item['nilai'] ?? '-') ?></td>
                                        <td>
                                            <?php if ($item['file_proposal']): ?>
                                                <a href="<?= url('/' . $item['file_proposal']) ?>" target="_blank" class="btn btn-sm btn-info mb-1"><i class="fas fa-file-pdf"></i> Buka</a>
                                            <?php endif; ?>
                                            
                                            <?php if ($item['status_review'] !== 'selesai'): ?>
                                                <button class="btn btn-sm btn-primary mb-1" data-bs-toggle="modal" data-bs-target="#modal-nilai-<?= $item['review_id'] ?>">Beri Nilai</button>

                                                <!-- Modal Nilai -->
                                                <div class="modal fade" id="modal-nilai-<?= $item['review_id'] ?>" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Form Penilaian Proposal</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <form action="<?= url('/litabmas/reviewer/nilai') ?>" method="POST">
                                                                <?= csrf_field() ?>
                                                                <input type="hidden" name="review_id" value="<?= $item['review_id'] ?>">
                                                                <div class="modal-body">
                                                                    <div class="alert alert-info">
                                                                        <strong>Panduan Penilaian (0-100):</strong><br>
                                                                        1. Orisinalitas & Kebaruan Topik (30%)<br>
                                                                        2. Kesesuaian Metode & Anggaran (40%)<br>
                                                                        3. Target Luaran / Publikasi (30%)
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Nilai Akhir (0 - 100)</label>
                                                                        <input type="number" step="0.01" max="100" min="0" name="nilai" class="form-control" required>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Komentar / Saran / Revisi</label>
                                                                        <textarea name="komentar" class="form-control" rows="5" placeholder="Berikan komentar mendetail untuk pengusul..." required></textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                    <button type="submit" class="btn btn-primary" onclick="return confirm('Simpan penilaian secara permanen?')">Simpan</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-secondary mb-1" onclick="alert('Komentar Anda: \n<?= addslashes($item['komentar']) ?>')"><i class="fas fa-eye"></i> Komentar</button>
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
