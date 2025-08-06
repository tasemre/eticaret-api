<!DOCTYPE html>
<html lang="tr">

<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'E-Ticaret')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
      <a class="navbar-brand" href="/">E-Ticaret</a>
      <div class="d-flex">
        <a href="{{ route('products.index') }}" class="btn btn-outline-light me-2">Ürünler</a>

        @auth
        <a href="{{ route('cart.index') }}" class="btn btn-outline-light me-2">Sepet</a>

        @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="btn btn-warning me-2">Admin Paneli</a>
        @endif

        <form action="{{ route('logout') }}" method="POST" class="d-inline">
          @csrf
          <button class="btn btn-light">Çıkış Yap</button>
        </form>
        @else
        <a href="{{ route('login') }}" class="btn btn-light me-2">Giriş Yap</a>
        <a href="{{ route('register') }}" class="btn btn-light">Kayıt Ol</a>
        @endauth
      </div>
    </div>
  </nav>


  <div class="container">
    @yield('content')
  </div>
</body>

</html>