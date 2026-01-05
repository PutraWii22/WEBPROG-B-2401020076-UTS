<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Toko Parfum</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <!-- 🌸 Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top custom-navbar shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/">Toko Parfum</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/produk">Produk</a></li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Kategori</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/kategori/fresh-oceanic">Fresh / Oceanic</a></li>
            <li><a class="dropdown-item" href="/kategori/floral">Floral</a></li>
            <li><a class="dropdown-item" href="/kategori/woody-citrus">Woody / Citrus</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
           <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Merek</a>
           <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/merek/mykonos">Mykonos</a></li>
            <li><a class="dropdown-item" href="/merek/jayrose">Jay Rose</a></li>
            <li><a class="dropdown-item" href="/merek/bohe">Bohe</a></li>

        </ul>
      </li>

        <li class="nav-item"><a class="nav-link" href="/tentang">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="/kontak">Kontak</a></li>
        <li class="nav-item">
  <a class="nav-link position-relative" href="/keranjang">
    🛒 Keranjang
    @if(session('keranjang'))
      <span class="badge bg-danger position-absolute top-0 start-100 translate-middle">
        {{ count(session('keranjang')) }}
      </span>
    @endif
  </a>
</li>

<li class="nav-item"><a class="nav-link" href="/kontak">Kontak</a></li>

      </ul>
      
    </div>
  </div>
</nav>


  <!-- Content -->
  <div class="content-wrapper mt-5 pt-4">
    <div class="container py-5">
      @yield('content')
    </div>
  </div>

  <!-- Footer -->
  <footer class="footer text-center py-3">
    <p>&copy; {{ date('Y') }} <strong>Toko Parfum</strong> | by Dudek ✨</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
