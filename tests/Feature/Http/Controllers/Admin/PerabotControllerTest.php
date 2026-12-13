<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\Perabot;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PerabotControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_product_search_matches_perabot_data(): void
    {
        Perabot::create([
            'nama_perabot' => 'Kitchen Set Kabinet',
            'bahan' => 'Multipleks dan HPL',
            'ukuran' => '120 x 60 x 85 cm',
            'harga' => 3500000,
            'gambar' => 'kitchen.jpg',
        ]);
        Perabot::create([
            'nama_perabot' => 'Meja Ruang Makan',
            'bahan' => 'Kayu Jati',
            'ukuran' => '120 x 75 x 75 cm',
            'harga' => 4250000,
            'gambar' => 'meja.jpg',
        ]);

        $response = $this->withSession(['admin_id' => 1])
            ->get('/admin/perabot?search=Jati');

        $response->assertOk()
            ->assertSee('Meja Ruang Makan')
            ->assertDontSee('Kitchen Set Kabinet');
    }

    public function test_report_pdf_is_rendered_inline_for_browser_preview(): void
    {
        Perabot::create([
            'nama_perabot' => 'Meja Ruang Tamu',
            'bahan' => 'Kayu Jati',
            'ukuran' => '120 x 60 x 45 cm',
            'harga' => 2500000,
            'gambar' => 'meja-ruang-tamu.jpg',
        ]);

        $response = $this->withSession(['admin_id' => 1])
            ->get(route('admin.perabot.report'));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeaderContains('Content-Disposition', 'inline');
    }

    public function test_admin_can_create_product_with_optional_description(): void
    {
        Storage::fake('public');

        $response = $this->withSession(['admin_id' => 1])
            ->post(route('perabot.store'), [
                'nama_perabot' => 'Meja Jati Minimalis',
                'bahan' => 'Kayu Solid',
                'ukuran' => '100 x 50 x 45 cm',
                'harga' => 1500000,
                'keterangan' => 'Cocok untuk ruang makan kecil.',
                'gambar' => UploadedFile::fake()->image('meja.jpg'),
            ]);

        $response->assertRedirect(route('perabot.index'));

        $this->assertDatabaseHas('perabots', [
            'nama_perabot' => 'Meja Jati Minimalis',
            'keterangan' => 'Cocok untuk ruang makan kecil.',
        ]);
    }
}
