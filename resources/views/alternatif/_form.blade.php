<div class="mb-3">
    <label class="form-label">Periode</label>
    <select name="periode_id" class="form-select" required>
        @foreach($periodes as $p)
            <option value="{{ $p->id }}" {{ old('periode_id', $alternatif->periode_id ?? '') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label">Nama Lengkap</label>
    <input type="text" name="nama" class="form-control" value="{{ old('nama', $alternatif->nama ?? '') }}" required>
</div>
<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">NIM</label>
        <input type="text" name="nim" class="form-control" value="{{ old('nim', $alternatif->nim ?? '') }}" required>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Program Studi</label>
        <input type="text" name="prodi" class="form-control" value="{{ old('prodi', $alternatif->prodi ?? '') }}" required>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Fakultas</label>
        <input type="text" name="fakultas" class="form-control" value="{{ old('fakultas', $alternatif->fakultas ?? '') }}">
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Calon Jabatan (opsional)</label>
    <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $alternatif->jabatan ?? '') }}" placeholder="Ketua BEM">
</div>
<div class="mb-3">
    <label class="form-label fw-bold">Foto Profil Calon (opsional)</label>
    @if(isset($alternatif) && $alternatif->foto)
        <div class="mb-2">
            <img src="{{ asset($alternatif->foto) }}" alt="Foto Calon" class="img-thumbnail" style="height: 100px; object-fit: cover; border-radius: 8px;">
        </div>
    @endif
    <input type="file" name="foto" class="form-control" accept="image/png, image/jpeg, image/jpg">
    <div class="form-text text-muted small">Format: JPG, JPEG, PNG. Ukuran Maksimum: 2MB.</div>
</div>
