<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\UploadsMedia;
use App\Models\Berita;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    use UploadsMedia;

    public function index()
    {
        $query = Berita::with('author')->latest();

        return view('admin.berita.index', ['items' => $query->get()]);
    }

    public function create()
    {
        return view('admin.berita.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        unset($data['thumbnail']);
        $data['thumbnail'] = $this->handleMedia($request, 'thumbnail', 'uploads/berita', null);
        $data['user_id'] = auth()->id();

        $berita = Berita::create($data);
        ActivityLogger::log('create', 'berita', 'Membuat berita: '.$berita->title);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dibuat.');
    }

    public function show(Berita $berita)
    {
        $this->authorize('view', $berita);
        return view('admin.berita.show', ['item' => $berita]);
    }

    public function edit(Berita $berita)
    {
        $this->authorize('update', $berita);
        return view('admin.berita.form', ['item' => $berita]);
    }

    public function update(Request $request, Berita $berita)
    {
        $this->authorize('update', $berita);
        $data = $this->validated($request);
        unset($data['thumbnail']);
        $data['thumbnail'] = $this->handleMedia($request, 'thumbnail', 'uploads/berita', $berita->thumbnail);
        $berita->update($data);
        ActivityLogger::log('update', 'berita', 'Memperbarui berita: '.$berita->title);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        $this->authorize('delete', $berita);
        ActivityLogger::log('delete', 'berita', 'Menghapus berita: '.$berita->title);
        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:30720'],
            'status' => ['required', 'in:draft,published'],
        ]);
    }
}