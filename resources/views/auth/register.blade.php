@extends('layouts.app')

@section('title', 'Kayıt Ol')

@section('content')
<h2>Kayıt Ol</h2>
<form method="POST" action="/register">
  @csrf
  <div class="mb-3">
    <label>Ad Soyad</label>
    <input type="text" name="name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Şifre</label>
    <input type="password" name="password" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-success">Kayıt Ol</button>
</form>
@endsection