<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Perabot;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class PublicControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_product_search_matches_names_and_materials_and_excludes_other_products(): void
    {
        Perabot::create([
            'nama_perabot' => 'Meja Jati Minimalis',
            'bahan' => 'Kayu Solid',
            'ukuran' => '100 x 50 x 45 cm',
            'harga' => 1500000,
            'gambar' => 'meja.jpg',
        ]);
        Perabot::create([
            'nama_perabot' => 'Kursi Ruang Makan',
            'bahan' => 'Kayu Jati',
            'ukuran' => '45 x 45 x 90 cm',
            'harga' => 950000,
            'gambar' => 'kursi.jpg',
        ]);
        Perabot::create([
            'nama_perabot' => 'Kabinet Dapur',
            'bahan' => 'Multipleks',
            'ukuran' => '120 x 60 x 85 cm',
            'harga' => 3200000,
            'gambar' => 'kabinet.jpg',
        ]);

        $response = $this->get('/perabot?search=Jati');

        $response->assertOk()
            ->assertSee('Meja Jati Minimalis')
            ->assertSee('Kursi Ruang Makan')
            ->assertDontSee('Kabinet Dapur');
    }

    public function test_homepage_shows_company_profile_and_profile_navigation_link(): void
    {
        CompanyProfile::create([
            'nama_perusahaan' => 'Sarris Perabot',
            'deskripsi' => 'Perabot rumah untuk ruang yang nyaman.',
            'alamat' => 'Jl. Contoh No. 10',
            'telepon' => '+62 812 3456 7890',
            'email' => 'info@sarris.example',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('home').'#profil-perusahaan', false)
            ->assertSee('id="profil-perusahaan"', false)
            ->assertSee('Sarris Perabot')
            ->assertSee('Perabot rumah untuk ruang yang nyaman.')
            ->assertSee('Jl. Contoh No. 10')
            ->assertSee('tel:+6281234567890', false)
            ->assertSee('mailto:info@sarris.example', false)
            ->assertSee('https://wa.me/6281234567890', false)
            ->assertSee('Hubungi Kami via WhatsApp')
            ->assertSee('company-profile-contact-icon', false);
    }

    public function test_article_search_shows_only_active_matching_articles(): void
    {
        Article::create([
            'judul' => 'Kitchen Set untuk Dapur Kecil',
            'slug' => 'kitchen-set-untuk-dapur-kecil',
            'ringkasan' => 'Inspirasi penataan dapur.',
            'isi' => 'Gunakan kitchen set yang sesuai ukuran.',
            'aktif' => true,
        ]);
        Article::create([
            'judul' => 'Kitchen Set Draft',
            'slug' => 'kitchen-set-draft',
            'ringkasan' => 'Artikel belum dipublikasikan.',
            'isi' => 'Kitchen Set',
            'aktif' => false,
        ]);
        Article::create([
            'judul' => 'Merawat Sofa',
            'slug' => 'merawat-sofa',
            'ringkasan' => 'Perawatan ruang keluarga.',
            'isi' => 'Bersihkan sofa secara rutin.',
            'aktif' => true,
        ]);

        $response = $this->get('/artikel?search=Kitchen');

        $response->assertOk()
            ->assertSee('Kitchen Set untuk Dapur Kecil')
            ->assertDontSee('Kitchen Set Draft')
            ->assertDontSee('Merawat Sofa');
    }

    public function test_article_cards_link_to_active_article_detail_pages(): void
    {
        $article = Article::create([
            'judul' => 'Tips Merawat Sofa',
            'slug' => 'tips-merawat-sofa',
            'ringkasan' => 'Cara menjaga sofa tetap bersih dan nyaman.',
            'isi' => 'Bersihkan debu secara rutin dan hindari sinar matahari langsung.',
            'aktif' => true,
        ]);

        $detailUrl = route('public.artikel.show', ['article' => $article->slug]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($detailUrl, false)
            ->assertSee('Baca artikel');

        $this->get(route('public.artikel'))
            ->assertOk()
            ->assertSee($detailUrl, false)
            ->assertSee('Baca artikel');
    }

    public function test_active_article_detail_displays_summary_and_content(): void
    {
        $article = Article::create([
            'judul' => 'Tips Merawat Sofa',
            'slug' => 'tips-merawat-sofa',
            'ringkasan' => 'Cara menjaga sofa tetap bersih dan nyaman.',
            'isi' => 'Bersihkan debu secara rutin.'."\n\n".'Hindari sinar matahari langsung.',
            'aktif' => true,
        ]);

        $this->get(route('public.artikel.show', ['article' => $article->slug]))
            ->assertOk()
            ->assertSee('Tips Merawat Sofa')
            ->assertSee('Cara menjaga sofa tetap bersih dan nyaman.')
            ->assertSee('Bersihkan debu secara rutin.')
            ->assertSee('Hindari sinar matahari langsung.')
            ->assertSee('Kembali ke daftar artikel');
    }

    public function test_draft_article_detail_returns_not_found(): void
    {
        $article = Article::create([
            'judul' => 'Artikel Belum Aktif',
            'slug' => 'artikel-belum-aktif',
            'ringkasan' => 'Artikel ini masih disimpan sebagai draf.',
            'isi' => 'Konten draft tidak boleh tampil.',
            'aktif' => false,
        ]);

        $this->get(route('public.artikel.show', ['article' => $article->slug]))
            ->assertNotFound();
    }

    public function test_unknown_article_detail_returns_not_found(): void
    {
        $this->get('/artikel/artikel-yang-tidak-ditemukan')
            ->assertNotFound();
    }

    public function test_product_search_pagination_limits_results_and_preserves_search(): void
    {
        foreach (range(1, 9) as $number) {
            Perabot::create([
                'nama_perabot' => "Kitchen Set Item {$number}",
                'bahan' => 'Multipleks',
                'ukuran' => '100 x 60 x 80 cm',
                'harga' => 1000000,
                'gambar' => 'kitchen.jpg',
            ]);
        }

        $response = $this->get('/perabot?search=Kitchen&page=2');

        $response->assertOk()
            ->assertViewHas('perabot', function (LengthAwarePaginator $perabot): bool {
                return $perabot->perPage() === 8
                    && $perabot->currentPage() === 2
                    && $perabot->total() === 9;
            })
            ->assertSee('search=Kitchen');
    }

    public function test_product_cards_link_to_detail_from_home_and_catalog(): void
    {
        $perabot = Perabot::create([
            'nama_perabot' => 'Meja Jati Minimalis',
            'bahan' => 'Kayu Solid',
            'ukuran' => '100 x 50 x 45 cm',
            'harga' => 1500000,
            'gambar' => 'meja.jpg',
        ]);

        $detailUrl = route('public.perabot.show', $perabot);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($detailUrl, false)
            ->assertSee('Lihat detail');

        $this->get(route('public.perabot'))
            ->assertOk()
            ->assertSee($detailUrl, false)
            ->assertSee('Lihat detail');
    }

    public function test_product_detail_displays_product_information_and_optional_description(): void
    {
        $perabot = Perabot::create([
            'nama_perabot' => 'Meja Jati Minimalis',
            'bahan' => 'Kayu Solid',
            'ukuran' => '100 x 50 x 45 cm',
            'harga' => 1500000,
            'gambar' => 'meja.jpg',
            'keterangan' => 'Cocok untuk ruang makan kecil.',
        ]);

        $this->get(route('public.perabot.show', $perabot))
            ->assertOk()
            ->assertSee('Meja Jati Minimalis')
            ->assertSee('Kayu Solid')
            ->assertSee('100 x 50 x 45 cm')
            ->assertSee('Rp 1.500.000')
            ->assertSee('Cocok untuk ruang makan kecil.')
            ->assertSee('Kembali ke katalog perabot');
    }

    public function test_product_detail_returns_not_found_for_unknown_product(): void
    {
        $this->get(route('public.perabot.show', 999))
            ->assertNotFound();
    }

    public function test_product_detail_explains_when_optional_description_is_missing(): void
    {
        $perabot = Perabot::create([
            'nama_perabot' => 'Meja Jati Minimalis',
            'bahan' => 'Kayu Solid',
            'ukuran' => '100 x 50 x 45 cm',
            'harga' => 1500000,
            'gambar' => 'meja.jpg',
        ]);

        $this->get(route('public.perabot.show', $perabot))
            ->assertOk()
            ->assertSee('Belum ada keterangan tambahan untuk produk ini.');
    }

    public function test_gallery_cards_link_to_room_detail_pages(): void
    {
        $gallery = Gallery::create([
            'judul' => 'Inspirasi Ruang Keluarga',
            'gambar' => 'images/ruang tamu.jpeg',
            'keterangan' => 'Ruang keluarga yang hangat dan nyaman.',
        ]);

        $response = $this->get(route('public.galeri'));

        $response->assertOk()
            ->assertSee(route('public.galeri.show', $gallery), false)
            ->assertSee('Inspirasi Ruang Keluarga')
            ->assertSee(asset('images/ruang tamu.jpeg'), false);
    }

    public function test_room_detail_displays_only_associated_furniture(): void
    {
        $gallery = Gallery::create([
            'judul' => 'Inspirasi Ruang Keluarga',
            'gambar' => 'images/ruang tamu.jpeg',
            'keterangan' => 'Ruang keluarga yang hangat dan nyaman.',
        ]);
        $sofa = Perabot::create([
            'nama_perabot' => 'Sofa Keluarga',
            'bahan' => 'Kayu solid dan kain',
            'ukuran' => '200 x 85 x 80 cm',
            'harga' => 7800000,
            'gambar' => 'images/Sofa Ruang Tamu 3 Dudukan.jpeg',
        ]);
        Perabot::create([
            'nama_perabot' => 'Lemari Pakaian',
            'bahan' => 'Kayu olahan',
            'ukuran' => '120 x 55 x 200 cm',
            'harga' => 4500000,
            'gambar' => 'images/Tempat Tidur Minimalis Queen.jpeg',
        ]);
        $gallery->perabot()->attach($sofa);

        $response = $this->get(route('public.galeri.show', $gallery));

        $response->assertOk()
            ->assertSee('Inspirasi Ruang Keluarga')
            ->assertSee('Sofa Keluarga')
            ->assertSee(asset('images/Sofa Ruang Tamu 3 Dudukan.jpeg'), false)
            ->assertDontSee('Lemari Pakaian');
    }
}
