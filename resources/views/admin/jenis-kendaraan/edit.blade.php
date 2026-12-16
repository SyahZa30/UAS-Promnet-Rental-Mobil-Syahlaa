{{--send teks judul halaman dinamis ke kerangka induk lalu membuka area konten utama--}}
@extends('layouts.admin')
 
@section('title', 'Ubah Jenis Kendaraan')
@section('subtitle', 'Perbarui nama jenis kendaraan yang dipilih')
 
@section('content')
<div class="card">
<div class="card-body">
  <div class="text-start">
{{--send data perubahan ke rute update menyertakan objek $jenisKendaraan agar Laravel tahu baris data mana yang sedang diubah--}}
    <form action="{{ route('admin.jenis-kendaraan.update', $jenisKendaraan) }}" method="POST">
      @csrf {{--Token keamanan formulir--}}
      @method('PUT') {{--perintah ini menyamarkan POST menjadi metode PUT agar sesuai dengan aturan Route::resource untuk memperbarui data--}}
 
{{--Memanggil ulang potongan form dari _form.blade.php--}}
      @include('admin.jenis-kendaraan._form')
 
      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan Perubahan
        </button>
        <a href="{{ route('admin.jenis-kendaraan.index') }}" class="btn-custom btn-custom-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
</div>
@endsection
