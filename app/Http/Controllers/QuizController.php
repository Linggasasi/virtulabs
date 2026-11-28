<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizResult;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(Request $request): View
    {
        $quizzes = Quiz::query()
            ->with('laboratory:id,name,slug')
            ->withCount('questions')
            ->orderBy('laboratory_id')
            ->orderBy('id')
            ->get();

        $userBestScores = collect();
        if ($request->user()) {
            $userBestScores = QuizResult::query()
                ->where('user_id', $request->user()->id)
                ->selectRaw('quiz_id, MAX(score) as best_score, COUNT(*) as attempts')
                ->groupBy('quiz_id')
                ->get()
                ->keyBy('quiz_id');
        }

        return view('quizzes.index', [
            'quizzes' => $quizzes,
            'userBestScores' => $userBestScores,
        ]);
    }

    public function show(Quiz $quiz): View
    {
        $quiz->load([
            'laboratory:id,name,slug',
            'questions' => fn ($query) => $query->orderBy('id'),
        ]);

        return view('quizzes.show', [
            'quiz' => $quiz,
            'review' => null,
        ]);
    }

    public function submit(Request $request, Quiz $quiz): View
    {
        $quiz->load([
            'laboratory:id,name,slug',
            'questions' => fn ($query) => $query->orderBy('id'),
        ]);

        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['required', 'in:a,b,c,d,A,B,C,D'],
        ]);

        $submitted = $validated['answers'];
        $total = $quiz->questions->count();
        $correctCount = 0;
        $details = [];

        foreach ($quiz->questions as $question) {
            $chosen = strtolower((string) ($submitted[$question->id] ?? ''));
            $expected = strtolower((string) $question->correct_answer);
            $isCorrect = $chosen !== '' && $chosen === $expected;

            if ($isCorrect) {
                $correctCount++;
            }

            $details[$question->id] = [
                'chosen' => $chosen,
                'expected' => $expected,
                'is_correct' => $isCorrect,
            ];
        }

        $score = $total > 0 ? round(($correctCount / $total) * 100, 2) : 0.0;

        $savedToAccount = false;
        if ($request->user()) {
            QuizResult::query()->create([
                'user_id' => $request->user()->id,
                'quiz_id' => $quiz->id,
                'score' => $score,
            ]);
            $savedToAccount = true;
        }

        return view('quizzes.show', [
            'quiz' => $quiz,
            'review' => [
                'score' => $score,
                'correct_count' => $correctCount,
                'total' => $total,
                'saved_to_account' => $savedToAccount,
                'details' => $details,
            ],
        ]);
    }
}
