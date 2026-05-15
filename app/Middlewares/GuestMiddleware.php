<?php

declare(strict_types=1);

namespace App\Middlewares;

use App\Helpers\Helper;

final class GuestMiddleware
{
    public function handle(): bool
    {
        if (!empty($_SESSION['admin_id'])) {
            Helper::redirect('/');
            return false;
        }
        return true;
    }
}
