@extends('layout')

@section('content')
<div class="container-fluid py-5 page-{{ strtolower(str_replace(' ', '', $merek)) }}">
    <h2 class="text-center fw-bold mb-4 text-collection">✨ Koleksi {{ $merek }}</h2>
    <div class="row">
        @foreach($parfums as $p)
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="{{ asset('images/'.$p['gambar']) }}" class="card-img-top" alt="{{ $p['nama'] }}">
                <div class="card-body">
                    <h5>{{ $p['nama'] }}</h5>
                    <p class="text-muted mb-1">{{ $p['kategori_nama'] }}</p>
                    <p class="fw-bold text-primary">Rp {{ number_format($p['harga'], 0, ',', '.') }}</p>
                    <a href="/produk/{{ strtolower(str_replace(' ', '-', $p['nama'])) }}" class="btn btn-dark btn-sm">Detail</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
