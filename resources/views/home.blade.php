@extends('layouts.app')
@section('hero')
<header class="hero py-5"><div class="container">
  <h1 class="display-5 fw-bold">Ada kegiatan apa?</h1>
  <p>Lihat jadwal, lokasi, dan penyelenggara kegiatan terbaru.</p>
  <form class="input-group" style="max-width:480px">
    <input name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama, lokasi, penyelenggara">
    <button class="btn btn-warning">Cari</button>
  </form>
</div></header>
@endsection
@section('content')
<div class="row g-4">
@forelse($agendas as $a)
  <div class="col-md-6 col-lg-4"><article class="card h-100 border-0 shadow-sm overflow-hidden">
    <img src="{{ asset('storage/'.$a->gambar) }}" class="foto" alt="{{ $a->nama_kegiatan }}">
    <div class="tanggal"><b>{{ $a->tanggal_kegiatan->format('d') }}</b>{{ $a->tanggal_kegiatan->locale('id')->translatedFormat('M Y') }}</div>
    <div class="card-body">
      <h2 class="h5">{{ $a->nama_kegiatan }}</h2>
      <div>Lokasi: {{ $a->lokasi }}</div>
      <div class="text-muted">Penyelenggara: {{ $a->penyelenggara }}</div>
    </div>
  </article></div>
@empty
  <p class="text-center text-muted">Belum ada agenda yang cocok.</p>
@endforelse
</div>
<div class="mt-4">{{ $agendas->links('pagination::bootstrap-5') }}</div>
@endsection
