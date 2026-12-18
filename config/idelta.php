<?php
return [
    'requests' => [
        'expiry_hours' => (int) env('IDELTA_REQUEST_EXPIRY_HOURS', 24),
    ],
    // Timestamps are created and displayed in the application timezone.
    'display_timezone' => 'Asia/Kolkata',
    'phone' => env('IDELTA_PHONE', '+91 86687 07874'),
    'hours' => env('IDELTA_HOURS', 'Mon - Sat: 9:00 AM - 8:00 PM'),
    'city' => env('IDELTA_CITY', 'Navi Mumbai'),
    'social' => [
        'instagram' => env('IDELTA_INSTAGRAM'),
        'youtube' => env('IDELTA_YOUTUBE'),
        'linkedin' => env('IDELTA_LINKEDIN'),
    ],
    // Minimum live database records required before displaying any count publicly
    'min_counts' => [
        'tutors' => (int) env('IDELTA_MIN_TUTORS', 10),
        'students' => (int) env('IDELTA_MIN_STUDENTS', 25),
        'sessions' => (int) env('IDELTA_MIN_SESSIONS', 25),
        'reviews' => (int) env('IDELTA_MIN_REVIEWS', 5),
    ],
];
