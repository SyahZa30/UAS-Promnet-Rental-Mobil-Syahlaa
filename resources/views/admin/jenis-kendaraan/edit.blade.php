@extends('layouts.admin')
 
@section('title', 'Ubah Jenis Kendaraan')
@section('subtitle', 'Perbarui nama jenis kendaraan yang dipilih')
 
@section('content')
<div class="card">
<div class="card-body">
  <div class="text-start">
    <form action="{{ route('admin.jenis-kendaraan.update', $jenisKendaraan) }}" method="POST">
      @csrf
      @method('PUT')
 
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
