<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Agenda;

class AgendaController extends Controller
{
    public function index()
    {
        $agendas = Agenda::published()->orderBy('start_datetime')->paginate(10);
        return view('public.agenda.index', compact('agendas'));
    }

    public function show(string $slug)
    {
        $agenda = Agenda::published()->where('slug', $slug)->firstOrFail();
        return view('public.agenda.show', compact('agenda'));
    }
}