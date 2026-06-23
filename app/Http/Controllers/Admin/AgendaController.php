<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\AdminLog;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index()
    {
        $agendas = Agenda::latest('start_datetime')->paginate(15);
        return view('admin.agendas.index', compact('agendas'));
    }

    public function create()
    {
        return view('admin.agendas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'location'       => 'nullable|string|max:255',
            'organizer'      => 'nullable|string|max:255',
            'start_datetime' => 'required|date',
            'end_datetime'   => 'nullable|date|after_or_equal:start_datetime',
            'status'         => 'required|in:akan_datang,berlangsung,selesai,gagal_verifikasi',
            'is_published'   => 'boolean',
        ]);

        $validated['created_by']   = auth()->id();
        $validated['is_published'] = $request->boolean('is_published', true);

        $agenda = Agenda::create($validated);

        AdminLog::record('created', 'Agenda', $agenda->id, "Agenda dibuat: {$agenda->title}");

        return redirect()->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil ditambahkan.');
    }

    public function edit(Agenda $agenda)
    {
        $agenda->load('author');

        return view('admin.agendas.edit', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'location'       => 'nullable|string|max:255',
            'organizer'      => 'nullable|string|max:255',
            'start_datetime' => 'required|date',
            'end_datetime'   => 'nullable|date|after_or_equal:start_datetime',
            'status'         => 'required|in:akan_datang,berlangsung,selesai,gagal_verifikasi',
            'is_published'   => 'boolean',
        ]);

        $validated['is_published'] = $request->boolean('is_published');
        $agenda->update($validated);

        AdminLog::record('updated', 'Agenda', $agenda->id, "Agenda diperbarui: {$agenda->title}");

        return redirect()->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda)
    {
        AdminLog::record('deleted', 'Agenda', $agenda->id, "Agenda dihapus: {$agenda->title}");
        $agenda->delete();

        return redirect()->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil dihapus.');
    }
}
