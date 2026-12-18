# Editing the mentor dashboard

The mentor dashboard uses database records. When there are no requests or
sessions, the page shows an empty state.

## Where to make changes

| To change | File |
| --- | --- |
| Dashboard cards and page text | `resources/views/panels/tutor/dashboard.blade.php` |
| Dashboard counts and lists | `app/Http/Controllers/Tutor/DashboardController.php` |
| Request details and forms | `resources/views/panels/tutor/request.blade.php` |
| Accepting or declining a request | `app/Http/Controllers/Tutor/EnquiryController.php` |
| Today's availability | `app/Http/Controllers/Tutor/AvailabilityController.php` |
| Shared request and session lists | `resources/views/panels/tutor/partials/` |
| Sidebar and mobile navigation | `resources/views/components/layouts/tutor.blade.php` |
| Page URLs | `routes/tutor.php` |

## How the pieces fit together

1. A route sends the browser's request to a controller.
2. The controller reads the relevant records and passes values to a Blade view.
3. The Blade view displays those values using shared components and Tailwind classes.
4. Form requests validate submitted values before the controller uses them.

For example, the dashboard's `pendingCount` is calculated in
`DashboardController` and displayed by `x-stat-card` in the dashboard view.
To change the card's wording, edit the view. To change which requests count,
edit the controller's pending query.

## After editing

Run `npm run build` after changing styles or Blade classes. Refresh the page
and check both an empty dashboard and one with local demo records.
Run `php artisan test --filter=MentorDashboardTest` with a working test
database to check the mentor features.
