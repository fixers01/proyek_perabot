<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\Article;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArticleControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_article_search_matches_article_content(): void
    {
        Article::create([
            'judul' => 'Inspirasi Ruang Keluarga',
            'slug' => 'inspirasi-ruang-keluarga',
            'ringkasan' => 'Pilihan produk untuk ruang utama.',
            'isi' => 'Gunakan sofa yang nyaman untuk ruang tamu.',
            'aktif' => true,
        ]);
        Article::create([
            'judul' => 'Perawatan Kitchen Set',
            'slug' => 'perawatan-kitchen-set',
            'ringkasan' => 'Tips menjaga area dapur.',
            'isi' => 'Bersihkan kabinet secara berkala.',
            'aktif' => true,
        ]);

        $response = $this->withSession(['admin_id' => 1])
            ->get('/admin/artikel?search=sofa');

        $response->assertOk()
            ->assertSee('Inspirasi Ruang Keluarga')
            ->assertDontSee('Perawatan Kitchen Set');
    }

    public function test_admin_can_add_an_image_when_existing_article_has_no_image(): void
    {
        Storage::fake('public');
        $article = Article::create([
            'judul' => 'Tips Merawat Sofa',
            'slug' => 'tips-merawat-sofa',
            'ringkasan' => 'Cara menjaga sofa tetap nyaman.',
            'isi' => 'Bersihkan sofa secara berkala.',
            'aktif' => true,
        ]);

        $response = $this->withSession(['admin_id' => 1])
            ->put(route('artikel.update', $article), [
                'judul' => 'Tips Merawat Sofa',
                'ringkasan' => 'Cara menjaga sofa tetap nyaman.',
                'isi' => 'Bersihkan sofa secara berkala.',
                'aktif' => '1',
                'gambar' => UploadedFile::fake()->image('sofa.jpg'),
            ]);

        $response->assertRedirect(route('artikel.index'));
        $updatedArticle = $article->fresh();
        $this->assertNotNull($updatedArticle->gambar);
        Storage::disk('public')->assertExists($updatedArticle->gambar);
    }

    public function test_admin_can_delete_article_that_has_no_image(): void
    {
        $article = Article::create([
            'judul' => 'Tips Merawat Sofa',
            'slug' => 'tips-merawat-sofa',
            'ringkasan' => 'Cara menjaga sofa tetap nyaman.',
            'isi' => 'Bersihkan sofa secara berkala.',
            'aktif' => true,
        ]);

        $response = $this->withSession(['admin_id' => 1])
            ->delete(route('artikel.destroy', $article));

        $response->assertRedirect(route('artikel.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }
}
