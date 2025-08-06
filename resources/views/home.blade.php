<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('title', 'Anasayfa')

@section('content')
<div class="text-center">
  <h1>Laravel + Blade E-Ticaret Projesi</h1>
  <p>Bu proje bir mülakat demosudur.</p>
  <a href="/products" class="btn btn-primary mt-3">Ürünleri Gör</a>
</div>
@endsection