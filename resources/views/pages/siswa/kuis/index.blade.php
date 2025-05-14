@extends('layouts.main')
@section('title', 'List Kuis untuk Siswa')

@section('content')


<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Kuis</th>
                <th>Durasi (menit)</th>
                <th>Jumlah Soal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($quizList as $index => $quiz)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $quiz->quiz_title }}</td>
                <td>{{ $quiz->quiz_duration }}</td>
                <td>{{ $quiz->questions_count }}</td>
                <td>
                    <a href="#" class="btn btn-sm btn-success">Kerjakan</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Belum ada kuis tersedia</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection