<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Supported application locales.
     *
     * @var list<string>
     */
    private const SUPPORTED_LOCALES = ['km', 'en'];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $requested = $request->query('lang');

        if (is_string($requested) && in_array($requested, self::SUPPORTED_LOCALES, true)) {
            session(['locale' => $requested]);
            $locale = $requested;
        } else {
            $sessionLocale = session('locale');
            $locale = is_string($sessionLocale) && in_array($sessionLocale, self::SUPPORTED_LOCALES, true)
                ? $sessionLocale
                : config('app.locale', 'km');
        }

        App::setLocale($locale);

        return $next($request);
    }
}
