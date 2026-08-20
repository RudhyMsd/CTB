<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        return view('admin.layanan.index', ['items' => Layanan::with('author')->latest()->get()]);
    }

    public function create()
    {
        return view('admin.layanan.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $item = Layanan::create($data);
        ActivityLogger::log('create', 'layanan', 'Membuat layanan: '.$item->title);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil dibuat.');
    }

    public function show(Layanan $layanan)
    {
        $this->authorize('view', $layanan);
        return view('admin.layanan.show', ['item' => $layanan]);
    }

    public function edit(Layanan $layanan)
    {
        $this->authorize('update', $layanan);
        return view('admin.layanan.form', ['item' => $layanan]);
    }

    public function update(Request $request, Layanan $layanan)
    {
        $this->authorize('update', $layanan);
        $layanan->update($this->validated($request));
        ActivityLogger::log('update', 'layanan', 'Memperbarui layanan: '.$layanan->title);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        $this->authorize('delete', $layanan);
        ActivityLogger::log('delete', 'layanan', 'Menghapus layanan: '.$layanan->title);
        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'requirements' => ['nullable', 'string'],
            'prosedur' => ['nullable', 'string'],
            'estimasi_waktu' => ['nullable', 'string', 'max:255'],
            'biaya' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }
}