<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DirectoryController;
use App\Http\Controllers\Admin\MentorController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\RequestAssignmentController;
use App\Http\Controllers\Admin\PaymentOperationsController;
use App\Http\Controllers\Admin\SessionIssueController;

Route::get('/', DashboardController::class)->name('dashboard');

Route::get('/mentors', [MentorController::class, 'index'])->name('mentors.index');
Route::get('/mentors/{tutorProfile}', [MentorController::class, 'show'])->name('mentors.show');
Route::post('/mentors/{tutorProfile}/decision', [MentorController::class, 'decide'])->name('mentors.decide');
Route::get('/mentor-documents/{document}', [MentorController::class, 'document'])->name('documents.show');
Route::post('/mentor-documents/{document}', [MentorController::class, 'reviewDocument'])->name('documents.review');

Route::get('/students', [DirectoryController::class, 'students'])->name('students');
Route::get('/students/{user}', [DirectoryController::class, 'student'])->name('students.show');
Route::post('/accounts/{user}/status', [AccountController::class, 'updateStatus'])->name('accounts.status');
Route::get('/requests', [DirectoryController::class, 'requests'])->name('requests');
Route::get('/requests/{enquiry}', [DirectoryController::class, 'showRequest'])->name('requests.show');
Route::post('/requests/{enquiry}/assign', [RequestAssignmentController::class, 'store'])->name('requests.assign');
Route::get('/sessions', [DirectoryController::class, 'sessions'])->name('sessions');
Route::get('/sessions/{booking}', [DirectoryController::class, 'session'])->name('sessions.show');
Route::get('/session-issues', [SessionIssueController::class, 'index'])->name('session-issues');
Route::post('/sessions/{booking}/resolve-issue', [SessionIssueController::class, 'resolve'])->name('sessions.resolve-issue');
Route::get('/payments', [PaymentOperationsController::class, 'index'])->name('payments');
Route::post('/payments/{payment}/payout', [PaymentOperationsController::class, 'recordPayout'])->name('payments.payout');
Route::get('/refunds', [PaymentOperationsController::class, 'refunds'])->name('refunds');
Route::post('/refunds/{refundRequest}', [PaymentOperationsController::class, 'reviewRefund'])->name('refunds.review');
Route::get('/reviews', [ModerationController::class, 'reviews'])->name('reviews');
Route::get('/reviews/{review}', [ModerationController::class, 'showReview'])->name('reviews.show');
Route::post('/reviews/{review}', [ModerationController::class, 'review'])->name('reviews.update');
Route::get('/messages', [ModerationController::class, 'messages'])->name('messages');
Route::get('/messages/{message}', [ModerationController::class, 'showMessage'])->name('messages.show');
Route::post('/messages/{message}', [ModerationController::class, 'resolve'])->name('messages.resolve');
Route::get('/settings', [SettingsController::class, 'show'])->name('settings');
Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
Route::get('/activity', [ActivityController::class, 'index'])->name('activity');
