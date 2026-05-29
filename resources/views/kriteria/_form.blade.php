<div class="mb-3">
    <label class="form-label">Periode</label>
    <select name="periode_id" class="form-select" required>
        @foreach($periodes as $p)
            <option value="{{ $p->id }}" {{ old('periode_id', $kriteria->periode_id ?? '') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
        @endforeach
    </select>
</div>
<div class="row">
    <div class="col-md-3 mb-3">
        <label class="form-label">Kode</label>
        <input type="text" name="kode" class="form-control" value="{{ old('kode', $kriteria->kode ?? '') }}" required placeholder="C1">
    </div>
    <div class="col-md-9 mb-3">
        <label class="form-label">Nama Kriteria</label>
        <input type="text" name="nama" class="form-control" value="{{ old('nama', $kriteria->nama ?? '') }}" required>
    </div>
</div>
<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Bobot (0–1)</label>
        <input type="number" step="0.0001" min="0.0001" max="1" name="bobot" class="form-control"
               value="{{ old('bobot', $kriteria->bobot ?? '') }}" required>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Jenis</label>
        <select name="jenis" class="form-select" required>
            <option value="benefit" {{ old('jenis', $kriteria->jenis ?? '') === 'benefit' ? 'selected' : '' }}>Benefit (semakin besar semakin baik)</option>
            <option value="cost" {{ old('jenis', $kriteria->jenis ?? '') === 'cost' ? 'selected' : '' }}>Cost (semakin kecil semakin baik)</option>
        </select>
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="2">{{ old('deskripsi', $kriteria->deskripsi ?? '') }}</textarea>
</div>
