<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    return view('dashboard', [
        'totalBooks' => \App\Models\Book::count(),
        'totalCategories' => \App\Models\Category::count(),
        'totalLoans' => $user->role === 'admin'
            ? \App\Models\Loan::count()
            : $user->loans()->count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
    Route::get('/my-loans', [LoanController::class, 'myLoans'])->name('loans.mine');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('books', BookController::class)->except(['index', 'show']);
    Route::get('/loans', [LoanController::class, 'index'])->name('admin.loans');
    Route::patch('/loans/{loan}/return', [LoanController::class, 'return'])->name('admin.loans.return');
});

require __DIR__.'/auth.php';
