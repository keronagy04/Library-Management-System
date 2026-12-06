
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookCopyController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.submit');
});

// Authenticated Routes
Route::middleware(['auth', 'active'])->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Admin Only
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        // Admin routes will be added here.
         Route::resource('users', UserController::class)
            ->except(['show']);
    });

    // Admin and Librarian
    Route::middleware('role:admin,librarian')->group(function () {
        // Library management routes will be added here.
        Route::resource('students', StudentController::class)
            ->except(['show']);
        Route::resource('categories', CategoryController::class)
            ->except(['show']);
        Route::resource('books', BookController::class)
            ->except(['show']);
        Route::resource('book-copies', BookCopyController::class)
            ->except(['show']);
        Route::get('loans', [LoanController::class, 'index'])
            ->name('loans.index');
        Route::get('loans/create', [LoanController::class, 'create'])
            ->name('loans.create');
        Route::post('loans', [LoanController::class, 'store'])
            ->name('loans.store');
        Route::get('loans/{loan}/return', [LoanController::class, 'returnForm'])
            ->name('loans.return.form');
        Route::post('loans/{loan}/return', [LoanController::class, 'returnBook'])
            ->name('loans.return');
            });
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');
});

// Home
Route::get('/', function () {
    return redirect()->route('dashboard');
});
