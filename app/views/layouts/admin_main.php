<?php Auth::requireLogin(); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= e($title ?? APP_NAME) ?></title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport">
    <link rel="icon" href="<?= asset('kaiadmin/assets/img/kaiadmin/favicon.ico') ?>" type="image/x-icon">

    <script src="<?= asset('kaiadmin/assets/js/plugin/webfont/webfont.min.js') ?>"></script>
    <script>
        WebFont.load({
            google: { families: ['Public Sans:300,400,500,600,700'] },
            custom: {
                families: [
                    'Font Awesome 5 Solid',
                    'Font Awesome 5 Regular',
                    'Font Awesome 5 Brands',
                    'simple-line-icons'
                ],
                urls: ['<?= asset('kaiadmin/assets/css/fonts.min.css') ?>']
            },
            active: function () {
                sessionStorage.fonts = true;
            }
        });
    </script>

    <link href="<?= asset('kaiadmin/assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= asset('kaiadmin/assets/css/plugins.min.css') ?>" rel="stylesheet">
    <link href="<?= asset('kaiadmin/assets/css/kaiadmin.min.css') ?>" rel="stylesheet">
    <link href="<?= asset('kaiadmin/assets/css/fonts.min.css') ?>" rel="stylesheet">
    <link href="<?= asset('css/custom.css') ?>" rel="stylesheet">
</head>
<body>
<div class="wrapper">
    <?php require APP_PATH . '/views/layouts/admin_sidebar.php'; ?>
    <div class="main-panel">
        <?php require APP_PATH . '/views/layouts/admin_topbar.php'; ?>
        <main class="container">
            <div class="page-inner app-content">
                <div class="page-header">
                    <h3 class="fw-bold mb-3"><?= e($title ?? 'Dashboard') ?></h3>
                    <ul class="breadcrumbs mb-3">
                        <li class="nav-home">
                            <a href="<?= url('/dashboard') ?>">
                                <i class="icon-home"></i>
                            </a>
                        </li>
                        <li class="separator">
                            <i class="icon-arrow-right"></i>
                        </li>
                        <li class="nav-item">
                            <span><?= e($title ?? 'Dashboard') ?></span>
                        </li>
                    </ul>
                </div>
                <?php require APP_PATH . '/views/partials/alert.php'; ?>
                <?= $content ?>
            </div>
        </main>
        <footer class="footer">
            <div class="container-fluid d-flex justify-content-between">
                <div><?= e(APP_NAME) ?></div>
                <div><?= e(date('Y')) ?></div>
            </div>
        </footer>
    </div>
</div>

<!-- Core JS Files from CDN -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

<!-- Plugins from CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.scrollbar/0.2.11/jquery.scrollbar.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mouse0270-bootstrap-notify/3.1.7/bootstrap-notify.min.js"></script>

<!-- Theme Custom Script -->
<script src="<?= asset('js/custom.js') ?>?v=<?= time() ?>"></script>
</body>
</html>
