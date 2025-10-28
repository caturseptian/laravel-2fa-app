<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Tentukan ke mana user diarahkan jika belum login.
     */
    protected function redirectTo($request): ?string
    {
        if (! $request->expectsJson()) {
            // Arahkan ke form login kita
            return route('login');
        }

        return null;
    }
}
