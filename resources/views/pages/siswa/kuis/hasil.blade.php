@extends('layouts.main')
@section('title', 'Hasil Kuis: {{ $quiz->quiz_title }}')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4>Hasil Kuis: {{ $quiz->quiz_title }}</h4>
            <p>Skor Anda: {{ $score }}/{{ $total }}</p>
        </div>
        <div class="card-body">
            @foreach ($quiz->questions as $index => $question)
                <div class="mb-4">
                    <h5>Soal {{ $index + 1 }}: {{ $question->question }}</h5>
                    <p><strong>Jawaban Anda:</strong> {{ $answers[$question->id] ?? '-' }}</p>
                    <p><strong>Kunci Jawaban:</strong> {{ $question->answer }}</p>
                    <p><strong>Status:</strong> {{ isset($answers[$question->id]) && $answers[$question->id] === $question->answer ? 'Benar' : 'Salah' }}</p>
                </div>
            @endforeach
            <a href="{{ route('siswa.quiz') }}" class="btn btn-primary">Kembali ke Daftar Kuis</a>
        </div>
    </div>
</div>
@endsection