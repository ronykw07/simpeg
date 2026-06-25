<?php if ($message = flash('success')): ?>
    <div class="alert alert-success" role="alert"><?= e($message) ?></div>
<?php endif; ?>

<?php if ($message = flash('error')): ?>
    <div class="alert alert-danger" role="alert"><?= e($message) ?></div>
<?php endif; ?>
