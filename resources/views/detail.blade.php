@extends('layout')

@section('content')
<div class="text-center">
  <img src="{{ asset('images/'.$detail['gambar']) }}" width="200" class="mb-3 rounded shadow-sm">
  <h2>{{ $detail['nama'] }}</h2>
  <p class="text-muted">Kategori: {{ $detail['kategori'] }}</p>
  <p class="mt-2">{{ $detail['deskripsi'] }}</p>
  <p class="fw-bold">Harga: Rp {{ number_format($detail['harga'], 0, ',', '.') }}</p>

  <a href="/produk" class="btn btn-secondary mt-3">Kembali ke Produk</a>
</div>

<hr class="my-4">

@if($related->count() > 0)
<h4 class="mb-3">Rekomendasi Parfum Satu Seri ({{ $detail['seri'] }})</h4>
<div class="row">
  @foreach($related as $p)
  <div class="col-md-4">
    <div class="card mb-3 shadow-sm">
      <img src="{{ asset('images/'.$p['gambar']) }}" class="card-img-top" alt="{{ $p['nama'] }}">
      <div class="card-body">
        <h6>{{ $p['nama'] }}</h6>
        <p class="fw-bold text-primary">Rp {{ number_format($p['harga'], 0, ',', '.') }}</p>
        <a href="/produk/{{ urlencode($p['nama']) }}" class="btn btn-outline-dark btn-sm">Lihat Detail</a>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endif
@endsection
