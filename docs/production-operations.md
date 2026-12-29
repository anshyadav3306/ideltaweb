# Production operations

Set these values in the production environment (do not commit production secrets):

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.example
SESSION_SECURE_COOKIE=true
QUEUE_CONNECTION=database
IDELTA_REQUEST_EXPIRY_HOURS=24
IDELTA_DISPLAY_TIMEZONE=Asia/Kolkata
```

Use a real mail transport and keep `.env` outside source control. Run migrations during deployment:

```sh
php artisan migrate --force
```

Keep a queue worker running under a process manager so database and mail notifications are delivered:

```sh
php artisan queue:work database --sleep=3 --tries=3 --timeout=90
```

Laravel's scheduler must run every minute. Add this cron entry on the production host:

```cron
* * * * * cd /path/to/idelta && php artisan schedule:run >> /dev/null 2>&1
```

The scheduler expires overdue requests, clears stale availability, and sends profile completion reminders once a week to active, verified students and mentors who still have missing profile details. Keep the cron entry running for these emails to be sent.

Demo accounts are restricted by `DemoSeeder` to `APP_ENV=local`; never run local seeders in production. `LookupSeeder` contains reference lookups, not demo accounts.

After deploying a new release, run its migrations before serving the updated
application. Payment operations need an admin to review refund requests and
record mentor transfers. Approved refunds are issued manually in Razorpay;
mentor transfers are sent outside iDelta and then recorded in Admin → Payments
& payouts. Do not mark a refund complete until Razorpay confirms it.

Home tuition is billed monthly for the recurring weekdays shown on the booking.
It does not auto-renew. Students request another month from My Sessions.
