<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Perabot;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(): View
    {
        return view('public.home', [
            'profil' => CompanyProfile::first(),
            'perabot' => Perabot::latest()->take(6)->get(),
            'artikel' => Article::where('aktif', true)->latest()->take(3)->get(),
        ]);
    }

    public function perabot(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['search'] ?? '');
        $query = Perabot::query()->latest();

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('nama_perabot', 'like', "%{$search}%")
                    ->orWhere('bahan', 'like', "%{$search}%")
                    ->orWhere('ukuran', 'like', "%{$search}%");
            });
        }

        return view('public.perabot', [
            'profil' => CompanyProfile::first(),
            'perabot' => $query->paginate(8)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function perabotDetail(Perabot $perabot): View
    {
        return view('public.perabot-detail', [
            'profil' => CompanyProfile::first(),
            'perabot' => $perabot,
        ]);
    }

    public function artikel(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['search'] ?? '');
        $query = Article::query()->where('aktif', true)->latest();

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('judul', 'like', "%{$search}%")
                    ->orWhere('ringkasan', 'like', "%{$search}%")
                    ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        return view('public.artikel', [
            'profil' => CompanyProfile::first(),
            'artikel' => $query->paginate(6)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function artikelDetail(Article $article): View
    {
        abort_unless($article->aktif, 404);

        return view('public.artikel-detail', [
            'profil' => CompanyProfile::first(),
            'artikel' => $article,
        ]);
    }

    public function galeri(): View
    {
        return view('public.galeri', [
            'profil' => CompanyProfile::first(),
            'galeri' => Gallery::latest()->paginate(9),
        ]);
    }

    public function galeriDetail(Gallery $gallery): View
    {
        return view('public.galeri-detail', [
            'profil' => CompanyProfile::first(),
            'gallery' => $gallery->load('perabot'),
        ]);
    }
}
