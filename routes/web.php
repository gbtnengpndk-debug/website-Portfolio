<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portofolio');

Route::post('/contact', [MessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::get('/dashboard', function () {
    // Tidak ada dashboard bawaan Laravel:
    // admin ke admin panel, user lain kembali ke portfolio.
    if (auth()->user()->is_admin) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('portofolio');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/admin', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Messages
    Route::get('/admin/messages', [AdminMessageController::class, 'index'])
        ->name('admin.messages.index');

    Route::patch(
        '/admin/messages/{message}/read',
        [AdminMessageController::class, 'markAsRead']
    )->name('admin.messages.read');

    Route::delete('/admin/messages/{message}', [AdminMessageController::class, 'destroy'])
        ->name('admin.messages.destroy');

    // Profile photo
    Route::get('/admin/profile', [AdminProfileController::class, 'edit'])
        ->name('admin.profile.edit');

    Route::put('/admin/profile', [AdminProfileController::class, 'update'])
        ->name('admin.profile.update');

    // Projects
    Route::resource('admin/projects', ProjectController::class)
        ->names('admin.projects');

    // Skills
    Route::resource('admin/skills', SkillController::class)
        ->except(['show'])
        ->names('admin.skills');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
