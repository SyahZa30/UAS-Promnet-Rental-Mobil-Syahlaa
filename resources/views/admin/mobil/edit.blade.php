@extends('layouts.admin')

@section('content')

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Form Edit Mobil</h5>
        <p class="card-text">Silakan ubah data mobil sesuai kebutuhan di bawah ini.</p>
    <form action="{{ route('admin.mobil.update', $mobil) }}" method="POST" enctype="multipart/form-data">
      @csrf
        @method('PUT')
      @include('admin.mobil._form')
 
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
