# Razorpay setup (test mode)

Checkout covers scheduled online and home tuition bookings with a confirmed fee.
The booking fee is copied from the mentor's matching per-minute or session rate
when the mentor accepts the request. Home tuition payments are collected by
iDelta; automatic mentor payouts are not included in this checkout flow.

## Configure test keys

1. In Razorpay Dashboard, switch to Test Mode and create API keys.
2. Set these values in the server `.env` file. Keep the key secret and webhook
   secret private; never commit them to Git.

```dotenv
RAZORPAY_KEY_ID=rzp_test_your_key_id
RAZORPAY_KEY_SECRET=your_test_key_secret
RAZORPAY_WEBHOOK_SECRET=your_test_webhook_secret
RAZORPAY_BASE_URL=https://api.razorpay.com/v1
```

3. Run the new migration:

```bash
php artisan migrate --force
```

4. In Razorpay Test Mode, add a webhook pointing to
   `https://YOUR-DOMAIN/webhooks/razorpay`. Subscribe to `payment.captured`,
   `payment.failed`, and `order.paid`, and use the same secret as
   `RAZORPAY_WEBHOOK_SECRET`.
5. Refresh Laravel's configuration after editing `.env`:

```bash
php artisan config:clear
```

Use Razorpay test payment details while in Test Mode. Real payments require
separate Razorpay account activation and Live Mode credentials.

Checkout uses server-created Razorpay Orders, verifies the returned checkout
signature, checks the payment against Razorpay's API, and processes signed
webhooks idempotently. Payment collection settles to the iDelta Razorpay
account. Automatic payouts or payment splits to mentors require a separate
approved marketplace payout setup.

## Home tuition, refunds, and mentor payouts

Home tuition is sold one month at a time. The mentor selects one or more weekly
days the student can attend and schedules the first visit. The monthly fee
covers that recurring weekly schedule through the displayed end date. There is
no automatic renewal; the student must send a new request for another month.

Students can request a refund review from Payments. An admin approves or
declines each request. Approved refunds must be issued in Razorpay by an
authorized admin, then the Razorpay refund ID is recorded in Admin → Refund
requests. An approval alone does not mean money has been refunded.

Mentor payouts are manual. After sending a bank transfer outside iDelta, an
admin records the amount and transfer reference in Admin → Payments & payouts.
The recorded amount cannot exceed the collected payment. This screen is a
record, not a bank transfer or automated Razorpay Route payout.
