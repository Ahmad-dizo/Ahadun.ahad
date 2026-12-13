<?php

// Middleware hii huweka locale iliyohifadhiwa kwenye session kwa ombi.
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    // Kazi hii inaweka lugha ya mtumiaji kwa kila ombi.
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale', 'sw');

        if (! in_array($locale, ['sw', 'en'], true)) {
            $locale = 'sw';
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
