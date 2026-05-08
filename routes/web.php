<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    DashboardController,
    BookController,
    CategoryController,
    MemberController,
    BorrowTransactionController,
    MemberPortalController
};

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | ADMIN + LIBRARIAN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,librarian')->group(function () {

        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        Route::resource('books', BookController::class)
            ->except(['show']);

        Route::resource('members', MemberController::class)
            ->except(['show']);

        /*
        |--------------------------------------------------------------------------
        | BORROW / ISSUE
        |--------------------------------------------------------------------------
        */

        Route::get('/borrow/issue', [BorrowTransactionController::class, 'issueForm'])
            ->name('borrow.issue.form');

        Route::post('/borrow/issue', [BorrowTransactionController::class, 'issue'])
            ->name('borrow.issue');

        /*
        |--------------------------------------------------------------------------
        | HISTORY
        |--------------------------------------------------------------------------
        */

        Route::get('/borrow/history', [BorrowTransactionController::class, 'history'])
            ->name('borrow.history');

        /*
        |--------------------------------------------------------------------------
        | RETURN
        |--------------------------------------------------------------------------
        */

        Route::get('/borrow/returns', [BorrowTransactionController::class, 'returnForm'])
            ->name('borrow.return.form');

        Route::post('/borrow/returns/{transaction}', [BorrowTransactionController::class, 'returnBook'])
            ->name('borrow.return');
    });

    /*
    |--------------------------------------------------------------------------
    | MEMBER PORTAL
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:member')->group(function () {

        Route::get('/portal/books', [MemberPortalController::class, 'books'])
            ->name('portal.books');

        Route::get('/portal/history', [MemberPortalController::class, 'history'])
            ->name('portal.history');
    });
});