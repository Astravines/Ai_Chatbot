<?php

// use App\Ai\Agents\StudyAssistant;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'AuthCheck'])->name('home');
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');

// Route::middleware('auth')->get('/test', function () {
//     $response = (new StudyAssistant)
//         ->prompt('tell me about you');
//     return (string) $response;
// });

Route::middleware('auth')->group(function () {
    Route::prefix('chat')->group(function () {
        Route::get('/', [ChatController::class, 'index'])->name('chat.index');
        Route::get('/list', [ChatController::class, 'chatList'])->name('chat.list');
        Route::post('/message', [ChatController::class, 'chatStore'])->name('chat.message');
        Route::get('/message/{id}', [ChatController::class, 'chatDetailPage'])->name('chat.detail_page');
    });
    Route::get('api/chat/message/{id}', [ChatController::class, 'chatDetail'])->name('chat.detail');
});
