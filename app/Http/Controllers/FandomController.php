<?php

namespace App\Http\Controllers;

use App\Models\Fandom;

class FandomController extends Controller
{
    public function index()
    {
        $fandoms = Fandom::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('fandoms.index', compact('fandoms'));
    }

    public function show($slug)
    {
        $fandom = Fandom::where('slug', $slug)
            ->where('is_active', true)
            ->withCount('users')
            ->firstOrFail();

        return view('fandoms.show', compact('fandom'));
    }
}