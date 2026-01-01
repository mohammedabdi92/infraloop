<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch($locale)
    {
        // Validate locale
        if (!in_array($locale, ['en', 'ar'])) {
            abort(400);
        }

        // Store locale in session
        session(['locale' => $locale]);

        // Redirect back to previous page
        return redirect()->back();
    }
}
