{{--Menempelkan halaman ini ke kerangka induk--}}
@extends('layouts.admin')
 

@section('content')
<div class="card">
<div class="card-body">
  <div class="text-start">
{{--Membuka formulir saat disubmit, data dikirim memakai metode POST menuju method store() pada JenisKendaraanController--}}
    <form action="{{ route('admin.jenis-kendaraan.store') }}" method="POST">
      @csrf
 
{{--Memanggil dan menempelkan seluruh isi file _form.blade.php ke dalam form ini--}}
      @include('admin.jenis-kendaraan._form')
 
      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
        <a href="{{ route('admin.jenis-kendaraan.index') }}" class="btn-custom btn-custom-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
</div>
@endsection
