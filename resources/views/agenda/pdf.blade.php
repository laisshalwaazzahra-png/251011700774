<style>body{font-family:sans-serif;font-size:12px}h2{text-align:center}table{width:100%;border-collapse:collapse}th,td{border:1px solid #333;padding:5px}</style>
<h2>Laporan Data Agenda Kegiatan</h2>
<table>
  <tr><th>ID</th><th>Gambar</th><th>Nama Kegiatan</th><th>Tanggal</th><th>Lokasi</th><th>Penyelenggara</th></tr>
  @foreach($agendas as $a)
  <tr>
    <td>{{ $a->id_agenda }}</td>
    <td>@if(is_file($p = storage_path('app/public/'.$a->gambar)))<img width="70" src="data:{{ mime_content_type($p) }};base64,{{ base64_encode(file_get_contents($p)) }}">@endif</td>
    <td>{{ $a->nama_kegiatan }}</td><td>{{ $a->tanggal_kegiatan->format('d-m-Y') }}</td>
    <td>{{ $a->lokasi }}</td><td>{{ $a->penyelenggara }}</td>
  </tr>
  @endforeach
</table>
<p>Dicetak: {{ now()->format('d-m-Y') }}</p>
