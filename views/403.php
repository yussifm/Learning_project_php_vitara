<?php
/*
|--------------------------------------------------------------------------
| HTTP 403 Forbidden View (views/403.php)
|--------------------------------------------------------------------------
| Rendered by abort(403) when authorize() or verify_csrf() blocks access.
*/
$heading = 'Unauthorized';
require base_path('views/partials/head.php');
?>
<div class="container container-narrow">
    <div class="card empty-state">
        <p class="page-eyebrow">HTTP 403</p>
        <h2>You do not have permission to access this resource.</h2>
        <p>Ownership checks prevent viewing or modifying another reader's shelf entries, and state-changing requests require a valid CSRF token.</p>
        <a href="/" class="btn btn-primary">Return Home</a>
    </div>
</div>
<?php require base_path('views/partials/footer.php'); ?>
