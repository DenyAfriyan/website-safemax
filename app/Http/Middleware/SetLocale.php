<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->query()['lang'] ?? null;

        if (in_array($locale, ['id', 'en'], true)) {
            $request->session()->put('site_locale', $locale);
        }

        app()->setLocale($request->session()->get('site_locale', 'id'));

        return $next($request);
    }
}
