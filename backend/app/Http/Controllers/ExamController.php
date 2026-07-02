<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question;
use App\Models\Option;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class ExamController extends Controller
{
    public function index(): JsonResponse
    {
        $exams = Cache::remember('exams', 60, function () {
            return Exam::with('questions.options')->get();
        });

        return response()->json($exams);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'questions' => 'required|array|min:1',
            'questions.*.text' => 'required|string',
            'questions.*.points' => 'nullable|integer|min:1',
            'questions.*.options' => 'required|array|min:2',
            'questions.*.options.*.text' => 'required|string',
            'questions.*.options.*.is_correct' => 'required|boolean',
        ]);

        foreach ($data['questions'] as $questionIndex => $questionData) {
            $correctCount = collect($questionData['options'])->where('is_correct', true)->count();
            if ($correctCount !== 1) {
                return response()->json([
                    'message' => "A questão #{ $questionIndex + 1 } deve possuir exatamente uma alternativa correta"
                ], 422);
            }
        }

        $exam = Exam::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
        ]);

        foreach ($data['questions'] as $questionData) {
            $question = $exam->questions()->create([
                'text' => $questionData['text'],
                'points' => $questionData['points'] ?? 1,
            ]);

            foreach ($questionData['options'] as $optionData) {
                $question->options()->create([
                    'text' => $optionData['text'],
                    'is_correct' => $optionData['is_correct'],
                ]);
            }
        }

        Cache::forget('exams');

        return response()->json($exam->load('questions.options'), 201);
    }

    public function show(Exam $exam): JsonResponse
    {
        $exam->load(['questions.options']);
        return response()->json($exam);
    }

    public function update(Request $request, Exam $exam): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $exam->update($data);
        Cache::forget('exams');

        return response()->json($exam);
    }

    public function destroy(Exam $exam): JsonResponse
    {
        $exam->delete();
        Cache::forget('exams');

        return response()->json([], 204);
    }

    public function dashboard(Exam $exam): JsonResponse
    {
        $attempts = $exam->attempts()->get();

        $average = $attempts->avg('percentage') ?? 0;
        $best = $attempts->max('score') ?? 0;
        $worst = $attempts->min('score') ?? 0;
        $ranking = $attempts->sortByDesc('score')->values();

        return response()->json([
            'average_percentage' => round($average, 2),
            'best_score' => $best,
            'worst_score' => $worst,
            'ranking' => $ranking,
        ]);
    }
}
