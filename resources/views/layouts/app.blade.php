<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Agenda Kegiatan')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;800&display=swap" rel="stylesheet">
<style>
body{background:#f3f6f8}
h1,h2,h3,.brand{font-family:'Bricolage Grotesque',sans-serif}
.navbar,.hero{background:#123c4a;color:#fff}
.btn-primary{--bs-btn-bg:#146c78;--bs-btn-border-color:#146c78;--bs-btn-hover-bg:#123c4a}
.tanggal{background:#ffc43d;color:#123c4a;width:72px;text-align:center;border-radius:0 0 12px 12px;position:absolute;top:0;left:16px;padding:6px}
.tanggal b{display:block;font-size:2rem;line-height:1}
.foto{height:200px;object-fit:cover}
</style>
</head>
<body>
<nav class="navbar navbar-dark"><div class="container">
  <a class="navbar-brand brand" href="{{ route('home') }}">Agenda Kegiatan</a>
  <div class="d-flex gap-2">
  @auth
    <a class="btn btn-sm btn-outline-light" href="{{ route('agenda.index') }}">Kelola data</a>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-warning">Keluar</button></form>
  @else
    <a class="btn btn-sm btn-warning" href="{{ route('login') }}">Masuk</a>
  @endauth
  </div>
</div></nav>
@yield('hero')
<main class="container py-4">
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  @yield('content')
</main>
<footer class="text-center text-muted small py-4">Laisshalwa Azzahra, NIM 251011700774</footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('js')
</body>
</html>
