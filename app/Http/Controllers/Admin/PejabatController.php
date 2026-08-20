<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\UploadsMedia;
use App\Models\Pejabat;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class PejabatController extends Controller
{
    use UploadsMedia;

    public function index()
    {
        return view('admin.pejabat.index', ['items' => Pejabat::with('author')->orderBy('sort_order')->get()]);
    }

    public function create()
    {
        return view('admin.pejabat.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        unset($data['image']);
        $data['image'] = $this->handleMedia($request, 'image', 'uploads/pejabat', null);
        $data['user_id'] = auth()->id();
        $item = Pejabat::create($data);
        ActivityLogger::log('create', 'pejabat', 'Membuat pejabat: '.$item->nama);

        return redirect()->route('admin.pejabat.index')->with('success', 'Pejabat berhasil dibuat.');
    }

    public function show(Pejabat $pejabat)
    {
        $this->authorize('view', $pejabat);
        return view('admin.pejabat.show', ['item' => $pejabat]);
    }

    public function edit(Pejabat $pejabat)
    {
        $this->authorize('update', $pejabat);
        return view('admin.pejabat.form', ['item' => $pejabat]);
    }

    public function update(Request $request, Pejabat $pejabat)
    {
        $this->authorize('update', $pejabat);
        $data = $this->validated($request);
        unset($data['image']);
        $data['image'] = $this->handleMedia($request, 'image', 'uploads/pejabat', $pejabat->image);
        $pejabat->update($data);
        ActivityLogger::log('update', 'pejabat', 'Memperbarui pejabat: '.$pejabat->nama);

        return redirect()->route('admin.pejabat.index')->with('success', 'Pejabat berhasil diperbarui.');
    }

    public function destroy(Pejabat $pejabat)
    {
        $this->authorize('delete', $pejabat);
        ActivityLogger::log('delete', 'pejabat', 'Menghapus pejabat: '.$pejabat->nama);
        $pejabat->delete();

        return redirect()->route('admin.pejabat.index')->with('success', 'Pejabat berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:255'],
            'pangkat_golongan' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'in:active,inactive'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:30720'],
        ]);
    }
}