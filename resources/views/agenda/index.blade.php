@extends('layouts.app')
@section('content')
<h1 class="h3">Data agenda</h1>
<a href="{{ route('agenda.create') }}" class="btn btn-primary mb-3">Tambah agenda</a>
<a href="{{ route('agenda.pdf') }}" class="btn btn-danger mb-3">Export PDF</a>
<div class="card card-body table-responsive">
<table id="tabel" class="table align-middle">
  <thead><tr><th>ID</th><th>Gambar</th><th>Nama kegiatan</th><th>Tanggal</th><th>Lokasi</th><th>Penyelenggara</th><th>Aksi</th></tr></thead>
  <tbody>
  @foreach($agendas as $a)
    <tr>
      <td>{{ $a->id_agenda }}</td>
      <td><img src="{{ asset('storage/'.$a->gambar) }}" width="70" alt=""></td>
      <td>{{ $a->nama_kegiatan }}</td>
      <td data-order="{{ $a->tanggal_kegiatan->format('Y-m-d') }}">{{ $a->tanggal_kegiatan->format('d-m-Y') }}</td>
      <td>{{ $a->lokasi }}</td>
      <td>{{ $a->penyelenggara }}</td>
      <td class="text-nowrap">
        <a class="btn btn-sm btn-info" href="{{ route('agenda.show', $a) }}">Detail</a>
        <a class="btn btn-sm btn-warning" href="{{ route('agenda.edit', $a) }}">Ubah</a>
        <form class="d-inline" method="post" action="{{ route('agenda.destroy', $a) }}" onsubmit="return confirm('Hapus agenda ini?')">
          @csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
</div>
@endsection
@push('js')<script>$('#tabel').DataTable();</script>@endpush
