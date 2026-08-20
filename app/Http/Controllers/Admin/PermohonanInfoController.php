<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PermohonanInfo;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class PermohonanInfoController extends Controller
{
    public function index()
    {
        return view('admin.permohonan-info.index', ['items' => PermohonanInfo::latest()->get()]);
    }

    public function show(PermohonanInfo $permohonanInfo)
    {
        return view('admin.permohonan-info.show', ['item' => $permohonanInfo]);
    }

    public function updateStatus(Request $request, PermohonanInfo $permohonanInfo)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', PermohonanInfo::STATUS)],
        ]);

        $permohonanInfo->update(['status' => $data['status']]);
        ActivityLogger::log('update', 'permohonan_info', "Mengubah status permohonan {$permohonanInfo->kode_tiket} menjadi {$data['status']}");

        return back()->with('success', 'Status permohonan berhasil diperbarui.');
    }

    public function destroy(PermohonanInfo $permohonanInfo)
    {
        ActivityLogger::log('delete', 'permohonan_info', "Menghapus permohonan {$permohonanInfo->kode_tiket}");
        $permohonanInfo->delete();

        return redirect()->route('admin.permohonan-info.index')->with('success', 'Permohonan berhasil dihapus.');
    }
}