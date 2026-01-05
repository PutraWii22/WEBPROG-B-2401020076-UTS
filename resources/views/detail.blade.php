@extends('layout')

@section('content')
<div class="text-center">

  <img src="{{ asset('images/' . $detail['gambar']) }}"
       width="200"
       class="mb-3 rounded shadow-sm">

  <h2>{{ $detail['nama'] }}</h2>

  <p class="text-muted">
    Kategori: {{ $detail['kategori_nama'] }}
  </p>

  <p class="mt-2">
    {{ $detail['deskripsi'] }}
  </p>

  <p class="fw-bold fs-5">
    Harga: Rp {{ number_format($detail['harga'], 0, ',', '.') }}
  </p>

  <!-- TOMBOL KERANJANG -->
  <form action="/keranjang" method="POST">
    @csrf
    <input type="hidden" name="nama" value="{{ $detail['nama'] }}">
    <input type="hidden" name="harga" value="{{ $detail['harga'] }}">
    <input type="hidden" name="qty" value="1">

    <button type="submit" class="btn btn-dark">
      🛒 Tambah ke Keranjang
    </button>
  </form>

  <br>

  <a href="/produk" class="btn btn-secondary mt-3">
    ⬅ Kembali ke Produk
  </a>

</div>
@endsection
