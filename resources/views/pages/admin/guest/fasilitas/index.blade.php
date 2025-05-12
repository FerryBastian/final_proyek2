@extends('layouts.main')
@section('title', 'List Fasilitas')

@section('content')
<div class="w-full bg-white py-10 px-6">
    {{-- Header --}}
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-2xl font-bold">Daftar Fasilitas</h2>
        <a href="{{ route('fasilitas.create') }}" class="bg-green-500 hover:bg-green-600 text-white font-semibold px-4 py-2 rounded">
            Tambah Fasilitas
        </a>
    </div>


    {{-- List Fasilitas dalam Bentuk Tabel --}}
    <div class="overflow-x-auto mt-8">
        <table class="min-w-full table-auto border-separate border-spacing-0 border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-600 border-b border-gray-300">Nama Fasilitas</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-600 border-b border-gray-300">Deskripsi</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-600 border-b border-gray-300">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Item Fasilitas --}}
                <tr class="border-b border-gray-300 hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm">Lapangan Volly</td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        Lapangan Voli fasilitas olahraga yang digunakan untuk kegiatan ekstrakurikuler dan pembelajaran pendidikan.
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-4">
                            <a href="#" class="text-blue-500 text-sm font-medium hover:underline">Edit</a>
                            <form method="POST" action="#">
                                {{-- @csrf @method('DELETE') --}}
                                <button type="submit" class="text-red-500 text-sm font-medium hover:underline">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>

                {{-- Fasilitas lainnya --}}
                <tr class="border-b border-gray-300 hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm">Perpustakaan</td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        Fasilitas perpustakaan tersedia dengan koleksi buku, perpustakaan jadi ketika siswa/siswi ingin membaca buku, perpustakaan SMAN Pariwisata menyediakan.
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-4">
                            <a href="#" class="text-blue-500 text-sm font-medium hover:underline">Edit</a>
                            <form method="POST" action="#">
                                {{-- @csrf @method('DELETE') --}}
                                <button type="submit" class="text-red-500 text-sm font-medium hover:underline">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>
</div>
@endsection

@push('script')

@endpush
