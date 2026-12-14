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

        $contentSections = preg_split(
            '/\R{2,}(?=العربية(?:\R|$))/u',
            trim($component->content),
            2
        );

        $englishContent = preg_replace('/^ENGLISH\R*/u', '', $contentSections[0] ?? '');
        $arabicContent = isset($contentSections[1])
            ? preg_replace('/^العربية\R*/u', '', $contentSections[1])
            : '';

        return view('components.show', compact(
            'component',
            'englishContent',
            'arabicContent'
        ));
    }
}
