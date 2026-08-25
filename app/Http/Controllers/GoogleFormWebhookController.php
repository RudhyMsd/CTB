<?php

namespace App\Http\Controllers;

use App\Models\PesanMasuk;
use App\Support\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GoogleFormWebhookController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $expected = (string) config('services.google_form.webhook_token');

        if ($expected === '' || ! hash_equals($expected, (string) $request->header('X-Webhook-Token'))) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'photo' => ['nullable', 'url', 'max:2048'],
        ]);

        $pesan = PesanMasuk::create([
            ...$data,
            'email' => filled($data['email'] ?? null) ? $data['email'] : null,
            'photo' => filled($data['photo'] ?? null) ? $data['photo'] : null,
            'category' => in_array($data['category'] ?? null, ['Administrasi', 'Infrastruktur', 'Kebersihan', 'Keamanan'])
                ? $data['category']
                : 'Administrasi',
            'kode_tiket' => PesanMasuk::generateKodeTiket(),
            'status' => 'terkirim',
            'source' => 'google_form',
        ]);

        ActivityLogger::log('create', 'pesan_masuk', 'Pengaduan via Google Form: '.$data['subject'].' dari '.$data['name'].' — kode '.$pesan->kode_tiket);

        return response()->json([
            'message' => 'Pengaduan diterima.',
            'kode_tiket' => $pesan->kode_tiket,
        ], 201);
    }
}
