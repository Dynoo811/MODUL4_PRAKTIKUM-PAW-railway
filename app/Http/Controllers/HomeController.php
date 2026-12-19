<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman katalog buku dengan fitur pencarian, filter, sorting, dan paginasi.
     */
    public function index(Request $request)
    {
        // TODO 3: Lengkapi logika index():
        // 1. Buat query pencarian berdasarkan judul, penulis, atau penerbit jika ada input 'search'
        // 2. Tambahkan filter penerbit dan filter ketersediaan stok jika ada input 'penerbit' / 'status'
        // 3. Tambahkan pengurutan data berdasarkan input 'sort' (judul, tahun, stok, default: latest)
        // 4. Lakukan paginasi 8 data dengan withQueryString()
        // 5. Ambil list penerbit unik untuk opsi dropdown filter
        // 6. Return view 'home' dengan data buku dan list penerbit
    $search = $request->input('search');
    $penerbit = $request->input('penerbit');
    $status = $request->input('status');
    $sort = $request->input('sort');

    $buku = Buku::query()
        // 1. Pencarian berdasarkan judul, penulis, atau penerbit
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('penulis', 'like', "%{$search}%")
                  ->orWhere('penerbit', 'like', "%{$search}%");
            });
        })
        // 2a. Filter penerbit
        ->when($penerbit, function ($query, $penerbit) {
            $query->where('penerbit', $penerbit);
        })
        // 2b. Filter ketersediaan stok
        ->when($status, function ($query, $status) {
            if ($status === 'tersedia') {
                $query->where('stok', '>', 0);
            } elseif ($status === 'habis') {
                $query->where('stok', '<=', 0);
            }
        });

    // 3. Pengurutan data
    switch ($sort) {
        case 'judul':
            $buku->orderBy('judul', 'asc');
            break;
        case 'tahun':
            $buku->orderBy('tahun_terbit', 'desc');
            break;
        case 'stok':
            $buku->orderBy('stok', 'desc');
            break;
        default:
            $buku->latest();
    }

    // 4. Paginasi 8 data + pertahankan query string
    $buku = $buku->paginate(8)->withQueryString();

    // 5. List penerbit unik untuk dropdown filter
    $listPenerbit = Buku::select('penerbit')
        ->whereNotNull('penerbit')
        ->distinct()
        ->orderBy('penerbit')
        ->pluck('penerbit');

    // 6. Return view
    return view('home', compact('buku', 'listPenerbit'));

        $buku = Buku::paginate(8);
        $listPenerbit = collect();

        return view('home', compact('buku', 'listPenerbit'));
    }

    /**
     * Menampilkan halaman detail informasi sebuah buku untuk publik/mahasiswa.
     */
    public function show(Buku $buku)
    {
        // TODO 3: Kembalikan view 'home_show' membawa data $buku
        return view('home_show', compact('buku'));
    }
}
