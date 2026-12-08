<?php
/*
|--------------------------------------------------------------------------
| Create Book View (views/books/create.view.php)
|--------------------------------------------------------------------------
| Renders a POST /books form with a CSRF token and includes _form.php
| for the shared book input fields.
*/
require base_path('views/partials/head.php');
?>

<div class="container container-narrow">
    <?php
    $eyebrow = 'New Shelf Entry';
    $actionHtml = '<a href="/books" class="btn btn-secondary btn-sm">Back to Shelf</a>';
    require base_path('views/partials/banner.php');
    ?>

    <div class="card reveal">
        <form method="POST" action="/books" class="form-stack">
            <?php // Hidden CSRF token required by Core\Router on all non-GET submissions. ?>
            <?= csrf_field() ?>
            <?php // Set $book = null so _form.php knows we are creating a new entry, not editing. ?>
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
