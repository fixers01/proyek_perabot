<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Perabot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        return view('admin.galeri.index', [
            'galeri' => Gallery::withCount('perabot')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.galeri.create', [
            'perabots' => Perabot::query()->orderBy('nama_perabot')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'perabot' => ['required', 'array', 'min:1'],
            'perabot.*' => ['integer', 'distinct', 'exists:perabots,id'],
        ]);
        $perabotIds = $data['perabot'];
        unset($data['perabot']);
        $data['gambar'] = $request->file('gambar')->store('galeri', 'public');
        $gallery = Gallery::create($data);
        $gallery->perabot()->sync($perabotIds);

        return redirect()->route('galeri.index')->with('success', 'Galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery): View
    {
        $gallery->load('perabot');

        return view('admin.galeri.edit', [
            'gallery' => $gallery,
            'perabots' => Perabot::query()->orderBy('nama_perabot')->get(),
        ]);
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'perabot' => ['required', 'array', 'min:1'],
            'perabot.*' => ['integer', 'distinct', 'exists:perabots,id'],
        ]);
        $perabotIds = $data['perabot'];
        unset($data['perabot']);
        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($gallery->gambar);
            $data['gambar'] = $request->file('gambar')->store('galeri', 'public');
        }
        $gallery->update($data);
        $gallery->perabot()->sync($perabotIds);

        return redirect()->route('galeri.index')->with('success', 'Galeri berhasil diubah.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        Storage::disk('public')->delete($gallery->gambar);
        $gallery->delete();

        return redirect()->route('galeri.index')->with('success', 'Galeri berhasil dihapus.');
    }
}
