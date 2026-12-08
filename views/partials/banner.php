<?php
/*
|--------------------------------------------------------------------------
| Page Header Banner Partial (views/partials/banner.php)
|--------------------------------------------------------------------------
| Reusable top header showing an optional $eyebrow label, the $heading title,
| and an optional right-side action button ($actionHtml).
*/
?><div class="page-banner">
    <div>
        <?php if (!empty($eyebrow)) : ?>
            <p class="page-eyebrow"><?= e($eyebrow) ?></p>
        <?php endif; ?>
        <h1 class="page-title"><?= e($heading) ?></h1>
    </div>
    <?php // $actionHtml is trusted HTML prepared by the parent view template. ?>
    <?php if (!empty($actionHtml)) : ?>
        <div><?= $actionHtml ?></div>
    <?php endif; ?>
</div>
