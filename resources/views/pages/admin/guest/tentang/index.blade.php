@extends('layouts.main')
@section('title', 'List Admin')

@section('content')
<section class="container mx-auto px-4 py-8">
  <h1 class="text-2xl font-bold mb-6">Daftar Konten About</h1>

  <a href="{{ route('tentang.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mb-4 inline-block">+ Tambah Konten</a>

  <div class="bg-white shadow rounded-lg overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-100">
        <tr>
          <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">No</th>
          <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Deskripsi</th>
          <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Aksi</th>
        </tr>
      </thead>
      {{-- <tbody class="divide-y divide-gray-200">
        @forelse ($abouts as $index => $about)
        <tr>
          <td class="px-6 py-4 text-sm text-gray-900">{{ $index + 1 }}</td>
          <td class="px-6 py-4 text-sm text-gray-700">{!! Str::limit($about->deskripsi, 100) !!}</td>
          <td class="px-6 py-4 space-x-2">
            <a href="{{ route('about.show', $about->id) }}" class="text-blue-600 hover:underline text-sm">Lihat</a>
            <a href="{{ route('about.edit', $about->id) }}" class="text-yellow-600 hover:underline text-sm">Edit</a>
            <form action="{{ route('about.destroy', $about->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="text-red-600 hover:underline text-sm">Hapus</button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="3" class="px-6 py-4 text-center text-gray-500">Belum ada data.</td>
        </tr>
        @endforelse
      </tbody> --}}
    </table>
  </div>
</section>
@endsection

@push('script')
{{-- Bisa ditambahkan script JS kalau dibutuhkan --}}
@endpush
