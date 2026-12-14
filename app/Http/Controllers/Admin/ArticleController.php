<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['search'] ?? '');
        $query = Article::query()->latest();

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('judul', 'like', "%{$search}%")
                    ->orWhere('ringkasan', 'like', "%{$search}%")
                    ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        return view('admin.artikel.index', [
            'artikel' => $query->paginate(8)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'ringkasan' => ['required', 'string', 'max:1000'],
            'isi' => ['required', 'string'],
            'aktif' => ['nullable', 'boolean'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $data['slug'] = Str::slug($data['judul']);
        $data['aktif'] = $request->boolean('aktif');
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->dd([
    'uploaded' => $request->hasFile('gambar'),
    'valid' => $request->file('gambar')?->isValid(),
    'root' => config('filesystems.disks.public.root'),
    'writable' => is_writable('/data'),
]); store('artikel', 'public');
        }
        Article::create($data);

        return redirect()->route('artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article)
    {
        return view('admin.artikel.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'ringkasan' => ['required', 'string', 'max:1000'],
            'isi' => ['required', 'string'],
            'aktif' => ['nullable', 'boolean'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $data['slug'] = Str::slug($data['judul']).'-'.$article->id;
        $data['aktif'] = $request->boolean('aktif');
        if ($request->hasFile('gambar')) {
            if (filled($article->gambar)) {
                Storage::disk('public')->delete($article->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('artikel', 'public');
        }
        $article->update($data);

        return redirect()->route('artikel.index')->with('success', 'Artikel berhasil diubah.');
    }

    public function destroy(Article $article)
    {
        if (filled($article->gambar)) {
            Storage::disk('public')->delete($article->gambar);
        }
        $article->delete();

        return redirect()->route('artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
