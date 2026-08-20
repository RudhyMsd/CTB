<?php

namespace Tests\Feature;

use App\Models\PermohonanInfo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;

class AdminPermohonanInfoTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Super Admin',
            'email' => 'super@tarakanbarat.go.id',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
        ]);
    }

    public function test_admin_crud_flow(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
        $this->actingAs($this->admin());

        $m = PermohonanInfo::create([
            'nama' => 'Admin User',
            'nik' => '3273010123456789',
            'telepon' => '08123456789',
            'alamat' => 'Jl Test 3',
            'rincian' => 'Data anggaran',
            'kode_tiket' => 'PPID-ADMIN-1',
            'status' => 'terkirim',
        ]);

        $this->get(route('admin.permohonan-info.index'))->assertOk()->assertSee('PPID-ADMIN-1');
        $this->get(route('admin.permohonan-info.show', $m))->assertOk()->assertSee('Admin User');

        $this->post(route('admin.permohonan-info.status', $m), ['status' => 'selesai']);
        $this->assertSame('selesai', $m->fresh()->status);

        $this->delete(route('admin.permohonan-info.destroy', $m))->assertRedirect();
        $this->assertNull($m->fresh());
    }
}