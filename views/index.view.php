<?php
/*
|--------------------------------------------------------------------------
| Home View (views/index.view.php)
|--------------------------------------------------------------------------
| Displays a personalized reading dashboard + "Currently Reading" cards when
| signed in, or a clean feature overview for guests visiting Shelfmark.
*/
require base_path('views/partials/head.php');
?>

<div class="container">
    <section class="hero-section reveal">
        <p class="page-eyebrow">Personal Reading Ledger</p>
        <?php // Alternative PHP control syntax (if ... : ... else : ... endif;) keeps mixed HTML readable. ?>
        <?php if ($user = current_user()) : ?>
            <h1 class="hero-title">Welcome back, <?= e($user['name']) ?>.</h1>
            <p class="hero-lead">
                Keep a quiet, deliberate record of every book you are reading, queueing next, or reflecting on after the final chapter.
            </p>
            <div class="hero-actions">
                <a href="/books" class="btn btn-primary">Open My Shelf</a>
                <a href="/books/create" class="btn btn-secondary">Log a Book</a>
            </div>
        <?php else : ?>
            <h1 class="hero-title">A calm home for the books you read and remember.</h1>
            <p class="hero-lead">
                Track reading status, rate finished titles, and store personal takeaways. Built from scratch with clean PHP, PDO prepared statements, custom routing, and session authentication.
            </p>
            <div class="hero-actions">
                <a href="/login" class="btn btn-primary">Sign In or Try Demo</a>
                <a href="/register" class="btn btn-secondary">Create an Account</a>
                <a href="/about" class="btn btn-secondary">Read the Architecture</a>
            </div>
        <?php endif; ?>
    </section>

    <?php if (current_user() !== null) : ?>
        <?php // Cast integer stats to (string) and escape via e() for consistent safe rendering. ?>
        <section class="stat-grid reveal">
            <div class="stat-card">
                <div class="stat-label">Total Books</div>
                <div class="stat-value"><?= e((string) $stats['total']) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Reading Now</div>
                <div class="stat-value"><?= e((string) $stats['reading']) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Finished</div>
                <div class="stat-value"><?= e((string) $stats['finished']) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Want to Read</div>
                <div class="stat-value"><?= e((string) $stats['want_to_read']) ?></div>
            </div>
        </section>

        <?php if (!empty($currentlyReading)) : ?>
            <section class="card reveal">
                <div class="page-banner" style="margin-bottom: 20px; padding-bottom: 16px;">
                    <div>
                        <p class="page-eyebrow">Active Focus</p>
                        <h2 class="book-title" style="font-size: 1.5rem; margin: 0;">Currently Reading</h2>
                    </div>
                    <a href="/books?status=reading" class="btn btn-secondary btn-sm">View Filtered Shelf</a>
                </div>
                <div class="books-grid">
                    <?php foreach ($currentlyReading as $book) : ?>
                        <article class="book-card">
                            <div>
                                <div class="book-card-top">
                                    <div>
                                        <h3 class="book-title">
                                            <a href="/book?id=<?= e((string) $book['id']) ?>"><?= e($book['title']) ?></a>
                                        </h3>
                                        <p class="book-author"><?= e($book['author']) ?></p>
                                    </div>
                                    <span class="badge <?= e(status_badge_class((string) $book['status'])) ?>">
                                        <?= e(status_label((string) $book['status'])) ?>
                                    </span>
                                </div>
                                <?php if (!empty($book['notes'])) : ?>
                                    <p class="book-excerpt" style="margin-top: 12px;"><?= e($book['notes']) ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="book-card-footer">
                                <?php // render_stars() returns safe pre-built inline SVG markup. ?>
                                <?= render_stars($book['rating'] !== null ? (int) $book['rating'] : null) ?>
                                <a href="/book?id=<?= e((string) $book['id']) ?>" class="btn btn-secondary btn-sm">Open Entry</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    <?php else : ?>
        <?php // Guest overview bento cards explaining the architecture at a glance. ?>
        <section class="bento-grid">
            <div class="card card-interactive col-span-6 reveal">
                <p class="page-eyebrow">01 / Custom Micro-Framework</p>
                <h2 class="book-title">Front Controller &amp; Method Spoofing</h2>
                <p class="book-author" style="margin-top: 8px;">
                    Every request enters <span class="code-chip">public/index.php</span>, passes through <span class="code-chip">Core\Router</span>, enforces CSRF tokens on non-GET requests, and dispatches to single-purpose controllers.
                </p>
            </div>
            <div class="card card-interactive col-span-6 reveal">
                <p class="page-eyebrow">02 / Portable PDO Layer</p>
                <h2 class="book-title">SQLite Zero-Config + MySQL Ready</h2>
                <p class="book-author" style="margin-top: 8px;">
                    <span class="code-chip">Core\Database</span> uses prepared statements everywhere to block SQL injection, defaulting to local SQLite and switching automatically when cloud MySQL environment variables are present.
                </p>
            </div>
            <div class="card card-interactive col-span-4 reveal">
                <p class="page-eyebrow">03 / Security</p>
                <h2 class="book-title">Bcrypt &amp; Ownership</h2>
                <p class="book-author" style="margin-top: 8px;">
                    Passwords are hashed with Bcrypt, sessions regenerate IDs on sign-in, and <span class="code-chip">authorize()</span> returns HTTP 403 on unauthorized record access.
                </p>
            </div>
            <div class="card card-interactive col-span-4 reveal">
                <p class="page-eyebrow">04 / PRG Pattern</p>
                <h2 class="book-title">Flash Errors &amp; Old Input</h2>
                <p class="book-author" style="margin-top: 8px;">
                    Form objects throw <span class="code-chip">ValidationException</span>, caught centrally to flash errors and safe old values before redirecting back.
                </p>
            </div>
            <div class="card card-interactive col-span-4 reveal">
                <p class="page-eyebrow">05 / Verification</p>
                <h2 class="book-title">Composer &amp; Pest Tests</h2>
                <p class="book-author" style="margin-top: 8px;">
                    PSR-4 autoloading maps <span class="code-chip">Core\</span> and <span class="code-chip">Http\</span> cleanly, backed by fast unit tests via <span class="code-chip">./vendor/bin/pest</span>.
                </p>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php require base_path('views/partials/footer.php'); ?>
