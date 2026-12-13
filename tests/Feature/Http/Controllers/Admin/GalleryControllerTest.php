<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\Gallery;
use App\Models\Perabot;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class GalleryControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_gallery_update_saves_selected_furniture_for_room(): void
    {
        $gallery = Gallery::create([
            'judul' => 'Inspirasi Ruang Keluarga',
            'gambar' => 'ruang-keluarga.jpg',
            'keterangan' => 'Ruang yang nyaman untuk berkumpul.',
        ]);
        $oldPerabot = Perabot::create([
            'nama_perabot' => 'Sofa Lama',
            'bahan' => 'Kayu',
            'ukuran' => '180 x 80 x 80 cm',
            'harga' => 6500000,
            'gambar' => 'sofa-lama.jpg',
        ]);
        $selectedPerabot = Perabot::create([
            'nama_perabot' => 'Sofa Baru',
            'bahan' => 'Kayu dan kain',
            'ukuran' => '200 x 85 x 80 cm',
            'harga' => 7800000,
            'gambar' => 'sofa-baru.jpg',
        ]);
        $gallery->perabot()->attach($oldPerabot);

        $response = $this->withSession(['admin_id' => 1])
            ->put(route('galeri.update', $gallery), [
                'judul' => 'Inspirasi Ruang Keluarga',
                'keterangan' => 'Ruang yang nyaman untuk berkumpul.',
                'perabot' => [$selectedPerabot->id],
            ]);

        $response->assertRedirect(route('galeri.index'));
        $this->assertSame([$selectedPerabot->id], $gallery->fresh()->perabot->modelKeys());
    }
}
