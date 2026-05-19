<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CategoriesController;
use App\Http\Controllers\API\BooksController;
use App\Http\Controllers\API\BorrowingsController;
use App\Http\Controllers\API\ReportController;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
});

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/categories', [CategoriesController::class, 'index']);
    Route::post('/categories', [CategoriesController::class, 'store']);

    Route::get('/books', [BooksController::class, 'index']);
    Route::get('/books/{bookId}', [BooksController::class, 'show']);
    Route::post('/books', [BooksController::class, 'store']);
    Route::put('/books/{bookId}', [BooksController::class, 'update']);
    Route::delete('/books/{bookId}', [BooksController::class, 'destroy']);

    Route::get('/borrowings', [BorrowingsController::class, 'index']);
    Route::post('/borrowings', [BorrowingsController::class, 'store']);
    Route::put('/borrowings/{id}/return', [BorrowingsController::class, 'returnBook']);

    Route::get('/reports/borrowed-books', [ReportController::class, 'borrowedbooks']);
    Route::get('/reports/top-books', [ReportController::class, 'topBooks']);
});