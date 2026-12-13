<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perabot;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PerabotController extends Controller
{
    public function index(Request $request): View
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

        return view('admin.perabot.index', [
            'perabot' => $query->paginate(8)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('admin.perabot.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_perabot' => ['required', 'string', 'max:255'],
            'bahan' => ['required', 'string', 'max:255'],
            'ukuran' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:3000'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $data['gambar'] = $request->file('gambar')->store('perabot', 'public');
        Perabot::create($data);

        return redirect()->route('perabot.index')->with('success', 'Data perabot berhasil ditambahkan.');
    }

    public function edit(Perabot $perabot)
    {
        return view('admin.perabot.edit', compact('perabot'));
    }

    public function update(Request $request, Perabot $perabot)
    {
        $data = $request->validate([
            'nama_perabot' => ['required', 'string', 'max:255'],
            'bahan' => ['required', 'string', 'max:255'],
            'ukuran' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:3000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($perabot->gambar);
            $data['gambar'] = $request->file('gambar')->store('perabot', 'public');
        }
        $perabot->update($data);

        return redirect()->route('perabot.index')->with('success', 'Data perabot berhasil diubah.');
    }

    public function destroy(Perabot $perabot)
    {
        Storage::disk('public')->delete($perabot->gambar);
        $perabot->delete();

        return redirect()->route('perabot.index')->with('success', 'Data perabot berhasil dihapus.');
    }

    public function reportPdf()
    {
        $perabot = Perabot::latest()->get();
        $pdf = Pdf::loadView('admin.perabot.report', compact('perabot'))->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-data-perabot.pdf');
    }
}
