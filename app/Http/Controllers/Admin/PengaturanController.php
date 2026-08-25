<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\ActivityLogger;
use App\Support\Media;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    protected array $keys = [
        'site_name',
        'tagline',
        'description',
        'logo',
        'email',
        'phone',
        'address',
        'maps_url',
        'jumlah_penduduk',
        'jumlah_kk',
        'jumlah_kelurahan',
        'jumlah_rt',
        'camat_name',
        'camat_photo',
        'sambutan_quote',
        'sambutan_text',
        'profil_description',
        'visi',
        'misi',
        'stat_laporan_masuk',
        'stat_laporan_selesai',
        'stat_laporan_proses',
        'stat_tahun',
        'jam_operasional',
        'about_office_image',
        'ppid_struktur_image',
        'struktur_organisasi_image',
        'sp4n_hero_image',
        'sp4n_title',
        'sp4n_subtitle',
        'sp4n_description',
        'sp4n_intro_title',
        'sp4n_intro_text',
        'sp4n_lapor_url',
        'google_form_url',
    ];

    public function index()
    {
        $settings = Setting::allAsArray();

        return view('admin.pengaturan-website', ['settings' => $settings, 'keys' => $this->keys]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:30720'],
            'camat_photo' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:30720'],
            'about_office_image' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:30720'],
            'ppid_struktur_image' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:30720'],
            'struktur_organisasi_image' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:30720'],
            'sp4n_hero_image' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:30720'],
            'email' => ['nullable', 'email'],
            'phone' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
            'maps_url' => ['nullable', 'url', 'max:2048'],
            'jumlah_penduduk' => ['nullable', 'integer', 'min:0'],
            'jumlah_kk' => ['nullable', 'integer', 'min:0'],
            'jumlah_kelurahan' => ['nullable', 'integer', 'min:0'],
            'jumlah_rt' => ['nullable', 'integer', 'min:0'],
            'camat_name' => ['nullable', 'string', 'max:255'],
            'sambutan_quote' => ['nullable', 'string'],
            'sambutan_text' => ['nullable', 'string'],
            'profil_description' => ['nullable', 'string'],
            'visi' => ['nullable', 'string'],
            'misi' => ['nullable', 'string'],
            'stat_laporan_masuk' => ['nullable', 'integer', 'min:0'],
            'stat_laporan_selesai' => ['nullable', 'integer', 'min:0'],
            'stat_laporan_proses' => ['nullable', 'integer', 'min:0'],
            'stat_tahun' => ['nullable', 'string', 'max:4'],
            'jam_operasional' => ['nullable', 'string', 'max:255'],
            'sp4n_title' => ['nullable', 'string', 'max:255'],
            'sp4n_subtitle' => ['nullable', 'string', 'max:255'],
            'sp4n_description' => ['nullable', 'string'],
            'sp4n_intro_title' => ['nullable', 'string', 'max:255'],
            'sp4n_intro_text' => ['nullable', 'string'],
            'sp4n_lapor_url' => ['nullable', 'url', 'max:2048'],
            'google_form_url' => ['nullable', 'url', 'max:2048'],
        ]);

        $settings = Setting::allAsArray();

        // Handle uploaded images (logo & camat_photo) with remove option.
        foreach (['logo', 'camat_photo', 'about_office_image', 'ppid_struktur_image', 'struktur_organisasi_image', 'sp4n_hero_image'] as $mediaKey) {
            $current = $settings[$mediaKey] ?? null;

            if ($request->hasFile($mediaKey)) {
                $path = $request->file($mediaKey)->store('uploads/settings', 'public');

                if ($path !== false) {
                    Media::delete($current);
                    $current = $path;
                }
            } elseif ($request->boolean('remove_'.$mediaKey)) {
                Media::delete($current);
                $current = null;
            }

            unset($data[$mediaKey]);
            $data[$mediaKey] = $current;
        }

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        ActivityLogger::log('update', 'settings', 'Memperbarui pengaturan website');

        return redirect()->route('admin.settings')->with('success', 'Pengaturan berhasil disimpan.');
    }
}