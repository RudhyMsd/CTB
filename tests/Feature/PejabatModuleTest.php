<?php

namespace Tests\Feature;

use App\Models\Pejabat;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PejabatModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([
            'site_name' => 'Kecamatan Tarakan Barat',
            'description' => 'Situs',
            'address' => 'Jl. Test',
            'phone' => '081',
            'email' => 'e@x.com',
            'logo' => '',
            'about_hero_image' => '',
            'struktur_organisasi_image' => '',
        ] as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }
    }

    private function admin(): User
    {
        return User::create([
            'name' => 'Super Admin',
            'email' => 'super@tarakanbarat.go.id',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
        ]);
    }

    public function test_public_page_lists_active_pejabat(): void
    {
        $p = Pejabat::create([
            'user_id' => $this->admin()->id,
            'nama' => 'Drs. Ahmad',
            'jabatan' => 'Camat',
            'pangkat_golongan' => 'Pembina, IV/a',
            'nip' => '123456',
            'sort_order' => 1,
            'status' => 'active',
        ]);

        $res = $this->get(route('struktur.organisasi'))->assertOk();
        $res->assertSee('Daftar Pejabat');
        $res->assertSee('Drs. Ahmad');
        $res->assertSee('Pembina, IV/a');
    }

    public function test_public_page_shows_fallback_when_no_pejabat(): void
    {
        $this->get(route('struktur.organisasi'))->assertOk()->assertSee('Belum ada data pejabat');
    }

    public function test_admin_crud_with_image_upload(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
        $this->actingAs($this->admin());

        $this->get(route('admin.pejabat.index'))->assertOk();
        $this->get(route('admin.pejabat.create'))->assertOk();

        $res = $this->post(route('admin.pejabat.store'), [
            'nama' => 'Drs. Budi',
            'jabatan' => 'Sekretaris Kecamatan',
            'nip' => '998877',
            'pangkat_golongan' => 'Penata, III/c',
            'sort_order' => 2,
            'status' => 'active',
            'image' => UploadedFile::fake()->image('foto.png', 400, 500),
        ])->assertRedirect();

        $p = Pejabat::where('nama', 'Drs. Budi')->first();
        $this->assertNotNull($p);
        $this->assertStringStartsWith('uploads/pejabat/', $p->image);

        $this->get(route('admin.pejabat.show', $p))->assertOk();
        $this->get(route('admin.pejabat.edit', $p))->assertOk();

        $this->put(route('admin.pejabat.update', $p), [
            'nama' => 'Drs. Budi', 'jabatan' => 'Sekretaris Kecamatan',
            'nip' => '998877', 'pangkat_golongan' => 'Penata, III/c',
            'sort_order' => 2, 'status' => 'inactive',
        ])->assertRedirect();
        $this->assertSame('inactive', $p->fresh()->status);

        $this->delete(route('admin.pejabat.destroy', $p))->assertRedirect();
        $this->assertNull($p->fresh());
    }
}