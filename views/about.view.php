<?php
/*
|--------------------------------------------------------------------------
| Architecture Walkthrough View (views/about.view.php)
|--------------------------------------------------------------------------
| In-app reference page mapping every PHP For Beginners concept to the exact
| files in this project, making it easy to explain the codebase to others.
*/
require base_path('views/partials/head.php');
?>

<div class="container">
    <?php
    $eyebrow = 'Code Walkthrough';
    $actionHtml = '<a href="/books" class="btn btn-secondary btn-sm">Open Shelf</a>';
    require base_path('views/partials/banner.php');
    ?>

    <div class="card reveal" style="margin-bottom: 24px;">
        <p class="page-eyebrow">Request Lifecycle</p>
        <h2 class="book-title" style="margin-bottom: 10px;">How a single request flows through Shelfmark</h2>
        <p class="book-author">
            When someone visits <span class="code-chip">/book?id=1</span> or submits a <span class="code-chip">PATCH</span> form, the app follows a predictable pipeline:
            <span class="code-chip">public/index.php</span> &rarr; <span class="code-chip">bootstrap.php</span> (Service Container) &rarr; <span class="code-chip">Core\Router</span> (CSRF + Middleware) &rarr; <span class="code-chip">Http\Controllers</span> &rarr; <span class="code-chip">views/*.view.php</span>.
        </p>
    </div>

    <div class="card reveal">
        <p class="page-eyebrow">Course Concept Map</p>
        <h2 class="book-title" style="margin-bottom: 16px;">Where each PHP fundamental lives</h2>
        <table class="architecture-table">
            <thead>
                <tr>
                    <th>Concept</th>
                    <th>File(s)</th>
                    <th>What to Explain</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Front Controller &amp; PRG</td>
                    <td><span class="code-chip">public/index.php</span></td>
                    <td>Boots the session, handles <span class="code-chip">_method</span> spoofing, catches <span class="code-chip">ValidationException</span>, and unflashes session data.</td>
                </tr>
                <tr>
                    <td>Router &amp; Middleware</td>
                    <td><span class="code-chip">Core/Router.php</span>, <span class="code-chip">Core/Middleware/</span></td>
                    <td>Maps URIs and HTTP verbs to controllers, enforces CSRF tokens on writes, and restricts routes to <span class="code-chip">auth</span> or <span class="code-chip">guest</span>.</td>
                </tr>
                <tr>
                    <td>Service Container</td>
                    <td><span class="code-chip">Core/Container.php</span>, <span class="code-chip">bootstrap.php</span></td>
                    <td>Registers the database factory once so controllers resolve <span class="code-chip">App::resolve(Database::class)</span> without re-configuring PDO.</td>
                </tr>
                <tr>
                    <td>PDO &amp; SQL Injection Defense</td>
                    <td><span class="code-chip">Core/Database.php</span></td>
                    <td>Separates SQL structure from user values using prepared statements (<span class="code-chip">prepare()</span> + <span class="code-chip">execute()</span>) with emulated prepares disabled.</td>
                </tr>
                <tr>
                    <td>Authorization &amp; XSS Defense</td>
                    <td><span class="code-chip">Core/functions.php</span></td>
                    <td>Uses <span class="code-chip">authorize()</span> to verify book ownership (HTTP 403) and <span class="code-chip">e()</span> to escape every dynamic string in HTML.</td>
                </tr>
                <tr>
                    <td>Form Validation Objects</td>
                    <td><span class="code-chip">Http/Forms/*.php</span>, <span class="code-chip">Core/Validator.php</span></td>
                    <td>Keeps controllers thin by encapsulating field validation rules and flashing safe old input (never passwords).</td>
                </tr>
                <tr>
                    <td>Authentication &amp; Hashing</td>
                    <td><span class="code-chip">Core/Authenticator.php</span></td>
                    <td>Verifies Bcrypt hashes with <span class="code-chip">password_verify()</span>, regenerates session IDs against fixation, and destroys session cookies on logout.</td>
                </tr>
                <tr>
                    <td>Composer &amp; Pest Testing</td>
                    <td><span class="code-chip">composer.json</span>, <span class="code-chip">tests/Unit/</span></td>
                    <td>Provides PSR-4 autoloading for <span class="code-chip">Core\</span> and <span class="code-chip">Http\</span> plus automated unit tests via <span class="code-chip">composer test</span>.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php require base_path('views/partials/footer.php'); ?>
