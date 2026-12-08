<div class="page-banner">
    <div>
        <?php if (!empty($eyebrow)) : ?>
            <p class="page-eyebrow"><?= e($eyebrow) ?></p>
        <?php endif; ?>
        <h1 class="page-title"><?= e($heading) ?></h1>
    </div>
    <?php if (!empty($actionHtml)) : ?>
        <div><?= $actionHtml ?></div>
    <?php endif; ?>
</div>
