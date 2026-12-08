<?php

/*
|--------------------------------------------------------------------------
| Log Out Controller (Http/Controllers/session/destroy.php)
|--------------------------------------------------------------------------
| Handles DELETE /session (submitted via POST + _method=DELETE + CSRF token)
| so malicious third-party links cannot force-log-out a user via GET.
*/

declare(strict_types=1);

use Core\Authenticator;

(new Authenticator())->logout();

redirect('/');
