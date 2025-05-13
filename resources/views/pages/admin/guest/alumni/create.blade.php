@extends('layouts.main')
@section('title', 'Form Alumni')

@section('content')
<div class="w-full max-w-xl mx-auto bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-bold mb-6">Form Alumni</h2>

    <form action="#" method="POST" enctype="multipart/form-data">
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nama</label>
            <input type="text" name="nama"
                   class="w-full border border-gray-300 rounded px-3 py-2" placeholder="Nama Alumni">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Angkatan</label>
            <input type="number" name="angkatan"
                   class="w-full border border-gray-300 rounded px-3 py-2" placeholder="2024">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Keterangan</label>
            <textarea name="keterangan" rows="4"
                      class="w-full border border-gray-300 rounded px-3 py-2"
                      placeholder="Keterangan alumni..."></textarea>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Foto</label>
            <input type="file" name="foto"
                   class="w-full border border-gray-300 rounded px-3 py-2">
        </div>

        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded">
            Simpan
        </button>
    </form>
</div>
@endsection
