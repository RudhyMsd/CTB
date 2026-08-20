<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PesanMasuk;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class PesanMasukController extends Controller
{
    public function index()
    {
        return view('admin.pesan-masuk.index', ['items' => PesanMasuk::latest()->get()]);
    }

    public function show(PesanMasuk $pesanMasuk)
    {
        if (! $pesanMasuk->is_read) {
            $pesanMasuk->update(['is_read' => true]);
            ActivityLogger::log('read', 'pesan_masuk', 'Membaca pesan masuk');
        }

        return view('admin.pesan-masuk.show', ['item' => $pesanMasuk]);
    }

    public function updateStatus(Request $request, PesanMasuk $pesanMasuk)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', PesanMasuk::STATUS)],
        ]);

        $pesanMasuk->update(['status' => $data['status']]);
        ActivityLogger::log('update', 'pesan_masuk', "Mengubah status pengaduan {$pesanMasuk->kode_tiket} menjadi {$data['status']}");

        return back()->with('success', 'Status pengaduan berhasil diperbarui.');
    }

    public function reply(Request $request, PesanMasuk $pesanMasuk)
    {
        $data = $request->validate([
            'balasan' => ['nullable', 'string'],
            'balasan_foto' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:30720'],
        ]);

        if (! filled($data['balasan'] ?? null) && ! $request->hasFile('balasan_foto')) {
            return back()->withErrors(['balasan' => 'Isi pesan balasan atau lampirkan foto balasan.'])->withInput();
        }

        $update = ['balasan' => $data['balasan'] ?? null];

        if ($request->hasFile('balasan_foto')) {
            $update['balasan_foto'] = $request->file('balasan_foto')->store('uploads/pesan-masuk', 'public');
        }

        $pesanMasuk->update($update);
        ActivityLogger::log('update', 'pesan_masuk', "Membalas pengaduan {$pesanMasuk->kode_tiket}");

        return back()->with('success', 'Balasan pengaduan berhasil disimpan.');
    }

    public function destroy(PesanMasuk $pesanMasuk)
    {
        ActivityLogger::log('delete', 'pesan_masuk', 'Menghapus pesan masuk');
        $pesanMasuk->delete();

        return redirect()->route('admin.pesan-masuk.index')->with('success', 'Pesan berhasil dihapus.');
    }
}