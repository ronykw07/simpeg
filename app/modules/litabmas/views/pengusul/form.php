<style>
    .nav-pills .nav-link.active, .nav-pills .show>.nav-link {
        color: #fff;
        background-color: #1572e8;
    }
    .tab-content { padding: 20px 0; }
</style>

<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title"><?= e($title) ?></h4>
        <ul class="breadcrumbs">
            <li class="nav-home">
                <a href="<?= url('/dashboard') ?>"><i class="flaticon-home"></i></a>
            </li>
            <li class="separator"><i class="flaticon-right-arrow"></i></li>
            <li class="nav-item">
                <a href="<?= url('/litabmas') ?>">Proposal Litabmas</a>
            </li>
            <li class="separator"><i class="flaticon-right-arrow"></i></li>
            <li class="nav-item"><a href="#">Form Usulan</a></li>
        </ul>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <form action="<?= url('/litabmas/store') ?>" method="POST" enctype="multipart/form-data" id="proposalForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="max_budget" id="maxBudget" value="<?= $maxBudget ?>">
                    
                    <div class="card-header">
                        <ul class="nav nav-pills nav-secondary nav-pills-no-bd" id="pills-tab-without-border" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="tab1-tab" data-bs-toggle="pill" href="#tab1" role="tab" aria-selected="true">1. Identitas</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab2-tab" data-bs-toggle="pill" href="#tab2" role="tab" aria-selected="false">2. Anggota</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab3-tab" data-bs-toggle="pill" href="#tab3" role="tab" aria-selected="false">3. SDGs</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab4-tab" data-bs-toggle="pill" href="#tab4" role="tab" aria-selected="false">4. RAB</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab5-tab" data-bs-toggle="pill" href="#tab5" role="tab" aria-selected="false">5. Dokumen</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab6-tab" data-bs-toggle="pill" href="#tab6" role="tab" aria-selected="false">6. Review</a>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="card-body">
                        <div class="tab-content" id="pills-without-border-tabContent">
                            <!-- Tab 1: Identitas -->
                            <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab1-tab">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label>Judul Proposal</label>
                                            <input type="text" name="judul" id="f_judul" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Jenis Kegiatan</label>
                                            <select name="jenis_kegiatan" id="f_jenis" class="form-select" required>
                                                <option value="penelitian">Penelitian</option>
                                                <option value="pengabdian">Pengabdian Kepada Masyarakat</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Abstrak</label>
                                            <textarea name="abstrak" id="f_abstrak" class="form-control" rows="6" required></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="alert alert-info">
                                            <strong>Batas Anggaran:</strong><br>
                                            Rp <?= number_format($maxBudget, 0, ',', '.') ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <button type="button" class="btn btn-primary next-tab">Selanjutnya <i class="fas fa-chevron-right"></i></button>
                                </div>
                            </div>

                            <!-- Tab 2: Anggota -->
                            <div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="tab2-tab">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5>Anggota Dosen</h5>
                                        <div id="dosen-container">
                                            <div class="form-group d-flex mb-2">
                                                <select name="anggota_dosen[]" class="form-select">
                                                    <option value="">-- Pilih Dosen --</option>
                                                    <?php foreach ($dosenList as $d): ?>
                                                        <option value="<?= $d['user_id'] ?>"><?= e($d['nama']) ?> (<?= e($d['nidn']) ?>)</option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="button" class="btn btn-sm btn-success ms-2 add-dosen"><i class="fas fa-plus"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Anggota Mahasiswa</h5>
                                        <div id="mhs-container">
                                            <div class="form-group d-flex mb-2">
                                                <input type="text" name="anggota_mhs[]" class="form-control" placeholder="Nama Mahasiswa">
                                                <button type="button" class="btn btn-sm btn-success ms-2 add-mhs"><i class="fas fa-plus"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end mt-4">
                                    <button type="button" class="btn btn-secondary prev-tab"><i class="fas fa-chevron-left"></i> Sebelumnya</button>
                                    <button type="button" class="btn btn-primary next-tab">Selanjutnya <i class="fas fa-chevron-right"></i></button>
                                </div>
                            </div>

                            <!-- Tab 3: SDGs -->
                            <div class="tab-pane fade" id="tab3" role="tabpanel" aria-labelledby="tab3-tab">
                                <h5>Pilih SDGs yang Didukung</h5>
                                <div class="row">
                                    <?php
                                    $sdgsList = [
                                        '1. Tanpa Kemiskinan', '2. Tanpa Kelaparan', '3. Kehidupan Sehat dan Sejahtera',
                                        '4. Pendidikan Berkualitas', '5. Kesetaraan Gender', '6. Air Bersih dan Sanitasi Layak',
                                        '7. Energi Bersih dan Terjangkau', '8. Pekerjaan Layak dan Pertumbuhan Ekonomi',
                                        '9. Industri, Inovasi dan Infrastruktur', '10. Berkurangnya Kesenjangan',
                                        '11. Kota dan Pemukiman yang Berkelanjutan', '12. Konsumsi dan Produksi yang Bertanggung Jawab',
                                        '13. Penanganan Perubahan Iklim', '14. Ekosistem Lautan', '15. Ekosistem Daratan',
                                        '16. Perdamaian, Keadilan dan Kelembagaan yang Tangguh', '17. Kemitraan untuk Mencapai Tujuan'
                                    ];
                                    foreach ($sdgsList as $index => $sdg) {
                                        echo '<div class="col-md-6 form-group">';
                                        echo '<div class="form-check">';
                                        echo '<input class="form-check-input sdg-check" type="checkbox" name="sdgs[]" value="' . e($sdg) . '" id="sdg_' . $index . '">';
                                        echo '<label class="form-check-label" for="sdg_' . $index . '">' . e($sdg) . '</label>';
                                        echo '</div></div>';
                                    }
                                    ?>
                                </div>
                                <div class="text-end mt-4">
                                    <button type="button" class="btn btn-secondary prev-tab"><i class="fas fa-chevron-left"></i> Sebelumnya</button>
                                    <button type="button" class="btn btn-primary next-tab">Selanjutnya <i class="fas fa-chevron-right"></i></button>
                                </div>
                            </div>

                            <!-- Tab 4: RAB -->
                            <div class="tab-pane fade" id="tab4" role="tabpanel" aria-labelledby="tab4-tab">
                                <h5>Rencana Anggaran Biaya (RAB)</h5>
                                <div class="alert alert-warning" id="rabWarning" style="display:none;">
                                    Total RAB melebihi batas maksimal anggaran Anda (Rp <?= number_format($maxBudget, 0, ',', '.') ?>).
                                </div>
                                <table class="table table-bordered mt-3" id="rabTable">
                                    <thead>
                                        <tr>
                                            <th>Uraian / Item</th>
                                            <th width="15%">Kuantitas</th>
                                            <th width="25%">Harga Satuan (Rp)</th>
                                            <th width="25%">Total (Rp)</th>
                                            <th width="5%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><input type="text" name="rab_item[]" class="form-control form-control-sm rab-input" placeholder="Contoh: ATK"></td>
                                            <td><input type="number" name="rab_qty[]" class="form-control form-control-sm rab-qty rab-input" min="1" value="1"></td>
                                            <td><input type="number" name="rab_price[]" class="form-control form-control-sm rab-price rab-input" min="0" value="0"></td>
                                            <td><input type="text" class="form-control form-control-sm rab-total" readonly value="0"></td>
                                            <td><button type="button" class="btn btn-sm btn-danger remove-rab"><i class="fas fa-trash"></i></button></td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3" class="text-end">Grand Total</th>
                                            <th><input type="text" id="grandTotalDisplay" class="form-control form-control-sm" readonly value="0"></th>
                                            <th><button type="button" class="btn btn-sm btn-success" id="addRab"><i class="fas fa-plus"></i></button></th>
                                        </tr>
                                    </tfoot>
                                </table>
                                <div class="text-end mt-4">
                                    <button type="button" class="btn btn-secondary prev-tab"><i class="fas fa-chevron-left"></i> Sebelumnya</button>
                                    <button type="button" class="btn btn-primary next-tab">Selanjutnya <i class="fas fa-chevron-right"></i></button>
                                </div>
                            </div>

                            <!-- Tab 5: Dokumen -->
                            <div class="tab-pane fade" id="tab5" role="tabpanel" aria-labelledby="tab5-tab">
                                <h5>Unggah Dokumen</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>File Proposal (PDF) <span class="text-danger">*</span></label>
                                            <input type="file" name="file_proposal" id="f_file1" class="form-control" accept=".pdf" required>
                                            <small class="text-muted">Maksimal 5MB.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Surat Pendukung / Mitra (PDF) <span class="text-danger">*</span></label>
                                            <input type="file" name="surat_pendukung" id="f_file2" class="form-control" accept=".pdf" required>
                                            <small class="text-muted">Maksimal 5MB. Jika pengabdian masyarakat, lampirkan surat izin mitra.</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end mt-4">
                                    <button type="button" class="btn btn-secondary prev-tab"><i class="fas fa-chevron-left"></i> Sebelumnya</button>
                                    <button type="button" class="btn btn-primary next-tab" id="btnToReview">Review <i class="fas fa-check"></i></button>
                                </div>
                            </div>

                            <!-- Tab 6: Review -->
                            <div class="tab-pane fade" id="tab6" role="tabpanel" aria-labelledby="tab6-tab">
                                <h4 class="text-center mb-4">Review Ajuan Proposal</h4>
                                <table class="table table-striped">
                                    <tr>
                                        <th width="30%">Judul</th>
                                        <td id="r_judul"></td>
                                    </tr>
                                    <tr>
                                        <th>Jenis Kegiatan</th>
                                        <td id="r_jenis"></td>
                                    </tr>
                                    <tr>
                                        <th>Abstrak</th>
                                        <td id="r_abstrak"></td>
                                    </tr>
                                    <tr>
                                        <th>SDGs</th>
                                        <td id="r_sdgs"></td>
                                    </tr>
                                    <tr>
                                        <th>Total Dana Usulan</th>
                                        <td id="r_dana" class="text-success fw-bold"></td>
                                    </tr>
                                </table>

                                <div class="alert alert-info mt-3">
                                    Silakan pastikan semua data di atas beserta RAB dan dokumen telah diisi dengan benar. 
                                    Proposal akan disimpan sebagai <strong>Draft</strong>, Anda dapat mengeceknya ulang sebelum melakukan klik 'Ajukan ke LPPM' pada menu utama.
                                </div>

                                <div class="text-end mt-4">
                                    <button type="button" class="btn btn-secondary prev-tab"><i class="fas fa-chevron-left"></i> Sebelumnya</button>
                                    <button type="submit" class="btn btn-success" id="btnSubmit"><i class="fas fa-save"></i> Simpan Draft</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Nav tabs logic
    const tabs = ['tab1', 'tab2', 'tab3', 'tab4', 'tab5', 'tab6'];
    
    document.querySelectorAll('.next-tab').forEach(btn => {
        btn.addEventListener('click', function() {
            let activePane = document.querySelector('.tab-pane.active');
            let idx = tabs.indexOf(activePane.id);
            if(idx < tabs.length - 1) {
                let nextTab = document.getElementById(tabs[idx+1] + '-tab');
                let tabInstance = new bootstrap.Tab(nextTab);
                tabInstance.show();
            }
        });
    });

    document.querySelectorAll('.prev-tab').forEach(btn => {
        btn.addEventListener('click', function() {
            let activePane = document.querySelector('.tab-pane.active');
            let idx = tabs.indexOf(activePane.id);
            if(idx > 0) {
                let prevTab = document.getElementById(tabs[idx-1] + '-tab');
                let tabInstance = new bootstrap.Tab(prevTab);
                tabInstance.show();
            }
        });
    });

    // Dynamic fields for Dosen and Mhs
    document.querySelector('.add-dosen').addEventListener('click', function() {
        let clone = document.querySelector('#dosen-container .form-group').cloneNode(true);
        clone.querySelector('select').value = '';
        let btn = clone.querySelector('button');
        btn.classList.replace('btn-success', 'btn-danger');
        btn.classList.replace('add-dosen', 'remove-row');
        btn.innerHTML = '<i class="fas fa-trash"></i>';
        btn.addEventListener('click', function() { clone.remove(); });
        document.getElementById('dosen-container').appendChild(clone);
    });

    document.querySelector('.add-mhs').addEventListener('click', function() {
        let clone = document.querySelector('#mhs-container .form-group').cloneNode(true);
        clone.querySelector('input').value = '';
        let btn = clone.querySelector('button');
        btn.classList.replace('btn-success', 'btn-danger');
        btn.classList.replace('add-mhs', 'remove-row');
        btn.innerHTML = '<i class="fas fa-trash"></i>';
        btn.addEventListener('click', function() { clone.remove(); });
        document.getElementById('mhs-container').appendChild(clone);
    });

    // RAB Logic
    const maxBudget = parseFloat(document.getElementById('maxBudget').value);
    
    function calculateRab() {
        let grandTotal = 0;
        document.querySelectorAll('#rabTable tbody tr').forEach(row => {
            let qty = parseFloat(row.querySelector('.rab-qty').value) || 0;
            let price = parseFloat(row.querySelector('.rab-price').value) || 0;
            let total = qty * price;
            row.querySelector('.rab-total').value = new Intl.NumberFormat('id-ID').format(total);
            grandTotal += total;
        });
        
        document.getElementById('grandTotalDisplay').value = new Intl.NumberFormat('id-ID').format(grandTotal);
        
        if (grandTotal > maxBudget) {
            document.getElementById('rabWarning').style.display = 'block';
            document.getElementById('btnSubmit').disabled = true;
        } else {
            document.getElementById('rabWarning').style.display = 'none';
            document.getElementById('btnSubmit').disabled = false;
        }
        return grandTotal;
    }

    document.getElementById('rabTable').addEventListener('input', function(e) {
        if(e.target.classList.contains('rab-input')) {
            calculateRab();
        }
    });

    document.getElementById('addRab').addEventListener('click', function() {
        let row = `<tr>
            <td><input type="text" name="rab_item[]" class="form-control form-control-sm rab-input" placeholder="Item"></td>
            <td><input type="number" name="rab_qty[]" class="form-control form-control-sm rab-qty rab-input" min="1" value="1"></td>
            <td><input type="number" name="rab_price[]" class="form-control form-control-sm rab-price rab-input" min="0" value="0"></td>
            <td><input type="text" class="form-control form-control-sm rab-total" readonly value="0"></td>
            <td><button type="button" class="btn btn-sm btn-danger remove-rab"><i class="fas fa-trash"></i></button></td>
        </tr>`;
        document.querySelector('#rabTable tbody').insertAdjacentHTML('beforeend', row);
    });

    document.getElementById('rabTable').addEventListener('click', function(e) {
        if(e.target.closest('.remove-rab')) {
            e.target.closest('tr').remove();
            calculateRab();
        }
    });

    // Review Tab populator
    document.getElementById('btnToReview').addEventListener('click', function() {
        document.getElementById('r_judul').textContent = document.getElementById('f_judul').value || '-';
        document.getElementById('r_jenis').textContent = document.getElementById('f_jenis').value || '-';
        document.getElementById('r_abstrak').textContent = document.getElementById('f_abstrak').value || '-';
        
        let sdgs = [];
        document.querySelectorAll('.sdg-check:checked').forEach(cb => { sdgs.push(cb.value); });
        document.getElementById('r_sdgs').textContent = sdgs.length > 0 ? sdgs.join(', ') : '-';
        
        let dana = calculateRab();
        document.getElementById('r_dana').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(dana);
    });
});
</script>
