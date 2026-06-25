<?php
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($scriptDir && str_starts_with($requestPath, $scriptDir)) {
    $requestPath = substr($requestPath, strlen($scriptDir));
}
$currentPath = '/' . trim($requestPath, '/');
if ($currentPath === '//') {
    $currentPath = '/';
}

$hasActivePath = static fn (array $items): bool => in_array($currentPath, array_column($items, 'path'), true);
$visibleItems = static fn (array $items): array => array_values(array_filter($items, static fn ($item) => $item['visible'] ?? true));
$canAccessReports = class_exists('ReportController') ? ReportController::canAccessReports() : Auth::can('reports.view');
$canAccessCuti = class_exists('CutiController') ? CutiController::canAccessCutiMenu() : (Auth::can('cuti.view') || Auth::can('cuti.create') || Auth::can('cuti.approve'));

$renderItem = static function (string $path, string $label, string $icon, bool $visible = true, array $activePaths = []) use ($currentPath): void {
    if (!$visible) {
        return;
    }
    $activeTargets = array_merge([$path], $activePaths);
    $active = in_array($currentPath, $activeTargets, true) || ($path === '/dashboard' && $currentPath === '/');
    ?>
    <li class="nav-item <?= $active ? 'active' : '' ?>">
        <a href="<?= url($path) ?>">
            <i class="<?= e($icon) ?>"></i>
            <p><?= e($label) ?></p>
        </a>
    </li>
    <?php
};

$renderGroup = static function (string $id, string $label, string $icon, array $items) use ($currentPath, $visibleItems, $hasActivePath): void {
    $items = $visibleItems($items);
    if (empty($items)) {
        return;
    }

    $active = $hasActivePath($items);
    ?>
    <li class="nav-item <?= $active ? 'active submenu' : '' ?>">
        <a data-bs-toggle="collapse" data-toggle="collapse" href="#<?= e($id) ?>" class="<?= $active ? '' : 'collapsed' ?>" aria-expanded="<?= $active ? 'true' : 'false' ?>">
            <i class="<?= e($icon) ?>"></i>
            <p><?= e($label) ?></p>
            <span class="caret"></span>
        </a>
        <div class="collapse <?= $active ? 'show' : '' ?>" id="<?= e($id) ?>">
            <ul class="nav nav-collapse">
                <?php foreach ($items as $item): ?>
                    <li class="<?= $currentPath === $item['path'] ? 'active' : '' ?>">
                        <a href="<?= url($item['path']) ?>">
                            <span class="sub-item"><?= e($item['label']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </li>
    <?php
};
?>

<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <div class="logo-header" data-background-color="dark">
            <a href="<?= url('/dashboard') ?>" class="logo">
                <span class="navbar-brand app-logo-text"><?= e(APP_NAME) ?></span>
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
    </div>

    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <?php $renderItem('/dashboard', 'Dashboard', 'fas fa-home'); ?>

                <li class="nav-section">
                    <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
                    <h4 class="text-section">Modul</h4>
                </li>

                <?php
                $renderGroup('menu-users', 'User & Role', 'fas fa-users-cog', [
                    ['path' => '/users', 'label' => 'User', 'visible' => Auth::can('users.view')],
                    ['path' => '/roles', 'label' => 'Role', 'visible' => Auth::can('users.view')],
                    ['path' => '/permissions', 'label' => 'Permission', 'visible' => Auth::can('users.view')],
                ]);

                $renderGroup('menu-kepegawaian', 'Kepegawaian', 'fas fa-id-card', [
                    ['path' => '/unit-kerja', 'label' => 'Unit Kerja', 'visible' => Auth::can('pegawai.view')],
                    ['path' => '/pegawai', 'label' => 'Pegawai Tendik', 'visible' => Auth::can('pegawai.view')],
                    ['path' => '/dosen', 'label' => 'Dosen', 'visible' => Auth::can('pegawai.view')],
                    ['path' => '/jabatan-struktural', 'label' => 'Jabatan Struktural', 'visible' => Auth::can('pegawai.view')],
                    ['path' => '/jabatan-fungsional', 'label' => 'Jabatan Fungsional', 'visible' => Auth::can('pegawai.view')],
                ]);

                $renderGroup('menu-jafung', 'Karir Dosen', 'fas fa-user-graduate', [
                    ['path' => '/jafung-saya', 'label' => 'Jafung Saya', 'visible' => Auth::hasRole('dosen') && Auth::can('jafung.create')],
                    ['path' => '/pengajuan-jafung', 'label' => 'Approval Jafung', 'visible' => Auth::can('jafung.verify')],
                    ['path' => '/sertifikasi-dosen', 'label' => 'Sertifikasi Dosen', 'visible' => Auth::can('jafung.view')],
                ]);

                $renderGroup('menu-cuti', 'Cuti', 'fas fa-calendar-check', [
                    ['path' => '/cuti', 'label' => 'Pengajuan Cuti', 'visible' => $canAccessCuti],
                    ['path' => '/riwayat-cuti', 'label' => 'Riwayat Cuti', 'visible' => $canAccessCuti],
                ]);

                $renderGroup('menu-sarpras', 'Sarpras', 'fas fa-wrench', [
                    ['path' => '/komplain', 'label' => 'Komplain Sarpras', 'visible' => Auth::can('sarpras.view') || Auth::can('sarpras.create') || Auth::can('sarpras.update')],
                    ['path' => '/kategori-sarpras', 'label' => 'Kategori Sarpras', 'visible' => Auth::can('sarpras.view')],
                ]);

                $renderGroup('menu-proposal', 'Kemahasiswaan', 'fas fa-file-signature', [
                    ['path' => '/proposal', 'label' => 'Proposal Mahasiswa', 'visible' => Auth::can('proposal.view') || Auth::can('proposal.create')],
                    ['path' => '/tracking-proposal', 'label' => 'Tracking Proposal', 'visible' => Auth::can('proposal.view') || Auth::can('proposal.create')],
                    ['path' => '/unit-mahasiswa', 'label' => 'Unit Mahasiswa', 'visible' => Auth::can('proposal.verify') || Auth::can('proposal.approve')],
                ]);

                $renderGroup('menu-litabmas', 'Litabmas', 'fas fa-flask', [
                    ['path' => '/litabmas', 'label' => 'Proposal Saya', 'visible' => Auth::can('litabmas.view') || Auth::can('litabmas.create')],
                    ['path' => '/litabmas/lppm', 'label' => 'Dashboard LPPM', 'visible' => Auth::can('litabmas.lppm')],
                    ['path' => '/litabmas/reviewer', 'label' => 'Tugas Review', 'visible' => Auth::can('litabmas.review')],
                ]);

                if (Auth::check() && class_exists('LitabmasModel')) {
                    $lModel = new LitabmasModel();
                    $approved = $lModel->db->query("SELECT id, judul FROM litabmas_proposal WHERE user_id = " . Auth::id() . " AND status IN ('disetujui_lppm', 'direview', 'selesai', 'revisi')")->fetchAll();
                    if ($approved) {
                        foreach ($approved as $p) {
                            $shortJdl = (strlen($p['judul']) > 20) ? substr($p['judul'], 0, 20) . '...' : $p['judul'];
                            $renderGroup('menu-pelaksanaan-'.$p['id'], 'Pelaksanaan: ' . $shortJdl, 'fas fa-tasks', [
                                ['path' => '/litabmas/pelaksanaan/catatan?id='.$p['id'], 'label' => 'Catatan Harian', 'visible' => true],
                                ['path' => '/litabmas/pelaksanaan/kemajuan?id='.$p['id'], 'label' => 'Laporan Kemajuan', 'visible' => true],
                                ['path' => '/litabmas/pelaksanaan/akhir?id='.$p['id'], 'label' => 'Laporan Akhir', 'visible' => true],
                            ]);
                        }
                    }
                }


                $renderGroup('menu-settings', 'Pengaturan', 'fas fa-cogs', [
                    ['path' => '/settings', 'label' => 'Pengaturan Sistem', 'visible' => Auth::can('settings.view')],
                    ['path' => '/unit-kerja', 'label' => 'Unit Kerja', 'visible' => Auth::can('settings.view') || Auth::can('pegawai.view')],
                    ['path' => '/unit-mahasiswa', 'label' => 'Unit Mahasiswa', 'visible' => Auth::can('settings.view') || Auth::can('proposal.verify') || Auth::can('proposal.approve')],
                    ['path' => '/role-permissions', 'label' => 'Role Permission Builder', 'visible' => Auth::can('settings.view')],
                    ['path' => '/jabatan-permissions', 'label' => 'Permission Jabatan', 'visible' => Auth::can('settings.view')],
                    ['path' => '/user-additional-roles', 'label' => 'Role Tambahan User', 'visible' => Auth::can('settings.view')],
                    ['path' => '/approval-workflow-builder', 'label' => 'Workflow Approval Cuti', 'visible' => Auth::can('settings.view')],
                    ['path' => '/setting-approval-cuti', 'label' => 'Setting Approval Cuti', 'visible' => Auth::can('settings.view')],
                    ['path' => '/setting-notifikasi-jafung', 'label' => 'Setting Notifikasi Jafung', 'visible' => Auth::can('settings.view')],
                ]);
                ?>

                <li class="nav-section">
                    <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
                    <h4 class="text-section">Akun</h4>
                </li>

                <?php $renderItem('/reports', 'Laporan', 'fas fa-chart-bar', $canAccessReports); ?>
                <?php $renderItem('/logout', 'Logout', 'fas fa-sign-out-alt'); ?>
            </ul>
        </div>
    </div>
</div>
