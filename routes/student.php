<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\SessionsController;
use App\Http\Controllers\Student\EnquiryController;
use App\Http\Controllers\Student\MentorsController;
use App\Http\Controllers\Student\BookmarksController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\ReviewController;
use App\Http\Controllers\Student\RequestController;
use App\Http\Controllers\Student\PaymentController;
use App\Http\Controllers\Student\SessionInvitationController;

Route::get('/dashboard', DashboardController::class)->name('dashboard');
Route::get('/sessions', [SessionsController::class, 'index'])->name('sessions.index');
Route::post('/session-invitations/{booking}/accept', [SessionInvitationController::class, 'accept'])->name('session-invitations.accept');
Route::post('/session-invitations/{booking}/decline', [SessionInvitationController::class, 'decline'])->name('session-invitations.decline');
Route::post('/bookings/{booking}/payment', [PaymentController::class, 'start'])->name('payments.start');
Route::get('/bookings/{booking}/payment', [PaymentController::class, 'show'])->name('payments.show');
Route::post('/bookings/{booking}/payment/verify', [PaymentController::class, 'verify'])->name('payments.verify');
Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
Route::post('/payments/{payment}/refund-request', [PaymentController::class, 'requestRefund'])->name('payments.refund-request');
Route::get('/requests/{enquiry}', [EnquiryController::class, 'show'])->name('requests.show');
Route::post('/requests/{enquiry}/cancel', [EnquiryController::class, 'cancel'])->name('requests.cancel');
Route::get('/sessions/{booking}/review', [ReviewController::class, 'create'])->name('reviews.create');
Route::post('/sessions/{booking}/review', [ReviewController::class, 'store'])->name('reviews.store');
Route::get('/mentors', [MentorsController::class, 'index'])->name('mentors.index');
Route::get('/bookmarks', [BookmarksController::class, 'index'])->name('bookmarks.index');
Route::post('/bookmarks/{tutor}', [BookmarksController::class, 'store'])->name('bookmarks.store');
Route::delete('/bookmarks/{tutor}', [BookmarksController::class, 'destroy'])->name('bookmarks.destroy');
Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
Route::patch('/profile/notifications', [ProfileController::class, 'updateNotifications'])->name('profile.notifications');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
