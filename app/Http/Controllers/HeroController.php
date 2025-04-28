<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use Illuminate\Http\Request;

class HeroController extends Controller
{

    // app/Http/Controllers/HeroController.php
    public function index()
    {
        $heroes = Hero::all();  // Ambil semua data sambutan
        return response()->json($heroes);  // Kembalikan data dalam format JSON
        
    }

    // Menampilkan form create
    public function create()
    {
        return view('pages.admin.guest.home.createHero'); // Buat view createHero.blade.php
    }

    // Menyimpan data sambutan
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'message' => 'required|string|max:1000',
            'headmaster_name' => 'required|string|max:255',
        ]);

        // Upload foto
        $photoPath = $request->file('photo')->store('public/heroes');

        // Simpan data ke database
        Hero::create([
            'headmaster_name' => $request->headmaster_name,
            'message' => $request->message,
            'photo' => $photoPath,
        ]);
        return redirect('/guest/home')->with('success', 'Aktivitas berhasil ditambahkan!');

    }
}
