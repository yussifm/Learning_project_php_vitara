<?php require base_path('views/partials/head.php'); ?>

<div class="container container-narrow">
    <?php
    $eyebrow = 'New Shelf Entry';
    $actionHtml = '<a href="/books" class="btn btn-secondary btn-sm">Back to Shelf</a>';
    require base_path('views/partials/banner.php');
    ?>

    <div class="card reveal">
        <form method="POST" action="/books" class="form-stack">
            <?= csrf_field() ?>
            <?php $book = null; ?>
            <?php require base_path('views/books/_form.php'); ?>

            <div class="form-actions">
                <a href="/books" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Book</button>
            </div>
        </form>
    </div>
</div>

<?php require base_path('views/partials/footer.php'); ?>
