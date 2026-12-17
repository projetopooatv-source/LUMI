<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'title' => 'required|string|max:255',
            'group_name' => 'nullable|string|max:255',
            'event_date' => 'required|date',
            'event_time' => 'nullable',
            'city' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'ticket_url' => 'nullable|url|max:2048',
        ]);

        Event::create($dados);

        return redirect()->route('events.index')
            ->with('success', 'Evento cadastrado com sucesso!');
    }
}