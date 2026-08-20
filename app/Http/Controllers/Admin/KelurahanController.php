<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\UploadsMedia;
use App\Models\Kelurahan;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class KelurahanController extends Controller
{
    use UploadsMedia;

    public function index()
    {
        return view('admin.kelurahan.index', ['items' => Kelurahan::with('author')->latest()->get()]);
    }

    public function create()
    {
        return view('admin.kelurahan.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        unset($data['image']);
        $data['image'] = $this->handleMedia($request, 'image', 'uploads/kelurahan', null);
        $data['user_id'] = auth()->id();
        $item = Kelurahan::create($data);
        ActivityLogger::log('create', 'kelurahan', 'Membuat kelurahan: '.$item->name);

        return redirect()->route('admin.kelurahan.index')->with('success', 'Kelurahan berhasil dibuat.');
    }

    public function show(Kelurahan $kelurahan)
    {
        $this->authorize('view', $kelurahan);
        return view('admin.kelurahan.show', ['item' => $kelurahan]);
    }

    public function edit(Kelurahan $kelurahan)
    {
        $this->authorize('update', $kelurahan);
        return view('admin.kelurahan.form', ['item' => $kelurahan]);
    }

    public function update(Request $request, Kelurahan $kelurahan)
    {
        $this->authorize('update', $kelurahan);
        $data = $this->validated($request);
        unset($data['image']);
        $data['image'] = $this->handleMedia($request, 'image', 'uploads/kelurahan', $kelurahan->image);
        $kelurahan->update($data);
        ActivityLogger::log('update', 'kelurahan', 'Memperbarui kelurahan: '.$kelurahan->name);

        return redirect()->route('admin.kelurahan.index')->with('success', 'Kelurahan berhasil diperbarui.');
    }

    public function destroy(Kelurahan $kelurahan)
    {
        $this->authorize('delete', $kelurahan);
        ActivityLogger::log('delete', 'kelurahan', 'Menghapus kelurahan: '.$kelurahan->name);
        $kelurahan->delete();

        return redirect()->route('admin.kelurahan.index')->with('success', 'Kelurahan berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:25'],
            'email' => ['nullable', 'email', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:30720'],
        ]);
    }
}