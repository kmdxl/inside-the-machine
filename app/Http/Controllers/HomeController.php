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

        $componentCount = Component::count();

        return view('home', compact('featuredComponents', 'componentCount'));
    }

    public function about()
    {
        return view('about');
    }
}
