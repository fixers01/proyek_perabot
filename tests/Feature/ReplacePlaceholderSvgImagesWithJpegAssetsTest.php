<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\Perabot;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ReplacePlaceholderSvgImagesWithJpegAssetsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_migration_replaces_legacy_images_and_restores_them_on_rollback(): void
    {
        $perabot = Perabot::create([
            'nama_perabot' => 'Kursi Kayu Jati',
            'bahan' => 'Kayu Jati',
            'ukuran' => '45 x 45 x 90 cm',
            'harga' => 1250000,
            'gambar' => 'perabot-placeholder.svg',
        ]);
        $customPerabot = Perabot::create([
            'nama_perabot' => 'Produk Lama',
            'bahan' => 'Kayu',
            'ukuran' => '100 x 50 x 40 cm',
            'harga' => 500000,
            'gambar' => 'perabot-placeholder-living.svg',
        ]);
        $gallery = Gallery::create([
            'judul' => 'Inspirasi Dapur',
            'gambar' => 'inspirasi-dapur.svg',
            'keterangan' => 'Inspirasi ruang yang tertata.',
        ]);

        $migration = require database_path('migrations/2026_12_13_212617_replace_placeholder_svg_images_with_jpeg_assets.php');
        $migration->up();

        $this->assertDatabaseHas('perabots', [
            'id' => $perabot->id,
            'gambar' => 'images/Kayu Jati 45 x 45 x 90 cm.jpeg',
        ]);
        $this->assertDatabaseHas('perabots', [
            'id' => $customPerabot->id,
            'gambar' => 'images/Sofa Ruang Tamu 3 Dudukan.jpeg',
        ]);
        $this->assertDatabaseHas('galleries', [
            'id' => $gallery->id,
            'gambar' => 'images/dapur.jpeg',
        ]);

        $migration->down();

        $this->assertDatabaseHas('perabots', [
            'id' => $perabot->id,
            'gambar' => 'perabot-placeholder.svg',
        ]);
        $this->assertDatabaseHas('perabots', [
            'id' => $customPerabot->id,
            'gambar' => 'perabot-placeholder-living.svg',
        ]);
        $this->assertDatabaseHas('galleries', [
            'id' => $gallery->id,
            'gambar' => 'inspirasi-dapur.svg',
        ]);
    }
}
