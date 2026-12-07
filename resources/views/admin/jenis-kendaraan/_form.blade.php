<div class="mb-4">
  <label for="nama_jenis_kendaraan" class="form-label">Nama Jenis Kendaraan</label>
  <input type="text" id="nama_jenis_kendaraan" name="nama_jenis_kendaraan"
         value="{{ old('nama_jenis_kendaraan', $jenisKendaraan->nama_jenis_kendaraan) }}"
         class="form-control @error('nama_jenis_kendaraan') is-invalid @enderror">
  @error('nama_jenis_kendaraan')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>
