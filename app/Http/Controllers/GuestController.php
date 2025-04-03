<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hero; // Pastikan model Hero digunakan
use App\Models\News; // Model News



class GuestController extends Controller
{
    public function home()
{
    $heroes = Hero::all(); // Mengambil semua data dari tabel heroes
    $news = News::all(); // Mengambil semua data dari tabel heroes
    return view('pages.admin.guest.home.index', compact('heroes', 'news'));
}

    public function tentang()
    {
        // Anda dapat mengganti dengan tampilan yang sesuai
        return view('pages.admin.guest.tentang.index');
    }
    public function fasilitas()
    {
        // Anda dapat mengganti dengan tampilan yang sesuai
        return view('pages.admin.guest.fasilitas.index');
    }
    public function galeri()
    {
        // Anda dapat mengganti dengan tampilan yang sesuai
        return view('pages.admin.guest.galeri.index');
    }
    public function contact()
    {
        // Anda dapat mengganti dengan tampilan yang sesuai
        return view('pages.admin.guest.contact.index');
    }
    public function alumni()
    {
        // Anda dapat mengganti dengan tampilan yang sesuai
        return view('pages.admin.guest.alumni.index');
    }


}

