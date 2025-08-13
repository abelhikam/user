<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KontakController extends Controller
{
    // Menampilkan halaman kontak
    public function index()
    {
        return view('kontak.index');
    }

    // Contoh method untuk proses kirim pesan kontak (opsional)
    public function kirimPesan(Request $request)
    {
        // Validasi sederhana (bisa dikembangkan)
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'pesan' => 'required|string',
        ]);

        // Logika simpan data, kirim email, dsb bisa ditambahkan di sini
        // Contoh: Kirim email atau simpan ke database

        // Untuk demo, kita hanya redirect kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Pesan Anda telah terkirim!');
    }
}
