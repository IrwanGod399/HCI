<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ThreadController;
use App\Http\Controllers\RssFeedController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ThreadVoteController;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
// Route::get('/', [ThreadController::class, 'index'])->middleware('auth')->name('home');
// Route::get('/home', [ThreadController::class, 'index'])->middleware('auth')->name('home');
// Route::get('/question', [ThreadController::class, 'create'])->name('question');
// Route::post('/question', [ThreadController::class, 'store'])->name('question');
// Route::get('/threads/load', [ThreadController::class, 'loadMore'])->name('threads.load');
// Route::get('/threads/{id}', [ThreadController::class, 'show'])->name('threads.show');
// Route::get('/profile', [ProfileController::class, 'list'])->middleware('auth')->name('profile.list');
// Route::get('/profile/update-photo', [ProfileController::class, 'showAvatar'])->middleware('auth')->name('profile.showProfile');
// Route::get('/profile/switch-account', [ProfileController::class, 'switchaccount'])->middleware('auth')->name('profile.switchaccount');
// Route::post('/profile/update-photo', [ProfileController::class, 'updateAvatar'])->name('profile.updatePhoto');
// Route::get('/profile/delete', [ProfileController::class, 'delete'])->middleware('auth')->name('profile.delete');
// Route::get('thread/{id}', [CommentController::class, 'show'])->name('comments.show');
// Route::post('thread/{id}', [CommentController::class, 'store'])->name('comments.store');
// Route::post('/threads/{thread}/vote', [ThreadVoteController::class, 'vote'])->middleware('auth')->name('threads.vote');
// Route::post('update-username', [ProfileController::class, 'updateUsername'])->middleware('auth')->name('update.username');
// Route::get('update-username', [ProfileController::class, 'showUsername'])->middleware('auth')->name('show.username');

Route::middleware('auth')->group(function () {
    Route::get('/', [ThreadController::class, 'index'])->name('home');
    Route::get('/home', [ThreadController::class, 'index']);
    Route::get('/profile', [ProfileController::class, 'list'])->name('profile.list');
    Route::get('/profile/update-photo', [ProfileController::class, 'showAvatar'])->name('profile.showProfile');
    Route::post('/profile/update-photo', [ProfileController::class, 'updateAvatar'])->name('profile.updatePhoto');
    Route::get('/profile/switch-account', [ProfileController::class, 'switchaccount'])->name('profile.switchaccount');
    Route::get('/profile/delete', [ProfileController::class, 'delete'])->name('profile.delete');
    Route::get('/threads/search', [ThreadController::class, 'index'])->name('threads.search');
    
    Route::post('/threads/{thread}/vote', [ThreadVoteController::class, 'vote'])->name('threads.vote');
    
    Route::post('update-username', [ProfileController::class, 'updateUsername'])->name('update.username');
    Route::get('update-username', [ProfileController::class, 'showUsername'])->name('show.username');

    Route::get('/question', [ThreadController::class, 'create'])->name('question');
    Route::post('/question', [ThreadController::class, 'store'])->name('question');
    Route::get('/threads/load', [ThreadController::class, 'loadMore'])->name('threads.load');
    Route::get('/threads/{id}', [ThreadController::class, 'show'])->name('threads.show');

    Route::get('thread/{id}', [CommentController::class, 'show'])->name('comments.show');
    Route::post('thread/{id}', [CommentController::class, 'store'])->name('comments.store');
});

Route::get('/category', function () {
    return view('category');
});

Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
});

Route::get('/auth/google/callback', function () {
    $googleUser = Socialite::driver('google')->user();

    $user = User::firstOrCreate(
        ['email' => $googleUser->getEmail()],
        [
            'username' => explode('@', $googleUser->getEmail())[0],  // username dari bagian sebelum '@' email
            'password' => bcrypt(Str::random(24)),  // password random karena login lewat Google
        ]
    );

    Auth::login($user);

    return redirect('/home');
});

Route::get('/news', [RssFeedController::class, 'index']);

require __DIR__.'/auth.php';
