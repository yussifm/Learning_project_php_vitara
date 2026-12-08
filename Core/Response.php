<?php

/*
|--------------------------------------------------------------------------
| HTTP Status Code Constants (Core/Response.php)
|--------------------------------------------------------------------------
| Replaces "magic numbers" like 403 and 404 with readable named constants
| so authorization and error checks self-document their intent.
*/

declare(strict_types=1);

namespace Core;

class Response
{
    public const int OK = 200;
    public const int FORBIDDEN = 403;
    public const int NOT_FOUND = 404;
}
