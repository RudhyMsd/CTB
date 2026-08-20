<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PpidProfilStrukturImageTest extends TestCase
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

    public function test_image_shows_above_description_when_set(): void
    {
        Setting::updateOrCreate(['key' => 'ppid_struktur_image'], ['value' => 'uploads/settings/struktur.png']);

        $res = $this->get(route('ppid.profil'))->assertOk();
        $res->assertSee('uploads/settings/struktur.png');
        $res->assertSee('Profil PPID');
    }

    public function test_page_renders_without_image_when_unset(): void
    {
        $this->get(route('ppid.profil'))->assertOk()->assertSee('Profil PPID');
    }

    public function test_settings_accepts_struktur_image_upload(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
        $admin = User::create([
            'name' => 'Super', 'email' => 'super@tarakanbarat.go.id',
            'password' => bcrypt('password'), 'role' => 'super_admin',
        ]);
        $this->actingAs($admin);

        $file = UploadedFile::fake()->image('struktur.png', 400, 600);

        $this->put(route('admin.settings.update'), [
            'site_name' => 'Kecamatan Tarakan Barat',
            'ppid_struktur_image' => $file,
        ])->assertRedirect();

        $saved = Setting::where('key', 'ppid_struktur_image')->first();
        $this->assertNotNull($saved);
        $this->assertStringStartsWith('uploads/settings/', $saved->value);
        $this->assertFileExists(storage_path('app/public/' . $saved->value));
    }
}