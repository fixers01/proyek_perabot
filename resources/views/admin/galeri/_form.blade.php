@php($item=$gallery ?? null)
<div class="mb-3"><label for="judul_galeri" class="form-label">Judul</label><input id="judul_galeri" name="judul" value="{{ old('judul',$item->judul ?? '') }}" class="form-control @error('judul') is-invalid @enderror" required>@error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label for="keterangan" class="form-label">Keterangan</label><textarea id="keterangan" name="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan',$item->keterangan ?? '') }}</textarea>@error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
@php($selectedPerabot = old('perabot', $item?->perabot->modelKeys() ?? []))
@php($perabotErrors = $errors->get('perabot.*'))
<div class="mb-3">
    <label for="perabot_galeri" class="form-label">Perabot untuk ruangan ini</label>
    <select id="perabot_galeri" name="perabot[]" class="form-select @error('perabot') is-invalid @enderror {{ $perabotErrors ? 'is-invalid' : '' }}" multiple size="7" required>
        @foreach($perabots as $perabot)
            <option value="{{ $perabot->id }}" @selected(in_array($perabot->id, $selectedPerabot))>{{ $perabot->nama_perabot }} — Rp {{ number_format($perabot->harga, 0, ',', '.') }}</option>
        @endforeach
    </select>
    @error('perabot')<div class="invalid-feedback">{{ $message }}</div>@enderror
    @foreach($perabotErrors as $messages)
        @foreach($messages as $message)
            <div class="text-danger small">{{ $message }}</div>
        @endforeach
    @endforeach
    <div class="form-text">Tahan Ctrl (Windows) atau Command (Mac) untuk memilih beberapa perabot.</div>
</div>
<div class="mb-4"><label for="gambar_galeri" class="form-label">Foto Galeri</label><input id="gambar_galeri" type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="form-control @error('gambar') is-invalid @enderror" {{ $item ? '' : 'required' }}>@error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror<div class="form-text">JPG, PNG, atau WEBP. Maksimal 2 MB. {{ $item ? 'Kosongkan jika tidak ingin mengganti gambar.' : '' }}</div></div>
<div class="d-flex flex-wrap gap-2"><button class="btn btn-brand px-4">Simpan Foto</button><a href="{{ route('galeri.index') }}" class="btn btn-outline-secondary">Batal</a></div>
