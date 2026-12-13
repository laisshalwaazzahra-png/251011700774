@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<form method="post" action="{{ route('login') }}" class="card card-body mx-auto my-5 shadow-sm" style="max-width:380px">
  @csrf
  <h1 class="h3">Masuk</h1>
  @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
  <label class="form-label" for="u">Username</label>
  <input id="u" name="username" value="{{ old('username') }}" class="form-control mb-3" required>
  <label class="form-label" for="p">Password</label>
  <input id="p" type="password" name="password" class="form-control mb-3" required>
  <button class="btn btn-primary">Masuk</button>
</form>
@endsection
