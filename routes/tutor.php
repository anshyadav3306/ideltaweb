<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tutor\DashboardController;
use App\Http\Controllers\Tutor\EnquiryController;
use App\Http\Controllers\Tutor\AvailabilityController;
use App\Http\Controllers\Tutor\ProfileController;
use App\Http\Controllers\Tutor\MentorDocumentController;
use App\Http\Controllers\Tutor\SubmitProfileController;
use App\Http\Controllers\Tutor\SessionController;
use App\Http\Controllers\Tutor\AccountController;
use App\Http\Controllers\Tutor\PaymentsController;
use App\Http\Controllers\Tutor\SessionInvitationController;

Route::get('/dashboard', DashboardController::class)->name('dashboard');
Route::get('/requests', [EnquiryController::class, 'index'])->name('requests.index');
Route::get('/requests/{enquiry}', [EnquiryController::class, 'show'])->name('requests.show');
Route::post('/requests/{enquiry}/accept', [EnquiryController::class, 'accept'])->name('requests.accept');
Route::post('/requests/{enquiry}/decline', [EnquiryController::class, 'decline'])->name('requests.decline');
Route::post('/availability', AvailabilityController::class)->name('availability');
Route::post('/live-status', [AvailabilityController::class, 'updateLiveStatus'])->name('live-status.update');
Route::put('/profile/availability', [ProfileController::class, 'updateAvailability'])->name('profile.availability.update');
Route::get('/account', [AccountController::class, 'show'])->name('account');
Route::patch('/account', [AccountController::class, 'update'])->name('account.update');
Route::patch('/account/photo', [AccountController::class, 'updatePhoto'])->name('account.photo.update');
Route::patch('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');
Route::patch('/account/notifications', [AccountController::class, 'updateNotifications'])->name('account.notifications');
Route::get('/sessions', [DashboardController::class, 'sessions'])->name('sessions');
Route::get('/sessions/create', [SessionInvitationController::class, 'create'])->name('sessions.create');
Route::post('/sessions/invitations', [SessionInvitationController::class, 'store'])->name('sessions.invitations.store');
Route::get('/payments', [PaymentsController::class, 'index'])->name('payments.index');
Route::post('/sessions/{booking}/complete', [SessionController::class, 'complete'])->name('sessions.complete');
Route::post('/sessions/{booking}/cancel', [SessionController::class, 'cancel'])->name('sessions.cancel');
Route::post('/sessions/{booking}/reschedule', [SessionController::class, 'reschedule'])->name('sessions.reschedule');
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::post('/profile/documents', [MentorDocumentController::class, 'store'])->middleware('throttle:10,60')->name('profile.documents.store');
Route::post('/profile/submit', SubmitProfileController::class)->name('profile.submit');
