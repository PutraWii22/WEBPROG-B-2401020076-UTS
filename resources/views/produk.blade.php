@extends('layout')

@section('content')
<h2 class="mb-3">Katalog Parfum</h2>
<div class="row">
  @foreach($parfums as $p)
  <div class="col-md-4">
    <div class="card mb-3 shadow-sm">
      <img src="{{ asset('images/'.$p['gambar']) }}" class="card-img-top" alt="{{ $p['nama'] }}">
      <div class="card-body">
        <h5>{{ $p['nama'] }}</h5>
        <p class="text-muted">{{ $p['kategori'] }}</p>
        <p>{{ $p['deskripsi'] }}</p>
        <p class="fw-bold text-primary">Rp {{ number_format($p['harga'], 0, ',', '.') }}</p>
        <a href="/produk/{{ urlencode($p['nama']) }}" class="btn btn-dark btn-sm">Detail</a>
        <a href="/kategori/{{ $p['kategori'] }}" class="btn btn-outline-secondary btn-sm">
        {{ $p['kategori_nama'] }}
        </a>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endsection
