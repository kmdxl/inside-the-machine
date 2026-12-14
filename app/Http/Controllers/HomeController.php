<?php

namespace App\Http\Controllers;

use App\Models\Component;

class HomeController extends Controller
{
    public function index()
    {
        $featuredComponents = Component::orderBy('id')
            ->limit(4)
            ->get();

        return view('home', compact('featuredComponents'));
    }

    public function about()
    {
        return view('about');
    }
}