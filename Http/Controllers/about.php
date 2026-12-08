<?php

/*
|--------------------------------------------------------------------------
| Architecture & Guide Controller (Http/Controllers/about.php)
|--------------------------------------------------------------------------
| Controllers keep PHP logic separate from HTML templates: prepare any data
| needed for the page, then call view() to render the matching template.
*/

declare(strict_types=1);

// Render views/about.view.php and pass $heading for the page title and banner.
view('about.view.php', [
    'heading' => 'Architecture & Guide',
]);
