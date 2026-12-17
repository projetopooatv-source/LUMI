<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Fandom;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        $fandoms = Fandom::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('auth.register', compact('fandoms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'country' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'preferred_language' => ['required', Rule::in(['pt_BR', 'en', 'ko', 'ja', 'es'])],
            'fandom_ids' => ['nullable', 'array'],
            'fandom_ids.*' => ['integer', Rule::exists('fandoms', 'id')->where('is_active', true)],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'date_of_birth' => $validated['date_of_birth'],
            'country' => $validated['country'],
            'state' => $validated['state'] ?? null,
            'city' => $validated['city'] ?? null,
            'preferred_language' => $validated['preferred_language'],
            'password' => $validated['password'],
            'is_private' => true,
        ]);

        if (!empty($validated['fandom_ids'])) {
            $user->fandoms()->sync($validated['fandom_ids']);
        }

        event(new Registered($user));
        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}

