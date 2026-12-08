<?php require base_path('views/partials/head.php'); ?>

<div class="container container-narrow">
    <?php
    $eyebrow = 'Edit Shelf Entry';
    $actionHtml = '<a href="/book?id=' . e((string) $book['id']) . '" class="btn btn-secondary btn-sm">Cancel</a>';
    require base_path('views/partials/banner.php');
    ?>

    <div class="card reveal">
        <form method="POST" action="/book" class="form-stack">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PATCH">
            <input type="hidden" name="id" value="<?= e((string) $book['id']) ?>">

            <?php require base_path('views/books/_form.php'); ?>

            <div class="form-actions">
                <a href="/book?id=<?= e((string) $book['id']) ?>" class="btn btn-secondary">Back</a>
                <button type="submit" class="btn btn-primary">Update Book</button>
            </div>
        </form>
    </div>
</div>

<?php require base_path('views/partials/footer.php'); ?>
