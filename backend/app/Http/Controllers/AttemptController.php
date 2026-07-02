<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AttemptController extends Controller
{
    public function store(Request $request, Exam $exam): JsonResponse
    {
        $data = $request->validate([
            'student_name' => 'required|string|max:255',
            'student_email' => 'required|email|max:255',
            'answers' => 'required|array|min:1',
            'answers.*.question_id' => 'required|integer|exists:questions,id',
            'answers.*.option_id' => 'required|integer|exists:options,id',
        ]);

        if ($exam->attempts()->where('student_email', $data['student_email'])->exists()) {
            return response()->json(['message' => 'Aluno já realizou esta prova'], 422);
        }

        $questions = $exam->questions()->with('options')->get()->keyBy('id');
        $score = 0;
        $totalPoints = 0;
        $answersPayload = [];

        foreach ($questions as $question) {
            $totalPoints += $question->points;
        }

        foreach ($data['answers'] as $answer) {
            $question = $questions->get($answer['question_id']);
            if (! $question) {
                continue;
            }

            $option = $question->options->firstWhere('id', $answer['option_id']);
            if (! $option) {
                continue;
            }

            $isCorrect = $option->is_correct;
            if ($isCorrect) {
                $score += $question->points;
            }

            $answersPayload[] = [
                'question_id' => $question->id,
                'option_id' => $option->id,
                'is_correct' => $isCorrect,
            ];
        }

        $percentage = $totalPoints > 0 ? round(($score / $totalPoints) * 100, 2) : 0;

        $attempt = DB::transaction(function () use ($exam, $data, $score, $percentage, $answersPayload) {
            $attempt = $exam->attempts()->create([
                'student_name' => $data['student_name'],
                'student_email' => $data['student_email'],
                'score' => $score,
                'percentage' => $percentage,
            ]);

            foreach ($answersPayload as $answerPayload) {
                $attempt->answers()->create($answerPayload);
            }

            return $attempt;
        });

        return response()->json([ 'attempt' => $attempt->load('answers.question.options') ], 201);
    }

    public function show(Exam $exam, Attempt $attempt): JsonResponse
    {
        if ($attempt->exam_id !== $exam->id) {
            return response()->json(['message' => 'Attempt não pertence a esta prova'], 404);
        }

        return response()->json($attempt->load('answers.question.options'));
    }
}
