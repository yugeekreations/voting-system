<?php

use App\Models\Contestant;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ContestantController;

Route::get('/', [LandingPageController::class, 'index'])->name('landing');
Route::post('/votes/store', [VoteController::class, 'store'])->name('votes.store');
Route::get('/vote/thank-you', function() {
    return redirect()->route('landing')->with('success', 'Thank you for voting!');
})->name('votes.thankyou');
Route::post('/paystack/webhook', [VoteController::class, 'handleWebhook']);
Route::get('/payment/verify', [VoteController::class, 'verifyPayment'])->name('payment.callback');
Route::get('/vote/{contestant}', [VoteController::class, 'showVoteForm'])->name('vote.page');

// install controller
Route::get('/install', [InstallController::class, 'index'])->name('install');
Route::post('/install', [InstallController::class, 'install'])->name('install.run');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware('admin')
    ->name('admin.dashboard');
    
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('contestants', ContestantController::class);
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
