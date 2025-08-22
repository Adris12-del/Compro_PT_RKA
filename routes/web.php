<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ForumController;

Route::get('/show', function () {
    return view('sections.show');
});

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('index');
});
Route::get('/layanan/{kategori}', function ($kategori) {
    if (view()->exists("layanan.$kategori")) {
        return view("layanan.$kategori")->render();
    }
    abort(404);
})->name('layanan.show');
Route::prefix('forum')->group(function () {
    Route::get('/', [ForumController::class, 'index'])->name('forum.index');
    Route::get('/{slug}', [ForumController::class, 'showTopic'])->name('forum.show');
    Route::post('/topic', [ForumController::class, 'storeTopic'])->middleware('auth');
    Route::post('/{id}/reply', [ForumController::class, 'storeReply'])->middleware('auth');
});



