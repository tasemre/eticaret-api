@extends('layouts.app')

@section('title', 'Giriş Yap')

@section('content')
<h2>Giriş</h2>
<form method="POST" action="/login">
  @csrf
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Şifre</label>
    <input type="password" name="password" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-primary">Giriş Yap</button>
</form>
@endsection