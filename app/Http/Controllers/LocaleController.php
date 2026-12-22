<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'string', 'in:en,ar'],
            'return_to' => ['nullable', 'string', 'max:2048'],
        ]);

        $destination = $validated['return_to'] ?? '/';
        $parts = parse_url($destination);

        if (
            ! str_starts_with($destination, '/')
            || str_starts_with($destination, '//')
            || str_contains($destination, '\\')
            || isset($parts['scheme'])
            || isset($parts['host'])
        ) {
            $destination = '/';
        }

        return redirect()
            ->to($destination)
            ->withCookie(cookie('itm_locale', $validated['locale'], 60 * 24 * 365));
    }
}
