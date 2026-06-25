<?php
$dashboardNotifications = $dashboardNotifications ?? [];
$isMahasiswa = $isMahasiswa ?? false;
$mahasiswaCounts = $mahasiswaCounts ?? [];
?>

<style>
    /* Menggunakan class spesifik agar tidak bentrok dengan sidebar */
    .db-container {
        padding: 10px;
    }
    .db-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    .db-card {
        background: #fff;
        border-radius: 8px;
        padding: 20px;
        display: flex;
        align-items: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        transition: transform 0.2s;
        border: 1px solid #eee;
    }
    .db-card:hover {
        transform: translateY(-5px);
    }
    .db-card-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-right: 15px;
        color: #fff;
    }
    .db-card-info h3 {
        margin: 0;
        font-size: 0.9rem;
        color: #666;
        text-transform: uppercase;
    }
    .db-card-info strong {
        font-size: 1.5rem;
        color: #333;
    }
    /* Warna Ikon */
    .bg-tendik { background-color: #3498db; }
    .bg-dosen { background-color: #2ecc71; }
    .bg-cuti { background-color: #f39c12; }
    .bg-jafung { background-color: #9b59b6; }
    .bg-komplain { background-color: #e74c3c; }
    .bg-proposal { background-color: #1abc9c; }
    .bg-aa { background: linear-gradient(135deg, #4e73df, #224abe); }
    .bg-lektor { background: linear-gradient(135deg, #1cc88a, #13855c); }
    .bg-lektor-kepala { background: linear-gradient(135deg, #36b9cc, #258391); }
    .bg-guru-besar { background: linear-gradient(135deg, #f6c23e, #dda20a); }
    .bg-mhs-proposal { background: linear-gradient(135deg, #667eea, #764ba2); }
    .bg-mhs-pending { background: linear-gradient(135deg, #f093fb, #f5576c); }
    .bg-mhs-approved { background: linear-gradient(135deg, #4facfe, #00f2fe); }
    .bg-mhs-rejected { background: linear-gradient(135deg, #fa709a, #fee140); }
    .bg-mhs-komplain { background: linear-gradient(135deg, #a18cd1, #fbc2eb); }
    .db-hero {
        background: linear-gradient(135deg, #ffffff, #f4f7ff);
        border: 1px solid #e7ebf5;
        border-radius: 14px;
        padding: 22px 24px;
        margin-bottom: 22px;
        box-shadow: 0 8px 24px rgba(31,45,61,.06);
    }
    .db-hero h2 { margin: 0 0 6px; color: #1f2d3d; }
    .db-hero p { margin: 0; color: #667085; }
    .db-card.modern {
        border-radius: 16px;
        border: 1px solid #e7ebf5;
        box-shadow: 0 10px 30px rgba(31,45,61,.07);
    }
    .db-card.modern .db-card-icon { border-radius: 16px; }
    .db-card-info small { display:block; color:#8a94a6; margin-top:4px; }
    
    .db-notif-card {
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        border-left: 4px solid #f39c12;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .db-notif-card h3 {
        align-items: center;
        display: flex;
        gap: 10px;
        margin: 0 0 14px;
    }
    .db-notif-list {
        display: grid;
        gap: 12px;
    }
    .db-notif-item {
        align-items: flex-start;
        background: #f8fafc;
        border: 1px solid #edf1f5;
        border-radius: 8px;
        color: inherit;
        display: grid;
        gap: 12px;
        grid-template-columns: 44px minmax(0, 1fr);
        padding: 12px;
        text-decoration: none;
        transition: border-color .2s, box-shadow .2s, transform .2s;
    }
    .db-notif-item:hover {
        border-color: #cfe0f8;
        box-shadow: 0 8px 20px rgba(31,45,61,.06);
        color: inherit;
        text-decoration: none;
        transform: translateY(-1px);
    }
    .db-notif-icon {
        align-items: center;
        border-radius: 8px;
        color: #fff;
        display: inline-flex;
        height: 44px;
        justify-content: center;
        width: 44px;
    }
    .db-notif-content {
        min-width: 0;
    }
    .db-notif-head {
        align-items: flex-start;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: space-between;
        margin-bottom: 4px;
    }
    .db-notif-title {
        color: #1f2d3d;
        font-weight: 700;
        line-height: 1.35;
    }
    .db-notif-message {
        color: #4b5563;
        line-height: 1.5;
        margin: 0;
        overflow-wrap: anywhere;
    }
    .db-notif-meta {
        color: #7b8794;
        display: block;
        font-size: 12px;
        margin-top: 6px;
    }
    .db-notif-empty {
        align-items: center;
        background: #f8fafc;
        border: 1px dashed #d9e2ec;
        border-radius: 8px;
        color: #7b8794;
        display: flex;
        gap: 10px;
        padding: 14px;
    }
</style>

<div class="db-container">
    <h1 style="margin-bottom: 20px;">Dashboard</h1>

    <?php if ($isMahasiswa): ?>
        <!-- ===== DASHBOARD MAHASISWA ===== -->
        <div class="db-hero">
            <h2><i class="fas fa-graduation-cap" style="color:#667eea;"></i> Dashboard Mahasiswa</h2>
            <p>
                <?php if (!empty($mahasiswaCounts['unit_nama'])): ?>
                    Selamat datang, unit <strong><?= e($mahasiswaCounts['unit_nama']) ?></strong>. Berikut ringkasan aktivitas Anda.
                <?php else: ?>
                    Selamat datang! Akun Anda belum terhubung dengan Unit Mahasiswa. Hubungi admin untuk mapping unit.
                <?php endif; ?>
            </p>
        </div>

        <div class="db-grid">
            <div class="db-card modern">
                <div class="db-card-icon bg-mhs-proposal"><i class="fas fa-file-signature"></i></div>
                <div class="db-card-info">
                    <h3>Total Proposal</h3>
                    <strong><?= e($mahasiswaCounts['proposal_total'] ?? 0) ?></strong>
                    <small>Semua proposal Anda</small>
                </div>
            </div>
            <div class="db-card modern">
                <div class="db-card-icon bg-mhs-pending"><i class="fas fa-clock"></i></div>
                <div class="db-card-info">
                    <h3>Sedang Diproses</h3>
                    <strong><?= e($mahasiswaCounts['proposal_pending'] ?? 0) ?></strong>
                    <small>Menunggu verifikasi</small>
                </div>
            </div>
            <div class="db-card modern">
                <div class="db-card-icon bg-mhs-approved"><i class="fas fa-check-circle"></i></div>
                <div class="db-card-info">
                    <h3>Disetujui</h3>
                    <strong><?= e($mahasiswaCounts['proposal_approved'] ?? 0) ?></strong>
                    <small>Proposal disetujui/selesai</small>
                </div>
            </div>
            <div class="db-card modern">
                <div class="db-card-icon bg-mhs-rejected"><i class="fas fa-times-circle"></i></div>
                <div class="db-card-info">
                    <h3>Ditolak</h3>
                    <strong><?= e($mahasiswaCounts['proposal_rejected'] ?? 0) ?></strong>
                    <small>Proposal ditolak</small>
                </div>
            </div>
            <div class="db-card modern">
                <div class="db-card-icon bg-mhs-komplain"><i class="fas fa-wrench"></i></div>
                <div class="db-card-info">
                    <h3>Komplain Sarpras</h3>
                    <strong><?= e($mahasiswaCounts['komplain_total'] ?? 0) ?></strong>
                    <small>Laporan sarana prasarana</small>
                </div>
            </div>
        </div>

    <?php elseif (!empty($isBiroKepegawaian) && !empty($biroStats)): ?>
        <!-- ===== DASHBOARD BIRO KEPEGAWAIAN ===== -->
        <div class="db-hero">
            <h2><i class="fas fa-briefcase" style="color:#4e73df;"></i> Dashboard Biro Kepegawaian</h2>
            <p>Ringkasan data pegawai dan komposisi jabatan fungsional dosen aktif.</p>
        </div>

        <div class="db-grid">
            <div class="db-card modern">
                <div class="db-card-icon bg-dosen"><i class="fas fa-chalkboard-teacher"></i></div>
                <div class="db-card-info"><h3>Total Dosen</h3><strong><?= e($biroStats['total_dosen']) ?></strong><small>Seluruh pegawai dosen</small></div>
            </div>
            <div class="db-card modern">
                <div class="db-card-icon bg-tendik"><i class="fas fa-users-cog"></i></div>
                <div class="db-card-info"><h3>Total Tendik</h3><strong><?= e($biroStats['total_tendik']) ?></strong><small>Seluruh tenaga kependidikan</small></div>
            </div>
            <div class="db-card modern">
                <div class="db-card-icon bg-aa"><i class="fas fa-user-graduate"></i></div>
                <div class="db-card-info"><h3>Jafung AA</h3><strong><?= e($biroStats['jafung_breakdown']['Asisten Ahli'] ?? 0) ?></strong><small>Asisten Ahli</small></div>
            </div>
            <div class="db-card modern">
                <div class="db-card-icon bg-lektor"><i class="fas fa-award"></i></div>
                <div class="db-card-info"><h3>Jafung Lektor</h3><strong><?= e($biroStats['jafung_breakdown']['Lektor'] ?? 0) ?></strong><small>Dosen Lektor</small></div>
            </div>
            <div class="db-card modern">
                <div class="db-card-icon bg-lektor-kepala"><i class="fas fa-medal"></i></div>
                <div class="db-card-info"><h3>Lektor Kepala</h3><strong><?= e($biroStats['jafung_breakdown']['Lektor Kepala'] ?? 0) ?></strong><small>Dosen Lektor Kepala</small></div>
            </div>
            <div class="db-card modern">
                <div class="db-card-icon bg-guru-besar"><i class="fas fa-crown"></i></div>
                <div class="db-card-info"><h3>Guru Besar</h3><strong><?= e($biroStats['jafung_breakdown']['Guru Besar'] ?? 0) ?></strong><small>Profesor/Guru Besar</small></div>
            </div>
        </div>
    <?php else: ?>
        <!-- ===== DASHBOARD PEGAWAI UMUM ===== -->
    <div class="db-grid">
        <div class="db-card">
            <div class="db-card-icon bg-tendik"><i class="fas fa-users-cog"></i></div>
            <div class="db-card-info"><h3>Tendik</h3><strong><?= e($counts['tendik']) ?></strong></div>
        </div>
        
        <div class="db-card">
            <div class="db-card-icon bg-dosen"><i class="fas fa-chalkboard-teacher"></i></div>
            <div class="db-card-info"><h3>Dosen</h3><strong><?= e($counts['dosen']) ?></strong></div>
        </div>

        <div class="db-card">
            <div class="db-card-icon bg-cuti"><i class="fas fa-calendar-alt"></i></div>
            <div class="db-card-info"><h3>Cuti</h3><strong><?= e($counts['cuti']) ?></strong></div>
        </div>

        <div class="db-card">
            <div class="db-card-icon bg-jafung"><i class="fas fa-award"></i></div>
            <div class="db-card-info"><h3>Jafung</h3><strong><?= e($counts['jafung']) ?></strong></div>
        </div>

        <div class="db-card">
            <div class="db-card-icon bg-komplain"><i class="fas fa-exclamation-circle"></i></div>
            <div class="db-card-info"><h3>Komplain</h3><strong><?= e($counts['komplain']) ?></strong></div>
        </div>

        <div class="db-card">
            <div class="db-card-icon bg-proposal"><i class="fas fa-file-invoice"></i></div>
            <div class="db-card-info"><h3>Proposal</h3><strong><?= e($counts['proposal']) ?></strong></div>
        </div>
    </div>

    <?php endif; ?>

    <div class="db-notif-card">
        <h3><i class="fas fa-bell" style="color: #f39c12;"></i> Notifikasi</h3>
        <?php if (empty($dashboardNotifications)): ?>
            <div class="db-notif-empty">
                <i class="fas fa-check-circle"></i>
                <span>
                    <?php if ($isMahasiswa): ?>
                        Belum ada notifikasi proposal atau komplain sarpras.
                    <?php else: ?>
                        Belum ada notifikasi pengajuan jabatan fungsional atau approval cuti.
                    <?php endif; ?>
                </span>
            </div>
        <?php else: ?>
            <div class="db-notif-list">
                <?php foreach ($dashboardNotifications as $notification): ?>
                    <a class="db-notif-item" href="<?= e($notification['link'] ?? url('/dashboard')) ?>">
                        <span class="db-notif-icon bg-<?= e($notification['color'] ?? 'secondary') ?>">
                            <i class="<?= e($notification['icon'] ?? 'fas fa-info') ?>"></i>
                        </span>
                        <span class="db-notif-content">
                            <span class="db-notif-head">
                                <span class="db-notif-title"><?= e($notification['title'] ?? 'Notifikasi') ?></span>
                                <span class="badge bg-light text-dark"><?= e($notification['badge'] ?? 'Info') ?></span>
                            </span>
                            <p class="db-notif-message"><?= e($notification['message'] ?? '-') ?></p>
                            <span class="db-notif-meta"><?= e($notification['meta'] ?? '-') ?></span>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

