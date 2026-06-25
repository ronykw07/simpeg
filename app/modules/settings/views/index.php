<div class="card settings-shortcut-card">
    <div class="card-body d-flex align-items-center justify-content-between gap-3 flex-wrap">
        <div>
            <h4 class="card-title mb-1">Shortcut Pengaturan</h4>
            <p class="card-category mb-0">Pilih menu pengaturan lanjutan dari dropdown.</p>
        </div>
        <div class="dropdown">
            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                Pilih Pengaturan
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <?php foreach ($settingsLinks as $link): ?>
                    <li><a class="dropdown-item" href="<?= e($link['url']) ?>"><?= e($link['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>

<?php require APP_PATH . '/views/partials/crud_page.php'; ?>
