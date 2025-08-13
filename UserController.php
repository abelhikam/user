<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    // Halaman beranda
    public function index()
    {
        return view('user.index');
    }

    // Method pencarian
    public function search(Request $request)
    {
        $query = $request->input('query');

        // Contoh pencarian di database
        // $results = Dokumen::where('judul', 'like', "%{$query}%")->get();

        // Untuk demo, hanya mengirim query ke view
        return view('user.search_results', compact('query'));
    }

    // ===============================
    // HALAMAN PROGRAM (SUB MENU)
    // ===============================
    public function penunjangan()
    {
        return view('user.penunjangan');
    }

    public function penataan()
    {
        return view('user.penataan');
    }

    public function kerjasama()
    {
        return view('user.kerjasama');
    }

    public function administrasi()
    {
        return view('user.administrasi');
    }

    public function pemberdayaan()
    {
        return view('user.pemberdayaan');
    }

    // Halaman kontak (kalau ada di menu)
    public function kontak()
    {
        return view('user.kontak');
    }
}
