<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'content' => ['required', 'string', 'max:3000'],
        ]);

        Auth::user()->posts()->create([
            'content' => $request->content,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Publicação criada!');
    }
}
