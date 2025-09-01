<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RolesController;
use App\Models\Roles;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OfferController;
use App\Http\Livewire\OfferSearch;
use App\Http\Controllers\LoanApplicationController;
use App\Http\Controllers\CustomerLoanController;
use App\Http\Controllers\ChatController;

Route::get('/', function () {
    return view('layouts.app');
})->name('landing');

Route::get('/register', function () {
    return view('auth.register');
})->name('register.form');

Route::post('/register', [UserController::class, 'register'])->name('register');

Route::get('/login', function () {
    return view('auth.login');
})->name('login.form');

Route::post('/login', [UserController::class, 'login'])->name('login');
Route::post('/logout', [UserController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/Lender', function () {
    return view('pages.LenderDashboard');
})->name('lender.dashboard')->middleware('auth');

Route::get('/borrower-dashboard', [OfferController::class, 'borrowerOffersShow'])
    ->name('borrower.dashboard');

Route::get('/borrower-dashboard/search', [OfferController::class, 'Borrowersearch'])->name('offers.borrower.search');

Route::get('/post', function () {
    return view('pages.post'); 
})->name('offers.post')->middleware('auth');

// Store new offer
Route::post('/offers', [OfferController::class, 'store'])
    ->name('offers.store')
    ->middleware('auth');

// View logged-in user's offers
Route::get('/offers', function () {
    return view('pages.offers', [
        'offers' => \App\Models\Offer::where('user_id', auth()->id())->latest()->get()
    ]);
})->middleware('auth')->name('pages.offers');

// ✅ Search route placed BEFORE dynamic {id}
Route::get('/offers/search', [OfferController::class, 'search'])
    ->name('offers.search')
    ->middleware('auth');

// Show a single offer
Route::get('/offers/{id}', [OfferController::class, 'show'])
    ->name('offers.show')
    ->middleware('auth');

// Edit offer
Route::get('/offers/{id}/edit', [OfferController::class, 'edit'])
    ->name('offers.edit')
    ->middleware('auth');

// Update offer
Route::put('/offers/{id}', [OfferController::class, 'update'])
    ->name('offers.update')
    ->middleware('auth');

// Delete offer
Route::delete('/offers/{id}', [OfferController::class, 'destroy'])
    ->name('offers.destroy')
    ->middleware('auth');

Route::get('/loan-applications', [LoanApplicationController::class, 'index'])
    ->name('loan_applications.index'); // lender view

Route::get('/my-loan-applications', [LoanApplicationController::class, 'myApplications'])
    ->name('loan_applications.my'); // borrower view

Route::post('/loan-applications/{id}/approve', [LoanApplicationController::class, 'approve'])->name('loan_applications.approve');
Route::post('/loan-applications/{id}/reject', [LoanApplicationController::class, 'reject'])->name('loan_applications.reject');

Route::get('/customer-loans/index', [CustomerLoanController::class, 'index'])->name('customer_loans.index');

Route::middleware(['auth'])->group(function () {
    // Show the apply form for a specific offer
    
    Route::get('/loan/apply/{offer}', [LoanApplicationController::class, 'create'])
        ->name('loan.apply');

    // Handle the form submission
    Route::post('/loan/store', [LoanApplicationController::class, 'store'])
        ->name('loan.store');
});
Route::get('/customer-loans', [CustomerLoanController::class, 'CustomerLoans'])->name('customer-loans');

Route::post('/customer-loan/repay', [CustomerLoanController::class, 'Repayment'])
    ->name('customer-loan.repay')
    ->middleware('auth');


Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
Route::post('/chat', [ChatController::class, 'send'])->name('chat.send');

Route::middleware(['auth'])->group(function () {
    Route::get('/account', [UserController::class, 'edit'])->name('user.account');
    Route::post('/account/update', [UserController::class, 'update'])->name('user.update');
    Route::delete('/account/delete', [UserController::class, 'destroy'])->name('user.destroy');
});


Route::get('/account/delete-confirm', [UserController::class, 'confirmDelete'])
     ->name('account.delete.confirm');





