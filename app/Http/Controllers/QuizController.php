<?php

// app/Http/Controllers/QuizController.php
namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Http\Request;
use App\Models\Kelas;


class QuizController extends Controller
{
    public function index()
    {
        $quizList = Quiz::withCount('questions')->get(); // Ambil semua kuis dan hitung jumlah soal
        return view('pages.guru.kuis.index', compact('quizList'));
    }

    public function create()
    {
        $kelasList = Kelas::all(); // Ambil semua data kelas
        return view('pages.guru.kuis.create', compact('kelasList'));
    }

    public function siswa()
    {
        $user = auth()->user();

        // Cek apakah user punya relasi siswa dan kelas_id
        if ($user->siswa && $user->siswa->kelas_id) {
            $kelasId = $user->siswa->kelas_id;

            $quizList = Quiz::withCount('questions')
                ->where('target_class', $kelasId)
                ->get();

            return view('pages.siswa.kuis.index', compact('quizList'));
        }

        // Jika tidak ditemukan kelas_id, arahkan kembali atau tampilkan pesan error
        return redirect()->back()->with('error', 'Kelas siswa tidak ditemukan.');
    }


    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'quiz_title' => 'required|string|max:255',
            'quiz_description' => 'required|string',
            'quiz_duration' => 'required|integer',
            'target_class' => 'required|string',
            'questions' => 'required|array|min:1',
            'questions.*.question' => 'required|string',
            'questions.*.options' => 'required|array|min:4',
            'questions.*.answer' => 'required|string|in:A,B,C,D',
        ]);

        // Menyimpan data kuis
        $quiz = Quiz::create($request->only(['quiz_title', 'quiz_description', 'quiz_duration', 'show_answers', 'target_class']));

        // Menyimpan soal-soal
        foreach ($request->input('questions') as $questionData) {
            $quiz->questions()->create([
                'question' => $questionData['question'],
                'options' => $questionData['options'],
                'answer' => $questionData['answer'],
            ]);
        }

        return redirect()->route('pages.siswa.kuis.index')->with('success', 'Kuis berhasil dibuat!');
    }
}