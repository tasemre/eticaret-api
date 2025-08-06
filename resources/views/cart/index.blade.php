@extends('layouts.app')

@section('content')
<div class="container">
  <h1>Sepetiniz</h1>

  @if($items->isEmpty())
  <p>Sepetiniz boş.</p>
  @else
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Ürün</th>
        <th>Adet</th>
        <th>Fiyat</th>
        <th>Toplam</th>
        <th>İşlemler</th>
      </tr>
    </thead>
    <tbody>
      @foreach($items as $item)
      <tr>
        <td>{{ $item->product->name }}</td>
        <td>{{ $item->quantity }}</td>
        <td>{{ $item->product->price }} ₺</td>
        <td>{{ $item->product->price * $item->quantity }} ₺</td>
        <td>
          <form action="{{ route('cart.remove', $item->product->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger">Çıkar</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <form action="{{ route('cart.clear') }}" method="POST">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger">Sepeti Temizle</button>
  </form>
  @endif
</div>
@endsection