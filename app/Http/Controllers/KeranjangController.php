<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keranjang;

class KeranjangController extends Controller
{
    // tampilkan keranjang
    public function index()
    {
        $keranjang = Keranjang::all();
        return view('keranjang', compact('keranjang'));
    }

    // tambah ke keranjang (MASUK SQL)
    public function store(Request $request)
    {
        Keranjang::create([
            'nama'   => $request->nama,
            'harga'  => $request->harga,
            'qty'    => $request->qty,
        ]);

        return redirect('/keranjang')->with('success', 'Produk ditambahkan');
    }

    // update qty
    public function update(Request $request, $id)
    {
        $item = Keranjang::findOrFail($id);
        $item->update(['qty' => $request->qty]);

        return redirect('/keranjang');
    }

    // hapus satu item
    public function destroy($id)
    {
        Keranjang::findOrFail($id)->delete();
        return redirect('/keranjang');
    }

    // checkout (kosongkan keranjang)
    public function checkout()
    {
        Keranjang::truncate();
        return redirect('/keranjang')->with('success', 'Checkout berhasil');
    }
}
