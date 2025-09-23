<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Admin\AdminLoginController;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\http\controllers\Admin\CommentController;
use App\http\Controllers\Admin\SettingController;
use App\Models\ForumMessage;
// routes/web.php
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\MessageReaction;

Route::middleware(['auth', 'forum.not_banned'])->group(function () {
    Route::get('/api/user', fn() => response()->json(auth()->user()));
    // ... heartbeat, online-count ...
    Route::prefix('forum')->group(function () {
        Route::get('/messages', [ForumController::class, 'getMessages']);
        Route::post('/messages', [ForumController::class, 'sendMessage']);
        Route::post('/polls', [ForumController::class, 'createPoll']);
        Route::post('/polls/{poll}/vote', [ForumController::class, 'votePoll']);
        Route::delete('/messages/{message}', [ForumController::class, 'deleteMessage']);

        Route::prefix('moderate')->group(function () {
            Route::post('/users/{user}/kick', [ForumController::class, 'kickUser']);
            Route::post('/users/{user}/ban', [ForumController::class, 'banUser']);
            Route::post('/users/{user}/unban', [ForumController::class, 'unbanUser']);
            Route::post('/toggle', [ForumController::class, 'toggleForum']);
        });
    });
});

Route::post('/forum/messages/{message}/react', function (ForumMessage $message, Request $req) {
    $user = Auth::user();

    $emoji = (string) $req->input('emoji');
    if ($emoji === '') {
        return response()->json(['status' => 'error', 'message' => 'Emoji wajib'], 422);
    }

    // toggle: ada → hapus, tidak ada → insert
    $existing = MessageReaction::where([
        'message_id' => $message->id,
        'user_id' => $user->id,
        'emoji' => $emoji,
    ])->first();

    if ($existing) {
        $existing->delete();
    } else {
        try {
            MessageReaction::create([
                'message_id' => $message->id,
                'user_id' => $user->id,
                'emoji' => $emoji,
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            // ignore duplicate jika double-click & ada unique index (message_id,user_id,emoji)
        }
    }

    // kirim ulang daftar mentah untuk re-render UI
    $reactions = MessageReaction::where('message_id', $message->id)
        ->get(['emoji', 'user_id']);

    return response()->json([
        'status' => 'success',
        'reactions' => $reactions,
    ]);
})->middleware('auth')->name('messages.react');

/*

|--------------------------------------------------------------------------
| Guest Routes (tanpa login)
|--------------------------------------------------------------------------
*/


Route::get('/', [HomeController::class, 'index'])->name('home');
// /layanan → render index dengan default panel
Route::get('/layanan', function () {
    return view('index', ['selected' => 'foto_udara_lidar']);
})->name('layanan.index');

// /layanan/{kategori} → tetap render index, tapi aktifkan panel sesuai kategori
Route::get('/layanan/{kategori}', function (string $kategori) {
    $allowed = ['foto_udara_lidar', 'tematik', 'software_development', 'survey', 'training', 'data_software_provider'];
    abort_unless(in_array($kategori, $allowed, true), 404);
    return view('index', ['selected' => $kategori]);
})->name('layanan.show');


/*
|--------------------------------------------------------------------------
| Blog publik
|--------------------------------------------------------------------------
*/
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/list', [BlogController::class, 'list'])->name('list'); // halaman semua blog
    Route::get('/{slug}', [BlogController::class, 'show'])->name('show');

    // komentar hanya bisa oleh user login
    Route::post('/{post}/comment', [BlogController::class, 'storeComment'])
        ->middleware('auth')
        ->name('comment.store');
});


/*
|--------------------------------------------------------------------------
| Forum
|--------------------------------------------------------------------------
*/
// Semua route forum
Route::middleware('auth')->group(function () {
    Route::get('/api/user', function () {
        return response()->json(auth()->user());
    });
    // routes/web.php

    Route::post('/forum/online-heartbeat', function () {
        $key = 'forum:online:users';
        $list = Cache::get($key, []);
        $id = Auth::id() ?: request()->ip();           // identitas sederhana
        $list[$id] = now()->timestamp;                 // simpan timestamp
        Cache::put($key, $list, 120);                  // TTL cache 2 menit
        return response()->json(['ok' => true]);
    });

    Route::get('/forum/online-count', function () {
        $key = 'forum:online:users';
        $list = Cache::get($key, []);
        $now = now()->timestamp;
        // anggap online bila heartbeat < 60 detik
        $list = array_filter($list, fn($ts) => ($now - $ts) < 60);
        Cache::put($key, $list, 120);
        return response()->json(['count' => count($list)]);
    });

    Route::prefix('forum')->group(function () {
        Route::get('/messages', [ForumController::class, 'getMessages']);
        Route::post('/messages', [ForumController::class, 'sendMessage']);
        Route::post('/polls', [ForumController::class, 'createPoll']);
        Route::post('/polls/{poll}/vote', [ForumController::class, 'votePoll']);
        Route::delete('/messages/{message}', [ForumController::class, 'deleteMessage']);

        Route::prefix('moderate')->group(function () {
            Route::post('/users/{user}/kick', [ForumController::class, 'kickUser']);
            Route::post('/users/{user}/ban', [ForumController::class, 'banUser']);
            Route::post('/users/{user}/unban', [ForumController::class, 'unbanUser']);
            Route::post('/toggle', [ForumController::class, 'toggleForum']);
        });
    });
});
/*
|--------------------------------------------------------------------------
| Admin routes (login + role_id = 1)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    // login & logout
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

    // dashboard + manajemen user + manajemen blog
    Route::middleware(['auth', 'admin.check'])
        ->as('admin.')
        ->group(function () {
            Route::get('/dashboard', function () {
                return view('admin.dashboard');
            })->name('dashboard');

            // ✅ Semua route di bawah ini akan pakai prefix nama "admin."
            Route::resource('users', UserController::class);
            Route::resource('blog', AdminBlogController::class);
            Route::resource('forum', ForumController::class);
            Route::resource('comments', CommentController::class);
            Route::resource('settings', App\Http\Controllers\Admin\SettingController::class)->only(['index', 'update']);

        });
});

