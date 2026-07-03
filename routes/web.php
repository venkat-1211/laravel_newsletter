<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\LayoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Post;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [AuthenticatedSessionController::class, 'create'])->name('login');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('can:isSuperAdmin')->group(function () {
        // Main Layout
        Route::get('/layout', [LayoutController::class, 'index'])->name('layout.index');
        Route::post('/layout', [LayoutController::class, 'store'])->name('layout.store');
        Route::get('/layout/preview/{id}', [LayoutController::class, 'preview']);
        Route::get('/layout/edit/{id}', [LayoutController::class, 'edit'])->name('layout.edit'); // Edit route
        Route::post('/layout/update/{id}', [LayoutController::class, 'update'])->name('layout.update'); // Update route
        Route::delete('/layout/{id}', [LayoutController::class, 'destroy'])->name('layout.destroy');
    });

    Route::middleware('can:isUser')->group(function () {
        // Templates
        Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
        Route::post('/templates', [TemplateController::class, 'store'])->name('templates.store');

        // My templates
        Route::get('/my-templates', [TemplateController::class, 'myTemplates'])->name('my-templates');
        Route::get('/templates/{id}', [TemplateController::class, 'show'])->name('templates.show');
        Route::delete('/templates/{id}', [TemplateController::class, 'destroy'])->name('templates.destroy');

        // my Drafts
        Route::get('/my-drafts', [TemplateController::class, 'myDrafts'])->name('my-drafts');
    });

    // test
    Route::get('/users/{user}/posts/{post}', function (User $user, Post $post) {
        dd($post);
    })->scopeBindings();

});

require __DIR__.'/auth.php';
