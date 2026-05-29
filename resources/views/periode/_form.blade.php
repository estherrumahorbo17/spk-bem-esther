<div class="mb-3">
    <label class="form-label">Nama Periode</label>
    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $periode->nama ?? '') }}" required
           placeholder="Pemilihan Ketua BEM 2025/2026">
    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label">Tahun Akademik</label>
    <input type="text" name="tahun" class="form-control @error('tahun') is-invalid @enderror"
           value="{{ old('tahun', $periode->tahun ?? '2025/2026') }}" required>
    @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $periode->deskripsi ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        <option value="aktif" {{ old('status', $periode->status ?? '') === 'aktif' ? 'selected' : '' }}>Aktif</option>
        <option value="selesai" {{ old('status', $periode->status ?? '') === 'selesai' ? 'selected' : '' }}>Selesai</option>
    </select>
</div>
