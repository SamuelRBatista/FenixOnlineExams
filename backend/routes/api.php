<?php

use App\Http\Controllers\ExamController;
use App\Http\Controllers\AttemptController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/exams', [ExamController::class, 'index']);
Route::post('/exams', [ExamController::class, 'store']);
Route::get('/exams/{exam}', [ExamController::class, 'show']);
Route::put('/exams/{exam}', [ExamController::class, 'update']);
Route::delete('/exams/{exam}', [ExamController::class, 'destroy']);

Route::get('/exams/{exam}/dashboard', [ExamController::class, 'dashboard']);
Route::post('/exams/{exam}/attempts', [AttemptController::class, 'store']);
Route::get('/exams/{exam}/attempts/{attempt}', [AttemptController::class, 'show']);

Route::get('/health', function (Request $request) {
    return response()->json(['status' => 'ok']);
});
