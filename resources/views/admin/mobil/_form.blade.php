<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="nama_mobil" class="form-label">Nama Mobil</label>
        <input type="text" class="form-control @error('nama_mobil') is-invalid @enderror" id="nama_mobil" name="nama_mobil" value="{{ old('nama_mobil', $mobil->nama_mobil ?? '') }}" required>
        @error('nama_mobil')
            <div class="invalid-feedback">{{ $message }}</div> {{--merah klo kotak kosong--}}
        @enderror
    </div>
    <div class="col-md-6">
        <label for="jenis_kendaraan_id" class="form-label">Jenis Kendaraan</label>
        {{--menampilkan semua pilihan kategori dari database--}}
        <select class="form-select @error('jenis_kendaraan_id') is-invalid @enderror" id="jenis_kendaraan_id" name="jenis_kendaraan_id" required>
            <option value="">Pilih Jenis Kendaraan</option>
            @foreach ($jenisKendaraans as $item)
            {{--mempertahankan pilihan terakhir saat validasi gagal, otomatis memilih kategori lama saat mode Edit--}}
                <option value="{{ $item->id }}" {{ old('jenis_kendaraan_id', $mobil->jenis_kendaraan_id ?? '') == $item->id ? 'selected' : '' }}>
                    {{ $item->nama_jenis_kendaraan }} 
                </option>
            @endforeach
        </select>
        @error('jenis_kendaraan_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="transmisi" class="form-label">Transmisi</label>
        <select class="form-select @error('transmisi') is-invalid @enderror" id="transmisi" name="transmisi" required>
            <option value="">Pilih Transmisi</option>
            <option value="manual" {{ old('transmisi', $mobil->transmisi ?? '') == 'manual' ? 'selected' : '' }}>Manual</option>
            <option value="matic" {{ old('transmisi', $mobil->transmisi ?? '') == 'matic' ? 'selected' : '' }}>Matic</option>
        </select>
        @error('transmisi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="kapasitas_penumpang" class="form-label">Kapasitas Penumpang</label>
        <input type="number" class="form-control @error('kapasitas_penumpang') is-invalid @enderror" id="kapasitas_penumpang" name="kapasitas_penumpang" value="{{ old('kapasitas_penumpang', $mobil->kapasitas_penumpang ?? '') }}" required>
        @error('kapasitas_penumpang')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="tahun_keluaran" class="form-label">Tahun Keluaran</label>
        <input type="number" class="form-control @error('tahun_keluaran') is-invalid @enderror" id="tahun_keluaran" name="tahun_keluaran" value="{{ old('tahun_keluaran', $mobil->tahun_keluaran ?? '') }}" required>
        @error('tahun_keluaran')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="stok" class="form-label">Stok</label>
        <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" value="{{ old('stok', $mobil->stok ?? '') }}" required>
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <label for="harga_lepas_kunci" class="form-label">Harga Lepas Kunci</label>
        <input type="number" class="form-control @error('harga_lepas_kunci') is-invalid @enderror" id="harga_lepas_kunci" name="harga_lepas_kunci" value="{{ old('harga_lepas_kunci', $mobil->harga_lepas_kunci ?? '') }}" required>
        @error('harga_lepas_kunci')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="harga_dengan_sopir" class="form-label">Harga Dengan Sopir</label>
        <input type="number" class="form-control @error('harga_dengan_sopir') is-invalid @enderror" id="harga_dengan_sopir" name="harga_dengan_sopir" value="{{ old('harga_dengan_sopir', $mobil->harga_dengan_sopir ?? '') }}" required>
        @error('harga_dengan_sopir')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="harga_all_in" class="form-label">Harga All In</label>
        <input type="number" class="form-control @error('harga_all_in') is-invalid @enderror" id="harga_all_in" name="harga_all_in" value="{{ old('harga_all_in', $mobil->harga_all_in ?? '') }}" required>
        @error('harga_all_in')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="harga_lk_luar_kota" class="form-label">Harga Lepas Kunci Luar Kota</label>
        <input type="number" class="form-control @error('harga_lk_luar_kota') is-invalid @enderror" id="harga_lk_luar_kota" name="harga_lk_luar_kota" value="{{ old('harga_lk_luar_kota', $mobil->harga_lk_luar_kota ?? '') }}">
        @error('harga_lk_luar_kota')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="harga_ds_luar_kota" class="form-label">Harga Dengan Sopir Luar Kota</label>
        <input type="number" class="form-control @error('harga_ds_luar_kota') is-invalid @enderror" id="harga_ds_luar_kota" name="harga_ds_luar_kota" value="{{ old('harga_ds_luar_kota', $mobil->harga_ds_luar_kota ?? '') }}">
        @error('harga_ds_luar_kota')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="harga_ai_luar_kota" class="form-label">Harga All In Luar Kota</label>
        <input type="number" class="form-control @error('harga_ai_luar_kota') is-invalid @enderror" id="harga_ai_luar_kota" name="harga_ai_luar_kota" value="{{ old('harga_ai_luar_kota', $mobil->harga_ai_luar_kota ?? '') }}">
        @error('harga_ai_luar_kota')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="harga_lk_luar_pulau" class="form-label">Harga Lepas Kunci Luar Pulau</label>
        <input type="number" class="form-control @error('harga_lk_luar_pulau') is-invalid @enderror" id="harga_lk_luar_pulau" name="harga_lk_luar_pulau" value="{{ old('harga_lk_luar_pulau', $mobil->harga_lk_luar_pulau ?? '') }}">
        @error('harga_lk_luar_pulau')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="harga_ds_luar_pulau" class="form-label">Harga Dengan Sopir Luar Pulau</label>
        <input type="number" class="form-control @error('harga_ds_luar_pulau') is-invalid @enderror" id="harga_ds_luar_pulau" name="harga_ds_luar_pulau" value="{{ old('harga_ds_luar_pulau', $mobil->harga_ds_luar_pulau ?? '') }}">
        @error('harga_ds_luar_pulau')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="harga_ai_luar_pulau" class="form-label">Harga All In Luar Pulau</label>
        <input type="number" class="form-control @error('harga_ai_luar_pulau') is-invalid @enderror" id="harga_ai_luar_pulau" name="harga_ai_luar_pulau" value="{{ old('harga_ai_luar_pulau', $mobil->harga_ai_luar_pulau ?? '') }}">
        @error('harga_ai_luar_pulau')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
                <label for="gambar" class="form-label">Gambar (opsional, JPG/PNG maks 2 MB)</label>
        <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg"
               class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
 
        {{--bernilai false saat sedang menambah mobil baru, bernilai true saat sedang mengedit mobil yang sudah ada di database--}}
        @if ($mobil->exists)
            <img src="{{ $mobil->gambar_url }}" alt="Gambar {{ $mobil->nama_mobil }}"
                 class="img-thumbnail mt-2" style="max-height: 120px;">
        @endif
    </div>

</div>