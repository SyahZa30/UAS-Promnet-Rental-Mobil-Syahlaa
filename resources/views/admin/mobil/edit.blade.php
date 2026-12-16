@extends('layouts.admin')

@section('content')

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Form Edit Mobil</h5>
        <p class="card-text">Silakan ubah data mobil sesuai kebutuhan di bawah ini.</p>
    {{--send data pembaruan ke rute update $mobil, juga enctype untuk mengganti foto--}}
    <form action="{{ route('admin.mobil.update', $mobil) }}" method="POST" enctype="multipart/form-data">
      @csrf
        @method('PUT')  {{--penyamaran metode POST menjadi PUT--}}
      @include('admin.mobil._form') {{--pemanggilan ulang potongan form _form.blade.php--}}
 
      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan Perubahan
        </button>
        <a href="{{ route('admin.mobil.index') }}" class="btn-custom btn-custom-secondary">
          Batal
        </a>
      </div>
    </form>
  </div>
</div>

@endsection
