<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\UploadsMedia;
use App\Models\Formulir;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class FormulirController extends Controller
{
    use UploadsMedia;

    public function index()
    {
        return view('admin.formulir.index', ['items' => Formulir::with('author')->latest()->get()]);
    }

    public function create()
    {
        return view('admin.formulir.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $request->validate(['file' => ['required', 'file', 'mimes:pdf', 'max:30720']]);
        $data['file'] = $this->handleMedia($request, 'file', 'uploads/formulir', null);
        $data['user_id'] = auth()->id();
        $item = Formulir::create($data);
        ActivityLogger::log('create', 'formulir', 'Membuat formulir: '.$item->title);

        return redirect()->route('admin.formulir.index')->with('success', 'Formulir berhasil dibuat.');
    }

    public function show(Formulir $formulir)
    {
        $this->authorize('view', $formulir);
        return view('admin.formulir.show', ['item' => $formulir]);
    }

    public function edit(Formulir $formulir)
    {
        $this->authorize('update', $formulir);
        return view('admin.formulir.form', ['item' => $formulir]);
    }

    public function update(Request $request, Formulir $formulir)
    {
        $this->authorize('update', $formulir);
        $data = $this->validated($request);
        $data['file'] = $this->handleMedia($request, 'file', 'uploads/formulir', $formulir->file);
        $formulir->update($data);
        ActivityLogger::log('update', 'formulir', 'Memperbarui formulir: '.$formulir->title);

        return redirect()->route('admin.formulir.index')->with('success', 'Formulir berhasil diperbarui.');
    }

    public function destroy(Formulir $formulir)
    {
        $this->authorize('delete', $formulir);
        ActivityLogger::log('delete', 'formulir', 'Menghapus formulir: '.$formulir->title);
        $formulir->delete();

        return redirect()->route('admin.formulir.index')->with('success', 'Formulir berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:30720'],
        ]);
    }
}