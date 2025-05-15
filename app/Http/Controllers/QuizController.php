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

        $quiz = Quiz::create($request->only(['quiz_title', 'quiz_description', 'quiz_duration', 'show_answers', 'target_class']));

        foreach ($request->input('questions') as $questionData) {
            $options = [
                'A' => $questionData['options'][0],
                'B' => $questionData['options'][1],
                'C' => $questionData['options'][2],
                'D' => $questionData['options'][3],
            ];
            $quiz->questions()->create([
                'question' => $questionData['question'],
                'options' => $options,
                'answer' => $questionData['answer'],
            ]);
        }

        return redirect()->route('pages.guru.kuis.index')->with('success', 'Kuis berhasil dibuat!');
    }

    public function kerjakan($id)
    {
        $quiz = Quiz::with('questions')->findOrFail($id);

        return view('pages.siswa.kuis.kerjakan', compact('quiz'));
    }

    public function submit(Request $request, $quiz)
    {
        try {
            $quiz = Quiz::with('questions')->findOrFail($quiz);

            $request->validate([
                'answers' => 'required|array',
                'answers.*' => 'nullable|string|in:A,B,C,D'
            ]);

            $score = 0;
            $total = $quiz->questions->count();

            foreach ($quiz->questions as $question) {
                if (
                    isset($request->answers[$question->id]) &&
                    $request->answers[$question->id] === $question->answer
                ) {
                    $score++;
                }
            }

            return view('pages.siswa.kuis.hasil', [
                'quiz' => $quiz,
                'score' => $score,
                'total' => $total,
                'answers' => $request->answers  
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses kuis: ' . $e->getMessage());
        }
    }
}