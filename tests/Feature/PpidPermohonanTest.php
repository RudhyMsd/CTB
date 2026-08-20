<?php

namespace Tests\Feature;

use App\Models\PermohonanInfo;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;

class PpidPermohonanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([
            'site_name' => 'Kecamatan Tarakan Barat',
            'description' => 'Situs resmi Kecamatan Tarakan Barat.',
            'address' => 'Jl. Test 1',
            'phone' => '08123456789',
            'email' => 'admin@tarakanbarat.go.id',
            'logo' => '',
        ] as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }
    }

    public function test_public_pages_render(): void
    {
        $this->get(route('ppid.profil'))->assertOk();
        $this->get(route('ppid.permohonan'))->assertOk();
        $this->get(route('ppid.status'))->assertOk();
    }

    public function test_stores_permohonan_and_assigns_kode_tiket(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);

        $res = $this->post(route('ppid.permohonan.store'), [
            'nama' => 'Test User',
            'nik' => '3273010123456789',
            'telepon' => '08123456789',
            'email' => 't@e.com',
            'alamat' => 'Jl Test 1',
            'rincian' => 'Permohonan data anggaran 2026',
        ]);

        $res->assertRedirect();
        $m = PermohonanInfo::where('nama', 'Test User')->first();
        $this->assertNotNull($m);
        $this->assertStringStartsWith('PPID-', $m->kode_tiket);
        $this->assertSame('terkirim', $m->status);
        $this->assertSame($m->kode_tiket, $res->getSession()->get('success'));
    }

    public function test_finds_permohonan_by_kode_tiket(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
        PermohonanInfo::create([
            'nama' => 'Cek User',
            'nik' => '3273010123456789',
            'telepon' => '08123456789',
            'alamat' => 'Jl Test 2',
            'rincian' => 'Data',
            'kode_tiket' => 'PPID-TEST-ABC123',
            'status' => 'diproses',
        ]);

        $res = $this->post(route('ppid.status.check'), ['kode_tiket' => 'PPID-TEST-ABC123']);
        $res->assertOk();
        $res->assertSee('Cek User');
        $res->assertSee('Sedang Diproses');
    }

    public function test_shows_not_found_when_kode_tiket_invalid(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
        $res = $this->post(route('ppid.status.check'), ['kode_tiket' => 'PPID-NOTEXIST']);
        $res->assertOk();
        $res->assertSee('tidak ditemukan');
    }
}