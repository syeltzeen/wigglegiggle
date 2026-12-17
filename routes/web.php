<?php

use App\Http\Controllers\EnquiryController;
use App\Models\Enquiry;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/care', 'care')->name('care');
Route::view('/about', 'about')->name('about');

Route::get('/register', fn () => view('register', [
    'programmes' => Enquiry::PROGRAMMES,
    'startTerms' => Enquiry::START_TERMS,
]))->name('register');

Route::post('/register', [EnquiryController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('register.store');

Route::get('/thank-you', fn () => view('thanks'))->name('thanks');
