@extends('layouts.app')
@section('content')
<div class="card mx-auto" style="max-width:600px">
  <img src="{{ asset('storage/'.$agenda->gambar) }}" class="card-img-top" alt="">
  <div class="card-body">
    <h1 class="h3">{{ $agenda->nama_kegiatan }}</h1>
    <p>ID Agenda: {{ $agenda->id_agenda }}<br>Tanggal: {{ $agenda->tanggal_kegiatan->format('d-m-Y') }}<br>Lokasi: {{ $agenda->lokasi }}<br>Penyelenggara: {{ $agenda->penyelenggara }}</p>
    <a href="{{ route('agenda.index') }}" class="btn btn-primary">Kembali</a>
  </div>
</div>
@endsection
