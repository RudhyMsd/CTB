<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class StrukturOrganisasiImageTest extends TestCase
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
        ] as $k => $v) {
            Setting::create(['key' => $k, 'value' => $v]);
        }
    }

    public function test_public_page_shows_image_when_set(): void
    {
        Setting::updateOrCreate(['key' => 'struktur_organisasi_image'], ['value' => 'uploads/settings/struktur.png']);
        $this->get(route('struktur.organisasi'))->assertOk()->assertSee('uploads/settings/struktur.png');
    }

    public function test_public_page_shows_placeholder_when_unset(): void
    {
        $this->get(route('struktur.organisasi'))->assertOk()->assertSee('belum diunggah');
    }

    public function test_settings_accepts_struktur_image_upload(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
        $this->actingAs(User::create([
            'name' => 'Super', 'email' => 'super@tarakanbarat.go.id',
            'password' => bcrypt('password'), 'role' => 'super_admin',
        ]));

        $this->put(route('admin.settings.update'), [
            'site_name' => 'Kecamatan Tarakan Barat',
            'struktur_organisasi_image' => UploadedFile::fake()->image('struktur.png', 800, 600),
        ])->assertRedirect();

        $saved = Setting::where('key', 'struktur_organisasi_image')->first();
        $this->assertNotNull($saved);
        $this->assertStringStartsWith('uploads/settings/', $saved->value);
        $this->assertFileExists(storage_path('app/public/' . $saved->value));
    }
}