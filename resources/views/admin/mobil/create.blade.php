@extends('layouts.admin') {{--Menempelkan form ke kerangka induk dashboard admin--}}

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title">Form Tambah Mobil</h5>
        <p class="card-text">Silakan isi formulir di bawah ini untuk menambahkan mobil baru ke dalam sistem.</p>
    <form action="{{ route('admin.mobil.store') }}" method="POST" enctype="multipart/form-data"> {{--harus pasang enctype di form supaya gambar terkirim ke controller--}}
      @csrf
 
      @include('admin.mobil._form')  {{--menyisipkan seluruh isian dari _form.blade.php--}}
 
      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
        <a href="{{ route('admin.mobil.index') }}" class="btn-custom btn-custom-secondary">Batal</a> {{--tombol Batal balik ke admin mobil--}}
      </div>
    </form>
    </div>
  </div>


@endsection