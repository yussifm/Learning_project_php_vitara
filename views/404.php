<?php
$heading = 'Page Not Found';
require base_path('views/partials/head.php');
?>
<div class="container container-narrow">
    <div class="card empty-state">
        <p class="page-eyebrow">HTTP 404</p>
        <h2>That page or shelf record could not be found.</h2>
        <p>The URL may have moved, or the requested book record does not exist.</p>
        <a href="/" class="btn btn-primary">Return Home</a>
    </div>
</div>
<?php require base_path('views/partials/footer.php'); ?>
