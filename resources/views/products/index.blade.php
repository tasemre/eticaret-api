@extends('layouts.app')

@section('content')
<div class="container">
  <h1>Ürünler</h1>

  @if(auth()->check() && auth()->user()->role === 'admin')
  <a href="{{ route('admin.products.create') }}" class="btn btn-primary mb-3">Yeni Ürün Ekle</a>
  @endif

  @if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Ad</th>
        <th>Fiyat</th>
        <th>Stok</th>
        @if(auth()->check() && auth()->user()->role === 'admin')
        <th>İşlemler</th>
        @endif
      </tr>
    </thead>
    <tbody>
      @foreach ($products as $product)
      <tr>
        <td>{{ $product->name }}</td>
        <td>{{ $product->price }} ₺</td>
        <td>{{ $product->stock_quantity }}</td>
        @if(auth()->check() && auth()->user()->role === 'admin')
        <td>
          <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning">Düzenle</a>
          <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
            style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger">Sil</button>
          </form>
        </td>
        @endif
      </tr>
      @endforeach
    </tbody>
  </table>

  {{ $products->links() }}
</div>
@endsection