<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tutor\DashboardController;
use App\Http\Controllers\Tutor\EnquiryController;
use App\Http\Controllers\Tutor\AvailabilityController;

Route::get('/dashboard', DashboardController::class)->name('dashboard');
Route::get('/requests', [EnquiryController::class, 'index'])->name('requests.index');
Route::get('/requests/{enquiry}', [EnquiryController::class, 'show'])->name('requests.show');
Route::post('/requests/{enquiry}/accept', [EnquiryController::class, 'accept'])->name('requests.accept');
Route::post('/requests/{enquiry}/decline', [EnquiryController::class, 'decline'])->name('requests.decline');
Route::post('/availability', AvailabilityController::class)->name('availability');
Route::get('/sessions', [DashboardController::class, 'sessions'])->name('sessions');
Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
