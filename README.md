# toGift

Gifts they actually wished for. toGift lets people share wishlists, remember the occasions of the friends they follow, and send gifts on their own or together ("Gift Together"). Local stores sell through the platform; toGift coordinates delivery across Jordan's 12 governorates.

## Stack

- Laravel 12, PHP 8.2, MySQL/MariaDB
- Blade + Bootstrap 5.3 (plain CSS), Bootstrap Icons, Chart.js, Vite
- Stripe Checkout (payments, webhooks, refunds)
- Anthropic Claude API (gift ideas assistant, review moderation)

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# create the databases "wishly" and "wishly_test", then:
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Background jobs run from the scheduler: `php artisan schedule:work` (occasion reminders, monthly digest, group gift deadlines, subscription reminders, payment reconciliation).

### Environment

| Key | Purpose |
| --- | --- |
| `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET` | Stripe test keys. Webhook endpoint: `POST /stripe/webhook` |
| `STRIPE_CURRENCY` | `jod` (amounts are sent in fils, 1 JOD = 1000) |
| `ANTHROPIC_API_KEY`, `ANTHROPIC_MODEL` | Gift ideas assistant and review checks. Optional; without a key, reviews with comments wait for an admin |
| `WISHLY_DELIVERY_FEE`, `WISHLY_GROUP_GIFT_DAYS`, `WISHLY_TRIAL_DAYS`, `WISHLY_SUBSCRIPTION_PRICE` | Business settings (see `config/wishly.php`) |

For local webhooks: `stripe listen --forward-to 127.0.0.1:8000/stripe/webhook`.

## Demo accounts

All passwords are `password`.

| Role | Email |
| --- | --- |
| Admin | `admin@wishly.test` |
| Vendor (approved) | `byte-box@wishly.test`, `maison-lina@wishly.test`, `petal-and-glow@wishly.test`, `dar-home-studio@wishly.test` |
| Vendor (pending review) | `sweet-corner@wishly.test` |
| Personal | `lina@wishly.test`, `omar@wishly.test`, `sara@wishly.test`, `yazan@wishly.test`, `rania@wishly.test`, `kareem@wishly.test` |

The demo seeder creates about 14 months of orders so dashboards show real trends.

## Structure

```
app/Http/Controllers/{Public,User,Vendor,Admin}   thin controllers, one area each
app/Services                                      business rules (gifts, group gifts, payments, stores, reviews, stats, AI)
app/Support                                       Money (fils maths), OccasionDate, ImageStore
app/Notifications                                 in-app notifications
app/Console/Commands                              scheduled jobs
resources/css/_tokens.scss                       every colour, font, radius, shadow and motion value
resources/views/components                        reusable Blade components (layouts, gift card, KPI, chart, field…)
resources/js/modules                              reveal, slider, counters, celebration, sidebar, confirmations
```

To restyle the app, start in `resources/css/_tokens.scss` and `_bootstrap-theme.scss`.

## Key rules

- Personal accounts can register and sign in without confirming their email address. Admin and vendor accounts still require verification.

- Money is stored as `DECIMAL(10,3)` JOD and calculated in integer fils.
- Payments move `pending → paid` with a conditional update, so repeated webhooks are harmless. Stock and wishlist items are locked during confirmation; if the gift is gone, the payment is refunded.
- Stripe calls use idempotency keys. Failed refunds are retried by `payments:reconcile`.
- Recipients' addresses are visible only to admins (delivery). Vendors see the order, gift message and the recipient's first name.
- Group gifts close after the deadline and refund every contribution if not fully funded.

## Tests

```bash
php artisan test
```

Tests use the `wishly_test` database and a fake Stripe gateway, so they never touch Stripe or your dev data.
