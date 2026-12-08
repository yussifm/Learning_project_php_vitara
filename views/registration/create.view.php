<?php
/*
|--------------------------------------------------------------------------
| Registration View (views/registration/create.view.php)
|--------------------------------------------------------------------------
| Displays the account creation form. Name and email use old() to keep
| user input after a validation error, while password always stays blank.
*/
require base_path('views/partials/head.php');
?>

<div class="container container-narrow">
    <?php
    $eyebrow = 'Membership';
    require base_path('views/partials/banner.php');
    ?>

    <div class="card reveal">
        <form method="POST" action="/register" class="form-stack">
            <?= csrf_field() ?>

            <div class="field">
                <label class="field-label" for="name">Full Name</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    class="input"
                    required
                    autocomplete="name"
                    value="<?= e((string) old('name')) ?>"
                    placeholder="Maya Lin"
                >
                <?php if (isset($errors['name'])) : ?>
                    <p class="field-error"><?= e($errors['name']) ?></p>
                <?php endif; ?>
            </div>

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
                    placeholder="you@example.com"
                >
                <?php if (isset($errors['email'])) : ?>
                    <p class="field-error"><?= e($errors['email']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field">
                <label class="field-label" for="password">Password</label>
                <?php // Never pre-fill password inputs via old() for security reasons. ?>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="input"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    placeholder="Minimum 8 characters"
                >
                <?php if (isset($errors['password'])) : ?>
                    <p class="field-error"><?= e($errors['password']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-actions" style="justify-content: space-between;">
                <a href="/login" class="field-hint">Already have an account? Sign in</a>
                <button type="submit" class="btn btn-primary">Create Account</button>
            </div>
        </form>
    </div>
</div>

<?php require base_path('views/partials/footer.php'); ?>
