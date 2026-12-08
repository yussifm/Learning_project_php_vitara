<?php
/*
|--------------------------------------------------------------------------
| Edit Book View (views/books/edit.view.php)
|--------------------------------------------------------------------------
| Submits a POST form with _method=PATCH (method spoofing) to update the
| selected book record while reusing views/books/_form.php.
*/
require base_path('views/partials/head.php');
?>

<div class="container container-narrow">
    <?php
    $eyebrow = 'Edit Shelf Entry';
    $actionHtml = '<a href="/book?id=' . e((string) $book['id']) . '" class="btn btn-secondary btn-sm">Cancel</a>';
    require base_path('views/partials/banner.php');
    ?>

    <div class="card reveal">
        <form method="POST" action="/book" class="form-stack">
            <?= csrf_field() ?>
            <?php // HTML forms only send GET/POST; _method tells public/index.php to treat this as PATCH. ?>
            <input type="hidden" name="_method" value="PATCH">
            <input type="hidden" name="id" value="<?= e((string) $book['id']) ?>">

            <?php // $book is passed into _form.php to pre-populate the inputs. ?>
            <?php require base_path('views/books/_form.php'); ?>

            <div class="form-actions">
                <a href="/book?id=<?= e((string) $book['id']) ?>" class="btn btn-secondary">Back</a>
                <button type="submit" class="btn btn-primary">Update Book</button>
            </div>
        </form>
    </div>
</div>

<?php require base_path('views/partials/footer.php'); ?>
