<?php
/*
|--------------------------------------------------------------------------
| Single Book Detail View (views/books/show.view.php)
|--------------------------------------------------------------------------
| Displays full metadata and notes for one book, plus an Edit link and a
| method-spoofed DELETE form protected by a CSRF token.
*/
require base_path('views/partials/head.php');
?>

<div class="container container-narrow">
    <?php
    $eyebrow = 'Shelf Entry #' . (string) $book['id'];
    $actionHtml = '<a href="/books" class="btn btn-secondary btn-sm">Back to Shelf</a>';
    require base_path('views/partials/banner.php');
    ?>

    <?php if (!empty($flashSuccess)) : ?>
        <div class="flash-banner" role="status">
            <span><?= e($flashSuccess) ?></span>
        </div>
    <?php endif; ?>

    <article class="card reveal">
        <div class="book-card-top" style="margin-bottom: 18px;">
            <div>
                <p class="book-author" style="font-size: 1rem;">
                    By <?= e($book['author']) ?>
                    <?php if (!empty($book['published_year'])) : ?>
                        <span class="meta-muted"> &middot; <?= e((string) $book['published_year']) ?></span>
                    <?php endif; ?>
                </p>
                <div style="margin-top: 10px;">
                    <?= render_stars($book['rating'] !== null ? (int) $book['rating'] : null) ?>
                </div>
            </div>

            <span class="badge <?= e(status_badge_class((string) $book['status'])) ?>">
                <?= e(status_label((string) $book['status'])) ?>
            </span>
        </div>

        <div style="padding-top: 18px; border-top: 1px solid var(--border-hairline);">
            <p class="page-eyebrow" style="margin-bottom: 10px;">Reading Notes</p>
            <?php if (!empty($book['notes'])) : ?>
                <p class="book-detail-notes"><?= e($book['notes']) ?></p>
            <?php else : ?>
                <p class="book-author">No takeaways recorded yet. Use Edit Entry to add notes as you read.</p>
            <?php endif; ?>
        </div>

        <div class="detail-actions">
            <a href="/books/edit?id=<?= e((string) $book['id']) ?>" class="btn btn-primary">Edit Entry</a>

            <?php // Delete uses POST + _method=DELETE so Core\Router routes it to books/destroy.php. ?>
            <form method="POST" action="/book">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="DELETE">
                <input type="hidden" name="id" value="<?= e((string) $book['id']) ?>">
                <button type="submit" class="btn btn-danger">Delete Book</button>
            </form>
        </div>
    </article>
</div>

<?php require base_path('views/partials/footer.php'); ?>
