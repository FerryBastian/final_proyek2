<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{

    // Menampilkan semua berita dalam format JSON
    public function index()
    {
        $news = News::all(); // Mengambil semua berita dari database
        return response()->json($news); // Mengembalikan data dalam format JSON
    }

    // Menampilkan form create
    public function create()
    {
        return view('createNews'); // Buat view createNews.blade.php
    }

    // Menyimpan data berita
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'file' => 'nullable|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip|max:5120',
            'date' => 'required|date',
        ]);

        // Upload foto
        $photoPath = $request->file('photo')->store('public/news');

        // Upload file jika ada
        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('public/files');
        }

        // Simpan data ke database
        News::create([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'photo' => $photoPath,
            'file' => $filePath,
        ]);

        return redirect('/guest/home')->with('success', 'Berita berhasil ditambahkan!');
    }
}
