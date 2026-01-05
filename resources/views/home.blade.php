@extends('layout')

@section('content')
<div class="hero">
  <h1>Selamat Datang di Toko Parfum</h1>
  <p>Temukan aroma terbaik yang mencerminkan kepribadianmu — elegan, segar, dan memikat.</p>
</div>

<h3 class="mt-5 mb-4 text-center">✨ Rekomendasi Parfum Pilihan</h3>
<div class="row">
  @foreach($rekomendasi as $p)
  <div class="col-md-4 mb-4">
    <div class="card shadow-sm">
      <img src="{{ asset('images/'.$p['gambar']) }}" class="card-img-top" alt="{{ $p['nama'] }}">
      <div class="card-body">
        <h5>{{ $p['nama'] }}</h5>
        <span class="badge-category">{{ $p['kategori_nama'] ?? $p['kategori'] }}</span>
        <p class="fw-bold mt-2 text-primary">Rp {{ number_format($p['harga'], 0, ',', '.') }}</p>
        <a href="/produk/{{ urlencode($p['nama']) }}" class="btn btn-dark btn-sm mt-2">Detail</a>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endsection
