@extends('layouts.app')

@section('content')
<div class="container">
  <h1>Yeni Ürün Ekle</h1>

  @if($errors->any())
  <div class="alert alert-danger">
    <ul>
      @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
  @endif

  <form action="{{ route('products.store') }}" method="POST">
    @csrf

    <div class="mb-3">
      <label for="name" class="form-label">Ürün Adı</label>
      <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
    </div>

    <div class="mb-3">
      <label for="description" class="form-label">Açıklama</label>
      <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
    </div>

    <div class="mb-3">
      <label for="price" class="form-label">Fiyat</label>
      <input type="number" name="price" id="price" class="form-control" step="0.01" value="{{ old('price') }}" required>
    </div>

    <div class="mb-3">
      <label for="stock_quantity" class="form-label">Stok Miktarı</label>
      <input type="number" name="stock_quantity" id="stock_quantity" class="form-control"
        value="{{ old('stock_quantity') }}" required>
    </div>

    <div class="mb-3">
      <label for="category_id" class="form-label">Kategori</label>
      <select name="category_id" id="category_id" class="form-control" required>
        @foreach($categories as $category)
        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
          {{ $category->name }}
        </option>
        @endforeach
      </select>
    </div>

    <button type="submit" class="btn btn-success">Kaydet</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Geri</a>
  </form>
</div>
@endsection