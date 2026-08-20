<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index()
    {
        return view('admin.agenda.index', ['items' => Agenda::with('author')->latest()->get()]);
    }

    public function create()
    {
        return view('admin.agenda.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $item = Agenda::create($data);
        ActivityLogger::log('create', 'agenda', 'Membuat agenda: '.$item->title);

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil dibuat.');
    }

    public function show(Agenda $agenda)
    {
        $this->authorize('view', $agenda);
        return view('admin.agenda.show', ['item' => $agenda]);
    }

    public function edit(Agenda $agenda)
    {
        $this->authorize('update', $agenda);
        return view('admin.agenda.form', ['item' => $agenda]);
    }

    public function update(Request $request, Agenda $agenda)
    {
        $this->authorize('update', $agenda);
        $agenda->update($this->validated($request));
        ActivityLogger::log('update', 'agenda', 'Memperbarui agenda: '.$agenda->title);

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda)
    {
        $this->authorize('delete', $agenda);
        ActivityLogger::log('delete', 'agenda', 'Menghapus agenda: '.$agenda->title);
        $agenda->delete();

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'event_date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);
    }
}