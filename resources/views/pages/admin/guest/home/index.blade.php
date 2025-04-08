@extends('layouts.main')
@section('title', 'Daftar Sambutan Kepala Sekolah')

@section('content')
<div class="container mx-auto py-12 px-6">
    <div class="bg-white shadow-lg rounded-lg p-8 w-full">
        <div class="flex justify-between items-center mb-6">
            <!-- Flex container untuk judul dan tombol -->
            <h2 class="text-3xl font-extrabold text-gray-800">Daftar Sambutan Kepala Sekolah</h2>
            <!-- Tombol Tambah Sambutan di pojok kanan atas -->
            <a href="{{ route('home.createHero') }}"
                class="bg-blue-600 text-white font-semibold px-6 py-3 rounded-lg shadow-md hover:bg-blue-700 transition duration-300">
                Create
            </a>
        </div>

        <!-- Tabel Daftar Sambutan Kepala Sekolah -->
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-gray-600">Foto</th>
                        <th class="px-6 py-3 text-left text-gray-600">Sambutan</th>
                        <th class="px-6 py-3 text-left text-gray-600">Nama Kepala Sekolah</th>
                        <th class="px-6 py-3 text-left text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($heroes as $hero)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <img src="{{ asset(str_replace('public/', 'storage/', $hero->photo)) }}"
                                alt="Foto Kepala Sekolah" class="w-16 h-16 object-cover rounded-full">
                        </td>
                        <td class="px-6 py-4">{{ $hero->message }}</td>
                        <td class="px-6 py-4">{{ $hero->headmaster_name }}</td>
                        <td class="px-6 py-4">
                            <a href="#" class="text-blue-600 hover:text-blue-800">Edit</a> |
                            <a href="#" class="text-red-600 hover:text-red-800">Hapus</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>
<div class="container mx-auto py-12 px-6">
    <div class="bg-white shadow-lg rounded-lg p-8 w-full">
        <div class="flex justify-between items-center mb-6">
            <!-- Flex container untuk judul dan tombol -->
            <h2 class="text-3xl font-extrabold text-gray-800">Daftar Berita</h2>
            <!-- Tombol Tambah Sambutan di pojok kanan atas -->
            <a href="{{ route('home.createNews') }}"
                class="bg-blue-600 text-white font-semibold px-6 py-3 rounded-lg shadow-md hover:bg-blue-700 transition duration-300">
                Tambah Berita
            </a>

        </div>


        <!-- Tabel Daftar Berita -->
        <div class="overflow-x-auto mt-8">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-gray-600">Foto</th>
                        <th class="px-6 py-3 text-left text-gray-600">Judul</th>
                        <th class="px-6 py-3 text-left text-gray-600">Tanggal</th>
                        <th class="px-6 py-3 text-left text-gray-600">Deskripsi</th>
                        <th class="px-6 py-3 text-left text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($news as $item)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <img src="{{ asset(str_replace('public/', 'storage/', $item->photo)) }}" alt="Foto Berita"
                                class="w-16 h-16 object-cover rounded-full">
                        </td>
                        <td class="px-6 py-4">{{ $item->title }}</td>
                        <td class="px-6 py-4">{{ $item->date }}</td>
                        <td class="px-6 py-4">{{ Str::limit($item->description, 50) }}</td>
                        <td class="px-6 py-4">
                            <a href="" class="text-blue-600 hover:text-blue-800">Edit</a> |
                            <form action="" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


    </div>
</div>

<div class="container mx-auto py-12 px-6">
    <div class="bg-white shadow-lg rounded-lg p-8 w-full">
        <div class="flex justify-between items-center mb-6">
            <!-- Flex container untuk judul dan tombol -->
            <h2 class="text-3xl font-extrabold text-gray-800">Kegiatan Civitas Akademik</h2>
            <!-- Tombol Tambah Sambutan di pojok kanan atas -->
            <a href=""
                class="bg-blue-600 text-white font-semibold px-6 py-3 rounded-lg shadow-md hover:bg-blue-700 transition duration-300">
                Tambah Berita
            </a>

        </div>


        <!-- Tabel Daftar Berita -->
        <div class="overflow-x-auto mt-8">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-gray-600">Foto</th>
                        <th class="px-6 py-3 text-left text-gray-600">Judul</th>
                        <th class="px-6 py-3 text-left text-gray-600">Tanggal</th>
                        <th class="px-6 py-3 text-left text-gray-600">Deskripsi</th>
                        <th class="px-6 py-3 text-left text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <img src="" alt="Foto Berita" class="w-16 h-16 object-cover rounded-full">
                        </td>
                        <td class="px-6 py-4"></td>
                        <td class="px-6 py-4"></td>
                        <td class="px-6 py-4"></td>
                        <td class="px-6 py-4"></td>
                    </tr>
                </tbody>
            </table>
        </div>


    </div>
</div>


@endsection