<?php

namespace App\Providers;

use App\Models\StudentProfile;
use App\Models\TutorProfile;
use App\Models\User;
use App\Models\Enquiry;
use App\Models\Booking;
use App\Policies\StudentProfilePolicy;
use App\Policies\TutorProfilePolicy;
use App\Policies\UserPolicy;
use App\Policies\EnquiryPolicy;
use App\Policies\BookingPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('student-requests', fn (Request $request) => Limit::perHour(10)->by('student-request:'.($request->user()?->id ?? $request->ip())));
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Enquiry::class, EnquiryPolicy::class);
        Gate::policy(Booking::class, BookingPolicy::class);
        Gate::policy(StudentProfile::class, StudentProfilePolicy::class);
        Gate::policy(TutorProfile::class, TutorProfilePolicy::class);
        View::composer('components.panels.topbar', function ($view): void {
            $user = request()->user();
            $view->with('latestNotifications', $user?->notifications()->latest()->limit(5)->get() ?? collect());
            $view->with('unreadNotificationsCount', $user?->unreadNotifications()->count() ?? 0);
        });
    }
}
