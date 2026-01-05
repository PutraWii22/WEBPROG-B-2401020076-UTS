@extends('layout')

@section('content')
<div class="container">

<h2>🛒 Keranjang</h2>

@if($keranjang->isEmpty())
    <p>Keranjang kosong</p>
@else
<table class="table">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Harga</th>
            <th>Qty</th>
            <th>Subtotal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>

@php $total = 0; @endphp

@foreach($keranjang as $item)
@php
$subtotal = $item->harga * $item->qty;
$total += $subtotal;
@endphp

<tr>
    <td>{{ $item->nama }}</td>
    <td>Rp {{ number_format($item->harga,0,',','.') }}</td>

    <td>
        <form action="/keranjang/{{ $item->id }}/update" method="POST">
            @csrf
            <input type="number" name="qty" value="{{ $item->qty }}" min="1" style="width:60px">
            <button class="btn btn-sm btn-secondary">✔</button>
        </form>
    </td>

    <td>Rp {{ number_format($subtotal,0,',','.') }}</td>

    <td>
        <form action="/keranjang/{{ $item->id }}/hapus" method="POST">
            @csrf
            <button class="btn btn-sm btn-danger">🗑</button>
        </form>
    </td>
</tr>
@endforeach

</tbody>
</table>

<h4>Total: Rp {{ number_format($total,0,',','.') }}</h4>

<form action="/checkout" method="POST">
    @csrf
    <button class="btn btn-success mt-3">📦 Checkout</button>
</form>

@endif
</div>
@endsection
