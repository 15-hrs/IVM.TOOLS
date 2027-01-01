<?php

use App\Http\Controllers\ActivationController;
use App\Http\Controllers\AdminActivationKeyController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminPostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JournalController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/activate', [ActivationController::class, 'show'])->name('activation.show');
    Route::post('/activate', [ActivationController::class, 'activate'])->middleware('throttle:5,1')->name('activation.store');
});

Route::middleware(['auth', 'activated'])->group(function () {
    Route::get('/', [JournalController::class, 'home'])->name('journal.home');
    Route::get('/thoughts', [JournalController::class, 'index'])->name('journal.index');
    Route::get('/thoughts/{post}', [JournalController::class, 'show'])->name('journal.show');
    Route::get('/about', [JournalController::class, 'about'])->name('journal.about');
    Route::get('/author', [JournalController::class, 'author'])->name('journal.author');
    Route::get('/contact', [JournalController::class, 'contact'])->name('journal.contact');
    Route::post('/contact', [JournalController::class, 'sendContact'])->middleware('throttle:5,1')->name('journal.contact.store');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'activated', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');

    Route::get('/posts', [AdminPostController::class, 'index'])->name('posts.index');
    Route::get('/posts/create', [AdminPostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [AdminPostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [AdminPostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [AdminPostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [AdminPostController::class, 'destroy'])->name('posts.destroy');

    Route::get('/categories-tags', [AdminController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.delete');
    Route::post('/tags', [AdminController::class, 'storeTag'])->name('tags.store');
    Route::delete('/tags/{tag}', [AdminController::class, 'deleteTag'])->name('tags.delete');

    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::patch('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');

    Route::get('/activation-keys', [AdminActivationKeyController::class, 'index'])->name('activation-keys.index');
    Route::post('/activation-keys', [AdminActivationKeyController::class, 'store'])->name('activation-keys.store');
    Route::patch('/activation-keys/{activationKey}/revoke', [AdminActivationKeyController::class, 'revoke'])->name('activation-keys.revoke');

    Route::get('/messages', [AdminController::class, 'messages'])->name('messages.index');
    Route::patch('/messages/{message}', [AdminController::class, 'updateMessage'])->name('messages.update');

    Route::get('/author', [AdminController::class, 'authorProfile'])->name('author.edit');
    Route::put('/author', [AdminController::class, 'updateAuthorProfile'])->name('author.update');
});
