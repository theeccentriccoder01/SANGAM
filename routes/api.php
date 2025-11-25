<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Recent activity for a user
Route::get('/users/{user}/activity', [UserProfileController::class, 'activity'])
    ->name('users.activity');

// Protected API routes for authenticated users
Route::middleware(['auth:sanctum'])->group(function () {
    // Post routes
    Route::get('/posts', [PostController::class, 'index'])->name('api.posts.index');
    Route::post('/posts', [PostController::class, 'store'])->name('api.posts.store');
    Route::post('/posts/{post}/like', [PostController::class, 'toggleLike'])->name('api.posts.like');
    Route::post('/posts/{post}/comment', [PostController::class, 'addComment'])->name('api.posts.comment');
    Route::post('/posts/{post}/share', [PostController::class, 'sharePost'])->name('api.posts.share');
    Route::get('/posts/{post}/comments', [PostController::class, 'getComments'])->name('api.posts.comments');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('api.posts.destroy');
});

// People suggestions for chat (people you might know)
Route::middleware(['auth:sanctum'])->get('/people/suggestions', [\App\Http\Controllers\PeopleSuggestionController::class, 'suggestions'])->name('api.people.suggestions');
