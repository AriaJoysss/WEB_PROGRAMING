<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ArtikelController extends Controller
{
    // Daftar artikel
    public function index(Request $request)
    {
        $path = storage_path('app/data/artikel.json');
        $artikel = File::exists($path) ? json_decode(File::get($path), true) ?? [] : [];

        if ($request->has('keyword') && $request->keyword != '') {
            $keyword = strtolower($request->keyword);
            $artikel = array_filter($artikel, function($a) use ($keyword) {
                return strpos(strtolower($a['judul']), $keyword) !== false
                    || strpos(strtolower($a['kategori']), $keyword) !== false;
            });
        }

        return view('home', ['artikel' => $artikel]);
    }

    // Halaman tambah
    public function create()
    {
        return view('tambah');
    }

    // Simpan artikel baru
    public function store(Request $request)
    {
        $path = storage_path('app/data/artikel.json');
        $data = File::exists($path) ? json_decode(File::get($path), true) ?? [] : [];

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $gambarPath = $file->store('images', 'public');
        }

        $data[] = [
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tanggal' => date('Y-m-d'),
            'kategori' => $request->kategori,
            'gambar' => $gambarPath
        ];

        File::put($path, json_encode($data, JSON_PRETTY_PRINT));

        return redirect('/indo_techno')->with('success', 'Artikel berhasil ditambahkan!');
    }


    // Halaman edit
    public function edit($id)
    {
        $path = storage_path('app/data/artikel.json');
        $artikel = json_decode(File::get($path), true) ?? [];

        if (!isset($artikel[$id])) {
            return redirect('indo_techno')->with('error', 'Artikel tidak ditemukan!');
        }

        return view('edit', ['artikel' => $artikel[$id], 'id' => $id]);
    }

    // Update artikel
    public function update(Request $request, $id)
    {
        $path = storage_path('app/data/artikel.json');
        $data = File::exists($path) ? json_decode(File::get($path), true) ?? [] : [];

        if (!isset($data[$id])) {
            return redirect('indo_techno')->with('error', 'Artikel tidak ditemukan!');
    }

    // **Cek apakah upload gambar baru**
    $gambarPath = $data[$id]['gambar'] ?? null;
    if ($request->hasFile('gambar')) {
        $file = $request->file('gambar');
        $gambarPath = $file->store('images', 'public'); // Simpan ke storage/app/public/images
    }

    // Update data artikel
    $data[$id] = [
        'judul' => $request->judul,
        'isi' => $request->isi,
        'kategori' => $request->kategori,
        'tanggal' => $data[$id]['tanggal'], // Tanggal tetap
        'gambar' => $gambarPath // Path gambar yang baru / lama
    ];

    File::put($path, json_encode($data, JSON_PRETTY_PRINT));

    return redirect('/indo_techno')->with('success', 'Artikel berhasil diupdate!');
}


    // Hapus artikel
    public function destroy($id)
    {
        $path = storage_path('app/data/artikel.json');
        $data = json_decode(File::get($path), true) ?? [];

        if (isset($data[$id])) {
            array_splice($data, $id, 1);
            File::put($path, json_encode($data, JSON_PRETTY_PRINT));
            return redirect('indo_techno')->with('success', 'Artikel berhasil dihapus!');
        }

        return redirect('indo_techno')->with('error', 'Artikel tidak ditemukan!');
    }

    // Detail artikel
    public function show($id)
    {
        $path = storage_path('app/data/artikel.json');
        $artikel = json_decode(File::get($path), true) ?? [];

        if (!isset($artikel[$id])) {
            return redirect('indo_techno')->with('error', 'Artikel tidak ditemukan!');
        }

        return view('detail', ['artikel' => $artikel[$id]]);
    }
}
