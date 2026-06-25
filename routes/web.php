<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GameController::class, 'index'])->name('game.index');
Route::get('/login', [GameController::class, 'loginPage'])->name('login');
Route::get('/register', [GameController::class, 'registerPage'])->name('register');
Route::post('/register', [GameController::class, 'register'])->name('game.register');
Route::post('/login', [GameController::class, 'login'])->name('game.login');
Route::post('/logout', [GameController::class, 'logout'])->name('game.logout');

Route::middleware('auth')->group(function () {
    Route::get('/menu', [GameController::class, 'menu'])->name('game.menu');
    Route::get('/gameplay', [GameController::class, 'gameplay'])->name('game.gameplay');
    Route::get('/statistics', [GameController::class, 'statistics'])->name('game.statistics');
    Route::get('/leaderboard', [GameController::class, 'leaderboardPage'])->name('game.leaderboard');
    Route::get('/ending', [GameController::class, 'ending'])->name('game.ending');
    Route::get('/game/state', [GameController::class, 'state'])->name('game.state');
    Route::post('/game/start', [GameController::class, 'start'])->name('game.start');
    Route::post('/game/action/{activity}', [GameController::class, 'action'])->name('game.action');
    Route::post('/game/end-week', [GameController::class, 'endWeek'])->name('game.end-week');
    Route::post('/game/resolve-event', [GameController::class, 'resolveEvent'])->name('game.resolve-event');
});
