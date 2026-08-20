<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\UploadsMedia;
use App\Models\Galeri;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    use UploadsMedia;

    public function index()
    {
        return view('admin.galeri.index', ['items' => Galeri::with('author')->latest()->get()]);
    }

    public function create()
    {
        return view('admin.galeri.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        unset($data['image']);
        $data['image'] = $this->handleMedia($request, 'image', 'uploads/galeri', null);
        $data['user_id'] = auth()->id();
        $item = Galeri::create($data);
        ActivityLogger::log('create', 'galeri', 'Membuat foto galeri: '.($item->title ?? 'tanpa judul'));

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil dibuat.');
    }

    public function show(Galeri $galeri)
    {
        $this->authorize('view', $galeri);
        return view('admin.galeri.show', ['item' => $galeri]);
    }

    public function edit(Galeri $galeri)
    {
        $this->authorize('update', $galeri);
        return view('admin.galeri.form', ['item' => $galeri]);
    }

    public function update(Request $request, Galeri $galeri)
    {
        $this->authorize('update', $galeri);
        $data = $this->validated($request);
        unset($data['image']);
        $data['image'] = $this->handleMedia($request, 'image', 'uploads/galeri', $galeri->image);
        $galeri->update($data);
        ActivityLogger::log('update', 'galeri', 'Memperbarui foto galeri: '.($galeri->title ?? 'tanpa judul'));

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri)
    {
        $this->authorize('delete', $galeri);
        ActivityLogger::log('delete', 'galeri', 'Menghapus foto galeri: '.($galeri->title ?? 'tanpa judul'));
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:30720'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);
    }
}