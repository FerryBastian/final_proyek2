<?php

namespace App\Http\Controllers;

use App\Models\PrestasiNonAkademik; // Import model PrestasiAkademik
use Illuminate\Http\Request;

class PrestasiNonAkademikController extends Controller
{
    public function index()
    {
        $prestasiNon = PrestasiNonAkademik::all();
        return response()->json([
            'prestasiNon' => $prestasiNon,
        ]);
    }


    // Fungsi untuk menampilkan form tambah prestasi akademik
    public function create()
    {
        return view('pages.admin.guest.galeri.createNakam'); // Pastikan nama view sesuai dengan yang kamu buat
    }

    // Fungsi untuk menyimpan data prestasi akademik
    public function store(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'tanggal_pelaksanaan' => 'required|date',
            'kejuruan' => 'required|string|max:255',
            'tingkat' => 'required|string|max:255',
            'penyelenggara' => 'required|string|max:255',
        ]);

        // Simpan data ke database
        PrestasiNonAkademik::create($validatedData);

        // Redirect atau beri notifikasi sukses
        return redirect()->route('guest.prestasi.index')->with('success', 'Data prestasi akademik berhasil disimpan!');
    }

    
}
