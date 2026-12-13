<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\CompanyProfile;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompanyProfileControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_upload_logo_when_profile_has_no_existing_logo(): void
    {
        Storage::fake('public');

        $response = $this->withSession(['admin_id' => 1])
            ->put(route('profil.update'), [
                'nama_perusahaan' => 'Sarris Perabot',
                'deskripsi' => 'Perabot rumah untuk ruang yang nyaman.',
                'logo' => UploadedFile::fake()->image('logo.png'),
            ]);

        $response->assertRedirect(route('profil.index'));

        $profil = CompanyProfile::firstOrFail();
        $this->assertNotNull($profil->logo);
        Storage::disk('public')->assertExists($profil->logo);
    }
}
