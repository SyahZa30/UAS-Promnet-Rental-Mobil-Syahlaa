
{{--pembungkus kotak input bootstrap--}}


{{--atribut for menyambungkan label dengan id kotak input di bawahnya--}}
<div class="mb-4">
  <label for="nama_jenis_kendaraan" class="form-label">Nama Jenis Kendaraan</label>

{{-- nama yg dikirim ke $request contrloller saat tombol klik disimpan--}}
  <input type="text" id="nama_jenis_kendaraan" name="nama_jenis_kendaraan" 
  {{--menjaga agar ketikan pengguna tidak hilang jika validasi gagal, sedangkan $jenisKendaraan mengambil data lama dari database saat halaman dibuka dalam mode Edit--}}
         value="{{ old('nama_jenis_kendaraan', $jenisKendaraan->nama_jenis_kendaraan) }}"
         class="form-control @error('nama_jenis_kendaraan') is-invalid @enderror">
  {{--Menampilkan pesan error validasi Laravel--}}
  @error('nama_jenis_kendaraan')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>
