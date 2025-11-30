@extends('layout')

@section('content')
<h2 class="mb-3">Kategori: {{ $kategori }}</h2>

<div class="row">
  @forelse($parfums as $p)
  <div class="col-md-4">
    <div class="card mb-3 shadow-sm">
      <img src="{{ asset('images/'.$p['gambar']) }}" class="card-img-top" alt="{{ $p['nama'] }}">
      <div class="card-body">
        <h5>{{ $p['nama'] }}</h5>
        <p>{{ $p['deskripsi'] }}</p>
        <p class="fw-bold text-primary">Rp {{ number_format($p['harga'], 0, ',', '.') }}</p>
        <a href="/produk/{{ urlencode($p['nama']) }}" class="btn btn-dark btn-sm">Detail</a>
      </div>
    </div>
  </div>
  @empty
  <p>Tidak ada produk di kategori ini.</p>
  @endforelse
</div>
@endsection
