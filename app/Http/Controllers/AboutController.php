<?php

// app/Http/Controllers/AboutController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\About;

class AboutController extends Controller
{
    // Untuk form Blade
    public function index()
    {
        $about = About::latest()->first();
        return view('about.index', compact('about'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'deskripsi' => 'required|string',
        ]);

        About::create([
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->back()->with('success', 'Deskripsi berhasil disimpan!');
    }

    // Untuk React
    public function apiGet()
    {
        $about = About::latest()->first();
        return response()->json($about);
    }
    public function list()
{
    $abouts = About::latest()->get();
    return view('about.list', compact('abouts'));
}

}
