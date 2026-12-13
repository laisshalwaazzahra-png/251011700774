@extends('layouts.app')
@section('content')
<h1 class="h3">{{ $agenda->exists ? 'Ubah' : 'Tambah' }} agenda</h1>
@if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
<form method="post" enctype="multipart/form-data" class="card card-body" novalidate
      action="{{ $agenda->exists ? route('agenda.update', $agenda) : route('agenda.store') }}">
  @csrf
  @if($agenda->exists) @method('PUT') @endif
  <label class="form-label">Gambar (JPG/PNG, maks 2 MB)</label>
  <input type="file" name="gambar" accept=".jpg,.jpeg,.png" class="form-control mb-3">
  @foreach(['nama_kegiatan' => 'Nama kegiatan', 'tanggal_kegiatan' => 'Tanggal kegiatan', 'lokasi' => 'Lokasi', 'penyelenggara' => 'Penyelenggara'] as $f => $label)
    <label class="form-label">{{ $label }}</label>
    <input name="{{ $f }}" class="form-control mb-3 @error($f) is-invalid @enderror"
      type="{{ $f === 'tanggal_kegiatan' ? 'date' : 'text' }}"
      value="{{ old($f, $f === 'tanggal_kegiatan' ? $agenda->tanggal_kegiatan?->format('Y-m-d') : $agenda->$f) }}">
  @endforeach
  <div><button class="btn btn-primary">Simpan</button> <a href="{{ route('agenda.index') }}" class="btn btn-light">Batal</a></div>
</form>
@endsection
