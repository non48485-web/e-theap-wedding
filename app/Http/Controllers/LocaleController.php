<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LocaleController extends Controller
{
    /**
     * Switch the active UI language between Khmer (km) and English (en).
     */
    public function switch(Request $request, string $locale): RedirectResponse|JsonResponse
    {
        abort_unless(in_array($locale, ['km', 'en'], true), 404);

        session(['locale' => $locale]);
        App::setLocale($locale);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'locale' => $locale,
            ]);
        }

        return redirect()->back();
    }
}
