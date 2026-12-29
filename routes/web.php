<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\Auth\VerifyEmailLinkController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\Student\RequestController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\TutorDirectoryController;
use App\Http\Controllers\AvatarController;

Route::view('/', 'home')->name('home');
Route::get('/tutors', [TutorDirectoryController::class, 'index'])->name('tutors');
Route::get('/avatars/{user}', [AvatarController::class, 'show'])->name('avatars.show');
Route::get('/find-tutors', [TutorDirectoryController::class, 'index']);
Route::get('/mentors/{slug}', [TutorDirectoryController::class, 'show'])->name('mentors.show');
Route::get('/mentors/{slug}/book-session', [TutorDirectoryController::class, 'bookSession'])->middleware('auth')->name('mentors.book-session');
Route::get('/mentors/{slug}/start-session', [TutorDirectoryController::class, 'startSession'])->middleware('auth')->name('mentors.start-session');
Route::view('/live-doubts', 'live-doubts.index')->name('live-doubts');
Route::get('/subjects', [\App\Http\Controllers\SubjectCatalogueController::class, 'index'])->name('subjects');
Route::get('/subjects/suggestions', [\App\Http\Controllers\SubjectCatalogueController::class, 'suggestions'])->name('subjects.suggestions');
Route::view('/home-tuition', 'home-tuition.index')->name('home-tuition');
Route::view('/pricing', 'pricing.index')->name('pricing');
Route::view('/become-a-tutor', 'become-tutor.index')->name('become-tutor');
Route::view('/about', 'about.index')->name('about');
Route::view('/contact', 'contact.index')->name('contact');
Route::post('/contact', [ContactMessageController::class, 'store'])->name('contact.store');
Route::post('/support/callback', [\App\Http\Controllers\CallbackRequestController::class, 'store'])->name('support.callback');
Route::post('/webhooks/razorpay', [\App\Http\Controllers\RazorpayWebhookController::class, 'handle'])->name('webhooks.razorpay');
Route::get('/email/verify/{id}/{hash}', VerifyEmailLinkController::class)
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');
Route::view('/blog', 'blog.index')->name('blog');
Route::get('/request', [RequestController::class, 'create'])->name('request.create');
Route::post('/request', [RequestController::class, 'store'])->middleware('throttle:student-requests')->name('request.store');

Route::middleware('guest')->group(function (): void {
    Route::view('/register', 'auth.register')->name('register');
    Route::view('/register/student', 'auth.register-student')->name('register.student');
    Route::post('/register/student', [RegistrationController::class, 'student'])
        ->middleware('throttle:register')->name('register.student.store');
    Route::view('/register/mentor', 'auth.register-mentor')->name('register.mentor');
    Route::post('/register/mentor', [RegistrationController::class, 'tutor'])
        ->middleware('throttle:register')->name('register.mentor.store');
});

Route::middleware(['auth', 'verified', 'active.account'])->group(function (): void {
    Route::get('/requests/{enquiry}/image', [RequestController::class, 'image'])->name('requests.image');
    Route::get('/notifications', [NotificationsController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationsController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{notification}/read', [NotificationsController::class, 'markRead'])->name('notifications.read');
});

Route::middleware('auth')->get('/email/verification/continue', [VerifyEmailLinkController::class, 'continue'])
    ->name('verification.continue');

Route::middleware(['auth', 'verified', 'active.account', 'role:student'])
    ->prefix('student')->name('student.')->group(base_path('routes/student.php'));

Route::middleware(['auth', 'verified', 'active.account', 'role:tutor'])
    ->prefix('tutor')->name('tutor.')->group(base_path('routes/tutor.php'));

Route::middleware(['auth', 'verified', 'active.account', 'role:admin,staff'])
    ->prefix('admin')->name('admin.')->group(base_path('routes/admin.php'));
