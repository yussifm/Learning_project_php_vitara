<?php
/*
|--------------------------------------------------------------------------
| Sign-In View (views/session/create.view.php)
|--------------------------------------------------------------------------
| Renders the login form alongside a Demo Account callout so evaluators or
| students can test the hosted app in one click.
*/
require base_path('views/partials/head.php');
?>

<div class="container container-narrow">
    <?php
    $eyebrow = 'Authentication';
    require base_path('views/partials/banner.php');
    ?>

    <div class="demo-callout reveal">
        <div class="demo-callout-header">
            <span class="page-eyebrow" style="margin: 0;">Seeded Demo Account</span>
            <button type="button" id="fill-demo-btn" class="btn btn-secondary btn-sm">Fill Demo Credentials</button>
        </div>
        <div class="demo-creds">
            Email: <strong>demo@readingroom.app</strong> &middot; Password: <strong>password123</strong>
        </div>
    </div>

    <div class="card reveal">
        <form method="POST" action="/session" class="form-stack">
            <?= csrf_field() ?>

            <div class="field">
                <label class="field-label" for="email">Email Address</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    class="input"
                    required
                    autocomplete="email"
                    value="<?= e((string) old('email')) ?>"
                    placeholder="demo@readingroom.app"
                >
                <?php if (isset($errors['email'])) : ?>
                    <p class="field-error"><?= e($errors['email']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field">
                <label class="field-label" for="password">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="input"
                    required
                    autocomplete="current-password"
                    placeholder="Enter your password"
                >
                <?php if (isset($errors['password'])) : ?>
                    <p class="field-error"><?= e($errors['password']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-actions" style="justify-content: space-between;">
                <a href="/register" class="field-hint">Need an account? Register</a>
                <button type="submit" class="btn btn-primary">Sign In</button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        // Convenience helper: populate the demo email/password fields when clicked.
        var btn = document.getElementById('fill-demo-btn');
        if (!btn) return;
        btn.addEventListener('click', function () {
            document.getElementById('email').value = 'demo@readingroom.app';
            document.getElementById('password').value = 'password123';
        });
    })();
</script>

<?php require base_path('views/partials/footer.php'); ?>
