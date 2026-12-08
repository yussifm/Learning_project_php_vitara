<header class="site-header">
    <div class="container nav-bar">
        <div class="nav-left">
            <a href="/" class="brand-mark">
                <span class="brand-icon" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="#1A1917" stroke-width="1.6">
                        <path d="M3 2.5h10v11L8 10.2 3 13.5v-11z"/>
                    </svg>
                </span>
                <span>Shelfmark</span>
            </a>

            <nav class="nav-links" aria-label="Primary">
                <a href="/" class="nav-link <?= urlIs('/') ? 'is-active' : '' ?>">Home</a>
                <?php if (current_user() !== null) : ?>
                    <a href="/books" class="nav-link <?= str_starts_with(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/book') ? 'is-active' : '' ?>">My Shelf</a>
                <?php endif; ?>
                <a href="/about" class="nav-link <?= urlIs('/about') ? 'is-active' : '' ?>">Architecture</a>
            </nav>
        </div>

        <div class="nav-right">
            <?php if ($user = current_user()) : ?>
                <span class="user-chip"><?= e($user['name']) ?></span>
                <form method="POST" action="/session">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-secondary btn-sm">Sign Out</button>
                </form>
            <?php else : ?>
                <a href="/login" class="nav-link <?= urlIs('/login') ? 'is-active' : '' ?>">Sign In</a>
                <a href="/register" class="btn btn-primary btn-sm">Register</a>
            <?php endif; ?>
        </div>
    </div>
</header>
