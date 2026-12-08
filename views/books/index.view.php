<?php
/*
|--------------------------------------------------------------------------
| Books Shelf Index View (views/books/index.view.php)
|--------------------------------------------------------------------------
| Displays status filter tabs, a GET search form, a one-time flash success
| banner, and the user's filtered grid of book cards.
*/
require base_path('views/partials/head.php');
?>

<div class="container">
    <?php
    $eyebrow = 'Library';
    $actionHtml = '<a href="/books/create" class="btn btn-primary">Add a Book</a>';
    require base_path('views/partials/banner.php');
    ?>

    <?php // Show temporary flash banner (set by store/destroy/register) if present. ?>
    <?php if (!empty($flashSuccess)) : ?>
        <div class="flash-banner" role="status">
            <span><?= e($flashSuccess) ?></span>
        </div>
    <?php endif; ?>

    <div class="toolbar">
        <div class="filter-tabs" role="navigation" aria-label="Filter by reading status">
            <?php // Preserve any active search query (?q=...) with urlencode() when switching status tabs. ?>
            <a href="/books<?= $searchQuery !== '' ? '?q=' . urlencode($searchQuery) : '' ?>" class="filter-tab <?= $activeStatus === 'all' ? 'is-active' : '' ?>">
                All <span class="filter-count"><?= e((string) $counts['all']) ?></span>
            </a>
            <a href="/books?status=reading<?= $searchQuery !== '' ? '&q=' . urlencode($searchQuery) : '' ?>" class="filter-tab <?= $activeStatus === 'reading' ? 'is-active' : '' ?>">
                Reading <span class="filter-count"><?= e((string) $counts['reading']) ?></span>
            </a>
            <a href="/books?status=want_to_read<?= $searchQuery !== '' ? '&q=' . urlencode($searchQuery) : '' ?>" class="filter-tab <?= $activeStatus === 'want_to_read' ? 'is-active' : '' ?>">
                Want to Read <span class="filter-count"><?= e((string) $counts['want_to_read']) ?></span>
            </a>
            <a href="/books?status=finished<?= $searchQuery !== '' ? '&q=' . urlencode($searchQuery) : '' ?>" class="filter-tab <?= $activeStatus === 'finished' ? 'is-active' : '' ?>">
                Finished <span class="filter-count"><?= e((string) $counts['finished']) ?></span>
            </a>
        </div>

        <?php // GET form puts ?q=... in the URL so filtered search views are bookmarkable. ?>
        <form method="GET" action="/books" class="search-form">
            <?php if ($activeStatus !== 'all') : ?>
                <input type="hidden" name="status" value="<?= e($activeStatus) ?>">
            <?php endif; ?>
            <input
                type="search"
                name="q"
                class="input"
                value="<?= e($searchQuery) ?>"
                placeholder="Search title or author..."
                aria-label="Search title or author"
                style="width: 220px;"
            >
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            <?php if ($searchQuery !== '') : ?>
                <a href="/books<?= $activeStatus !== 'all' ? '?status=' . urlencode($activeStatus) : '' ?>" class="btn btn-secondary btn-sm">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (empty($books)) : ?>
        <div class="card empty-state reveal">
            <h2>No books match this view yet.</h2>
            <p>
                <?php if ($searchQuery !== '' || $activeStatus !== 'all') : ?>
                    Try clearing your filter or search query, or add a new book to this shelf.
                <?php else : ?>
                    Your reading shelf is empty. Add your first book to start tracking progress and notes.
                <?php endif; ?>
            </p>
            <a href="/books/create" class="btn btn-primary">Add Your First Book</a>
        </div>
    <?php else : ?>
        <div class="books-grid">
            <?php foreach ($books as $book) : ?>
                <article class="book-card reveal">
                    <div>
                        <div class="book-card-top">
                            <div>
                                <h2 class="book-title">
                                    <a href="/book?id=<?= e((string) $book['id']) ?>"><?= e($book['title']) ?></a>
                                </h2>
                                <p class="book-author">
                                    <?= e($book['author']) ?>
                                    <?php if (!empty($book['published_year'])) : ?>
                                        <span class="meta-muted"> &middot; <?= e((string) $book['published_year']) ?></span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <span class="badge <?= e(status_badge_class((string) $book['status'])) ?>">
                                <?= e(status_label((string) $book['status'])) ?>
                            </span>
                        </div>

                        <?php if (!empty($book['notes'])) : ?>
                            <p class="book-excerpt" style="margin-top: 14px;"><?= e($book['notes']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="book-card-footer">
                        <?= render_stars($book['rating'] !== null ? (int) $book['rating'] : null) ?>
                        <a href="/book?id=<?= e((string) $book['id']) ?>" class="btn btn-secondary btn-sm">View Notes</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require base_path('views/partials/footer.php'); ?>
