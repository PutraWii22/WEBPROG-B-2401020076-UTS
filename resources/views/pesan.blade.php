@extends('layout')

@section('content')
<div class="text-center mt-5">
  <h2>🛒 Pesanan Anda</h2>

  <p class="mt-3">
    <strong>Produk:</strong> {{ $nama }}
  </p>

  <p>
    <strong>Harga:</strong> Rp {{ number_format($harga, 0, ',', '.') }}
  </p>

  <a href="/produk" class="btn btn-dark mt-3">
    Kembali Belanja
  </a>
</div>
@endsection
