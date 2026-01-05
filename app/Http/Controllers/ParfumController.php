<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use App\Models\Produk;

class ParfumController extends Controller
{
private $parfums = [
    [
        'nama' => 'Mykonos California',
        'seri' => 'Mykonos',
        'kategori' => 'fresh-oceanic',
        'kategori_nama' => 'Fresh / Oceanic',
        'harga' => 229000,
        'gambar' => 'mykonos_california.jpg',
        'deskripsi' => 'Rasakan sensasi musim panas tak berujung dengan Mykonos California, varian parfum yang memadukan kesegaran citrus dengan aroma laut yang menenangkan.'
    ],
    [
        'nama' => 'Mykonos Dreamscape',
        'seri' => 'Mykonos',
        'kategori' => 'fresh-oceanic',
        'kategori_nama' => 'Fresh / Oceanic',
        'harga' => 229000,
        'gambar' => 'mykonos_dreamscape.jpg',
        'deskripsi' => 'Aroma parfum ini dibuka dengan kombinasi buah mangga, jeruk mandarin, dan rhubarb yang menyegarkan. Kemudian, aroma ini berubah menjadi perpaduan bunga yang lembut dengan sentuhan rempah-rempah dan jahe.'
    ],
     [
        'nama' => 'Mykonos Blue',
        'seri' => 'Mykonos',
        'kategori' => 'fresh-oceanic',
        'kategori_nama' => 'Fresh / Oceanic',
        'harga' => 229000,
        'gambar' => 'mykonos_california_blue.jpg',
        'deskripsi' => 'roma yang segar, kuat, dan sedikit manis, dengan catatan atas yang terdiri dari lavender, geranium, dan bergamot. 2. *Jenis*: Parfum ini termasuk dalam kategori parfum pria, tetapi juga dapat digunakan oleh wanita yang menyukai aroma yang kuat dan maskulin.'
    ],
    [
        'nama' => 'Mykonos Monaco Royale',
        'seri' => 'Mykonos',
        'kategori' => 'woody-citrus',
        'kategori_nama' => 'Woody / Citrus',
        'harga' => 445000,
        'gambar' => 'mykonos_monaco_royale.jpg',
        'deskripsi' => 'aroma melon, pir, dan hijau yang segar membangkitkan keanggunan French Riviera yang sejuk. Bagian tengahnya menampilkan kayu cedar yang hangat, menambah kedalaman dan kehalusan.'
    ],
    [
        'nama' => 'Mykonos Utopia',
        'seri' => 'Mykonos',
        'kategori' => 'floral',
        'kategori_nama' => 'Floral',
        'harga' => 179000,
        'gambar' => 'mykonos_utopia.jpg',
        'deskripsi' => 'feminine, musky, floral dan powdery yang cocok dipake buat daily activities. Ketahanannya cukup oke dan kalo udah dry down justru makin enak bange.'
    ],
    [
        'nama' => 'Jayrosse Grey',
        'seri' => 'Jay Rose',
        'kategori' => 'floral',
        'kategori_nama' => 'Floral',
        'harga' => 85000,
        'gambar' => 'jayrose_grey.jpg',
        'deskripsi' => 'Wanginya Manis, Lembut & kalem. Wangi parfum Jayrosse Varian Grey ini seperti wangi "Parfum Paco Rabanne One Million Lucky"..'
    ],
    [
        'nama' => 'Jayrosse Rouge',
        'seri' => 'Jay Rose',
        'kategori' => 'floral',
        'kategori_nama' => 'Floral',
        'harga' => 85000,
        'gambar' => 'jayrose_rouge.jpg',
        'deskripsi' => 'roma awalnya segar dari calabrian bergamot dan pepper, dengan middle notes yang memberikan kesan metallic, serta base notes seperti vanilla, cedar, dan oakmoss. Secara keseluruhan, wangi parfum ini disebut cocok untuk penggunaan sehari-hari seperti ke kantor atau berolahraga.'
    ],
    [
        'nama' => 'Jayrosse Luke',
        'seri' => 'Jay Rose',
        'kategori' => 'floral',
        'kategori_nama' => 'Floral',
        'harga' => 85000,
        'gambar' => 'jayrose_luke.jpg',
        'deskripsi' => 'Varian aroma pun beragam, mulai dari aroma citrus yang segar, aroma kayu yang maskulin, hingga aroma oriental yang eksotis.'
    ],
        [
        'nama' => 'Jayrosse Starboy',
        'seri' => 'Jay Rose',
        'kategori' => 'woody-citrus',
        'kategori_nama' => 'Woody / Citrus',
        'harga' => 85000,
        'gambar' => 'jayrose_starboy.jpg',
        'deskripsi' => 'Sentuhan toffee, kayu manis dan lavender mampu memberikan kesan manis, creamy serta sedikit herbal.'
    ],
    [
        'nama' => 'Bohe Noir',
        'seri' => 'Bohe',
        'kategori' => 'woody-citrus',
        'kategori_nama' => 'Woody / Citrus',
        'harga' => 75000,
        'gambar' => 'bohe_noir.jpg',
        'deskripsi' => ' Ini adalah parfum unisex yang dirancang agar tahan lama dengan proyeksi yang kuat, membuatnya cocok untuk segala jenis kelamin dan berbagai acara. .'
    ],
    [
        'nama' => 'Bohe Laddyboss',
        'seri' => 'Bohe',
        'kategori' => 'woody-citrus',
        'kategori_nama' => 'Woody / Citrus',
        'harga' => 75000,
        'gambar' => 'bohe_ladyboss.jpg',
        'deskripsi' => 'aroma utama vanila yang manis, dipadukan dengan patchouli, kayu-kayuan, dan iris.'

    ]
];

    // Halaman Home
    public function home()
    {
        $rekomendasi = array_slice($this->parfums, 0, 3);
        return view('home', ['rekomendasi' => $rekomendasi]);
    }

    // Semua Produk
    public function index()
    {
        return view('produk', ['parfums' => $this->parfums]);
    }

// DETAIL PRODUK


    public function detail($nama)
{
    $nama = str_replace('+', ' ', $nama);

    $detail = collect($this->parfums)
        ->firstWhere('nama', $nama);

    if (!$detail) {
        abort(404);
    }

    return view('detail', compact('detail'));
}

    // Filter berdasarkan kategori
    public function kategori($kategori)
{
    $hasil = collect($this->parfums)
        ->where('kategori', $kategori)
        ->values();

    $kategori_nama = $hasil->first()['kategori_nama'] ?? ucfirst(str_replace('-', ' / ', $kategori));

    return view('kategori', [
        'kategori' => $kategori_nama,
        'parfums' => $hasil
    ]);
}

    public function tentang()
    {
        return view('tentang');
    }

    public function kontak()
    {
        return view('kontak');
    }
   public function merek($merek)
{
    $hasil = collect($this->parfums)
        ->filter(function ($item) use ($merek) {
            return strtolower(str_replace(' ', '', $item['seri'])) === strtolower(str_replace(' ', '', $merek));
        })
        ->values();

    if ($hasil->isEmpty()) {
        abort(404);
    }

    return view('merek', [
        'merek' => $hasil->first()['seri'],
        'parfums' => $hasil
    ]);
}

// Tambah ke keranjang
public function pesan(Request $request)
{
    $keranjang = session()->get('keranjang', []);

    $keranjang[] = [
        'nama' => $request->nama,
        'harga' => $request->harga
    ];

    session(['keranjang' => $keranjang]);

    return redirect('/keranjang')->with('success', 'Produk ditambahkan ke keranjang');
}

// Halaman keranjang
public function keranjang()
{
    $keranjang = session('keranjang', []);
    return view('keranjang', compact('keranjang'));
}



}






