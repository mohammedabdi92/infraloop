<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the about page.
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Display the services page.
     */
    public function services()
    {
        return view('services');
    }
}
