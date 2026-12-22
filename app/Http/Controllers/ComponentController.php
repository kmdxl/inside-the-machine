<?php

namespace App\Http\Controllers;

use App\Models\Component;

class ComponentController extends Controller
{
    public function index()
    {
        $components = Component::orderBy('id')->get();

        return view('components.index', compact('components'));
    }

    public function show(int $id)
    {
        $component = Component::findOrFail($id);

        return view('components.show', compact('component'));
    }
}
