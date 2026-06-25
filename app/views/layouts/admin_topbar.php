<?php
$user = Auth::user() ?? [];
$name = $user['name'] ?? '-';
$initial = strtoupper(substr($name, 0, 1));
?>

<div class="main-header">
    <div class="main-header-logo">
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

    <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
        <div class="container-fluid">
            <div class="navbar-header-left d-none d-lg-flex align-items-center">
                <h5 class="mb-0 fw-semibold"><?= e($title ?? 'Dashboard') ?></h5>
            </div>

            <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="<?= url('/dashboard') ?>" aria-label="Dashboard">
                        <i class="fas fa-home"></i>
                    </a>
                </li>
                <li class="nav-item topbar-user dropdown hidden-caret">
                    <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                        <div class="avatar-sm">
                            <span class="avatar-title rounded-circle bg-primary text-white"><?= e($initial) ?></span>
                        </div>
                        <span class="profile-username">
                            <span class="op-7">Halo,</span>
                            <span class="fw-bold"><?= e($name) ?></span>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-user animated fadeIn">
                        <li>
                            <div class="user-box">
                                <div class="avatar-lg">
                                    <span class="avatar-title rounded-circle bg-primary text-white"><?= e($initial) ?></span>
                                </div>
                                <div class="u-text">
                                    <h4><?= e($name) ?></h4>
                                    <p class="text-muted"><?= e($user['email'] ?? '-') ?></p>
                                    <span class="badge badge-primary"><?= e($user['role_name'] ?? Auth::role() ?? '-') ?></span>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="<?= url('/logout') ?>">Logout</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</div>
