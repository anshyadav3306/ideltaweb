# Admin workspace

Open `/admin` with an existing admin or staff account.

## Pages

| Page | Purpose |
| --- | --- |
| Overview | Live counts, recent requests and moderation queues |
| Mentors | Browse profiles, review submitted documents and decide pending applications |
| Students | Browse student accounts and study details |
| Requests | Search requests and inspect their status |
| Sessions | Browse scheduled and completed sessions |
| Reviews | Approve or reject pending student reviews |
| Contact messages | Read messages submitted through the contact form and mark them resolved |
| Settings | Set the expiry period for newly created requests |

Mentor approval requires a submitted application, verified email and approved
documents. The current mentor profile page is read-only. A mentor application
submission and document upload workflow still needs to supply pending records.

## Editing

Routes live in `routes/admin.php`. Controllers live in
`app/Http/Controllers/Admin/`, and page templates live in
`resources/views/panels/admin/`. The shared sidebar is in
`resources/views/components/layouts/admin.blade.php`.

Form validation lives in `app/Http/Requests/Admin/`. The directory pages share
`AdminDirectory` and the directory Blade template. Request expiry is read
through `app/Support/RequestExpiry.php`.

After changing Blade classes, run `npm run build`. Run
`php artisan test --filter=AdminWorkspaceTest` with a working test database.
