@php
    $edit = isset($tempat);
    $jamBuka = old('jam_buka', $edit ? $tempat->jam_buka : '');
    $jamTutup = old('jam_tutup', $edit ? $tempat->jam_tutup : '');
@endphp

<div class="row g-4">
    <div class="col-lg-8">
        <div class="row g-3">
            <div class="col-md-7">
                <label for="nama_tempat" class="form-label">Nama Tempat <span class="text-danger">*</span></label>
                <input type="text" id="nama_tempat" name="nama_tempat" value="{{ old('nama_tempat', $edit ? $tempat->nama_tempat : '') }}"
                       class="form-control @error('nama_tempat') is-invalid @enderror" placeholder="Contoh: Warung Sekar Kencana" maxlength="100">
                @error('nama_tempat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-5">
                <label for="jenis_makanan" class="form-label">Jenis Makanan <span class="text-danger">*</span></label>
                <input type="text" id="jenis_makanan" name="jenis_makanan" list="saranJenis" value="{{ old('jenis_makanan', $edit ? $tempat->jenis_makanan : '') }}"
                       class="form-control @error('jenis_makanan') is-invalid @enderror" placeholder="Contoh: Seafood" maxlength="60">
                <datalist id="saranJenis">
                    @foreach ($jenisSaran as $j)<option value="{{ $j }}">@endforeach
                </datalist>
                @error('jenis_makanan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                <textarea id="alamat" name="alamat" rows="2" maxlength="255" class="form-control @error('alamat') is-invalid @enderror"
                          placeholder="Nama jalan, nomor, kecamatan, kota">{{ old('alamat', $edit ? $tempat->alamat : '') }}</textarea>
                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="jam_buka" class="form-label">Jam Buka <span class="text-danger">*</span></label>
                <input type="time" id="jam_buka" name="jam_buka" value="{{ $jamBuka }}" class="form-control @error('jam_buka') is-invalid @enderror">
                @error('jam_buka')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="jam_tutup" class="form-label">Jam Tutup <span class="text-danger">*</span></label>
                <input type="time" id="jam_tutup" name="jam_tutup" value="{{ $jamTutup }}" class="form-control @error('jam_tutup') is-invalid @enderror">
                @error('jam_tutup')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Tersimpan sebagai Jam Operasional, misalnya 10:00 - 22:00 WIB.</div>
            </div>
            <div class="col-12">
                <label for="deskripsi" class="form-label">Deskripsi <span class="text-muted fw-normal">(opsional)</span></label>
                <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="1000" class="form-control @error('deskripsi') is-invalid @enderror"
                          placeholder="Ceritakan menu andalan dan suasana tempat">{{ old('deskripsi', $edit ? $tempat->deskripsi : '') }}</textarea>
                @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <label for="gambar" class="form-label">Gambar @unless($edit)<span class="text-danger">*</span>@endunless</label>
        <img id="preview" class="preview mb-2" src="{{ $edit ? $tempat->gambar_url : asset('images/placeholder.jpg') }}" alt="Pratinjau gambar">
        <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp" class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Format JPG, PNG, atau WEBP. Maksimal 2 MB.@if($edit) Kosongkan bila tidak ingin mengganti gambar.@endif</div>
    </div>
</div>

<hr class="my-4">
<div class="d-flex flex-wrap gap-2">
    <button type="submit" class="btn btn-gold px-4"><i class="bi bi-check2-circle me-1"></i>{{ $edit ? 'Simpan Perubahan' : 'Simpan Data' }}</button>
    <a href="{{ route('admin.kuliner.index') }}" class="btn btn-outline-forest px-4">Batal</a>
</div>

@push('scripts')
<script>
    document.getElementById('gambar').addEventListener('change', function () {
        const f = this.files[0];
        if (f) document.getElementById('preview').src = URL.createObjectURL(f);
    });
</script>
@endpush
