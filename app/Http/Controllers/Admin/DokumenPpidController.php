<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\UploadsMedia;
use App\Models\DokumenPpid;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class DokumenPpidController extends Controller
{
    use UploadsMedia;

    public function index()
    {
        return view('admin.dokumen-ppid.index', ['items' => DokumenPpid::with('author')->latest()->get()]);
    }

    public function create()
    {
        return view('admin.dokumen-ppid.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        unset($data['file']);
        $data['file'] = $this->handleMedia($request, 'file', 'uploads/dokumen', null);
        $data['user_id'] = auth()->id();
        $item = DokumenPpid::create($data);
        ActivityLogger::log('create', 'dokumen_ppid', 'Membuat dokumen PPID: '.$item->title);

        return redirect()->route('admin.dokumen-ppid.index')->with('success', 'Dokumen PPID berhasil dibuat.');
    }

    public function show(DokumenPpid $dokumenPpid)
    {
        $this->authorize('view', $dokumenPpid);
        return view('admin.dokumen-ppid.show', ['item' => $dokumenPpid]);
    }

    public function edit(DokumenPpid $dokumenPpid)
    {
        $this->authorize('update', $dokumenPpid);
        return view('admin.dokumen-ppid.form', ['item' => $dokumenPpid]);
    }

    public function update(Request $request, DokumenPpid $dokumenPpid)
    {
        $this->authorize('update', $dokumenPpid);
        $data = $this->validated($request);
        unset($data['file']);
        $data['file'] = $this->handleMedia($request, 'file', 'uploads/dokumen', $dokumenPpid->file);
        $dokumenPpid->update($data);
        ActivityLogger::log('update', 'dokumen_ppid', 'Memperbarui dokumen PPID: '.$dokumenPpid->title);

        return redirect()->route('admin.dokumen-ppid.index')->with('success', 'Dokumen PPID berhasil diperbarui.');
    }

    public function destroy(DokumenPpid $dokumenPpid)
    {
        $this->authorize('delete', $dokumenPpid);
        ActivityLogger::log('delete', 'dokumen_ppid', 'Menghapus dokumen PPID: '.$dokumenPpid->title);
        $dokumenPpid->delete();

        return redirect()->route('admin.dokumen-ppid.index')->with('success', 'Dokumen PPID berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:berkala,serta-merta,setiap-saat'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:30720'],
            'year' => ['nullable', 'string', 'max:4'],
        ]);
    }
}