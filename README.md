# Blood Lagbe (Blood Lagbe)

A blood-donation platform for Bangladesh. It connects patients who urgently need
blood with willing donors in their own district, and it keeps donor contact
details private until a donor's offer is formally accepted.

Built with **Laravel 11**, **PHP 8.4**, **Blade**, **Tailwind CSS**, **Vite**,
**Alpine.js**, and **PostgreSQL** (Neon).

---

## Table of contents

1. [What it does](#what-it-does)
2. [Demo Credentials](#demo-credentials)
3. [Tech stack](#tech-stack)
4. [Features](#features)
5. [Roles and permissions](#roles-and-permissions)
6. [Privacy model](#privacy-model)
7. [Local development](#local-development)
8. [Project structure](#project-structure)
9. [Testing](#testing)
10. [Deployment to Render](#deployment-to-render)
11. [Creating the Neon database](#creating-the-neon-database)
12. [Deploying with the Render Blueprint](#deploying-with-the-render-blueprint)
13. [Environment variables](#environment-variables)
14. [Verifying the deployment](#verifying-the-deployment)
15. [Common deployment errors](#common-deployment-errors)
16. [Final checklist](#final-checklist)
17. [License](#license)

---

## What it does

Blood Lagbe lets someone in Bangladesh who needs blood publish a request, and
lets nearby donors find that request and offer to help. The requester accepts
one offer, and only then are the two sides able to see each other's phone
number.

The application ships with the complete Bangladesh location tree — **8
divisions, 64 districts, 363 upazilas** — so that a donor or a request can be
narrowed down to an exact area.

## Demo Credentials

These accounts are created by the seeder and are advertised on the login page.
Every one of them uses the same password.

| Role | Email | Password |
| --- | --- | --- |
| Administrator | `admin@bloodlagbe.test` | `password` |
| Donor | `donor@bloodlagbe.test` | `password` |
| Donor | `donor2@bloodlagbe.test` | `password` |
| Requester | `requester@bloodlagbe.test` | `password` |
| Requester | `requester2@bloodlagbe.test` | `password` |

> The demo accounts are seeded only when the database is empty, so a redeploy
> never overwrites real data.

## Tech stack

| Layer | Choice |
| --- | --- |
| Framework | Laravel 11.57 |
| Language | PHP 8.4 (runs on PHP 8.4+; the container image pins 8.4, and `composer.json` pins the resolution to 8.4.1) |
| Templating | Blade with Laravel Breeze |
| Styling | Tailwind CSS 3 with a custom red `brand` palette |
| Build | Vite 6 with an inline Lucide icon pipeline |
| Interactivity | Alpine.js 3 |
| Database | PostgreSQL on Neon, SQLite for local development |
| Icons | Lucide, inlined as SVG at build time |
| Tests | PHPUnit 11 via `php artisan test` |
| Formatting | Laravel Pint |
| CI | GitHub Actions |

### The PHP version

Both PHP stages of the container image run PHP 8.4: the runtime image is
`php:8.4-fpm-alpine`, and the Composer stage is `composer:2.8`, which ships
PHP 8.4 as well. The two stages therefore agree on the PHP version.

`composer.json` pins the resolution with `"config": {"platform": {"php":
"8.4.1"}}`. Without that pin, a `composer update` on a newer local PHP would
pick packages that need a PHP version the container does not have, and the
image build would fail with a platform requirement error.

The Symfony packages are additionally constrained to the 7.4 line in
`composer.json`. Laravel 11 itself requires `symfony/* ^7.0.3`, but a few
standalone Symfony packages also allow `^8.0`. Left unconstrained they drift
onto Symfony 8, which needs PHP 8.4.1 or newer and does not belong next to
Laravel 11.

> **Known upstream advisory.** `laravel/framework` 11.x is affected by
> [GHSA-5vg9-5847-vvmq](https://github.com/advisories/GHSA-5vg9-5847-vvmq),
> a CRLF injection in the default email validation rule. It is fixed in
> Laravel 12.60 and 13.10, and there is no patched Laravel 11 release. The
> exposure here is minimal: the application sends no email at all, and Render
> runs with `MAIL_MAILER=log`. Run `composer audit` to see the current list.

## Features

**Public**
- Landing page with live statistics, an urgent-request feed, and a blood-group
  compatibility section.
- Public blood-request browser with search, and filters for blood group,
  urgency, status and district.
- Donor directory with blood-group and district filters.
- Donation guide, eligibility rules, and a contact page.

**Requester**
- Publish a blood request with patient details, blood group, units required,
  hospital, location, needed-by date, urgency, and a contact number.
- Dependent division → district → upazila dropdowns backed by a small JSON API.
- Edit, approve, fulfil and cancel your own requests.
- Accept or decline the offers donors make on your requests.
- An inbox of in-app notifications.

**Donor**
- A profile with blood group, location, phone number and availability toggle.
- Automatic eligibility tracking based on a 120-day gap between donations.
- A list of matching open requests, filtered by blood group and district.
- Offer to donate, or withdraw an offer.
- A donation history.

**Administrator**
- Statistics dashboard: donors and requests per blood group, requests per
  status.
- User management: approve or revoke a donor, ban or unban a user.
- Request moderation: approve, cancel or fulfil any request.

**Platform**
- Automatic request expiry, both on a schedule and opportunistically on the
  request path, so no cron worker is required.
- A `/health` endpoint that reports on the application and the database.

## Roles and permissions

Three roles are stored on the `users` table: `user` (requester), `donor` and
`admin`.

- **Policies** — `BloodRequestPolicy`, `UserPolicy`, `RequestResponsePolicy`.
- **Gates** — `manage-users`, `moderate-requests`, `view-admin-dashboard`,
  `act-as-donor`, `create-requests`.
- **Middleware** — a `role` alias, plus `ForceHttps` and
  `ExpireStaleRequests`.

Administrators cannot be created through registration; the sign-up form only
offers the requester and donor roles.

## Privacy model

A donor's phone number is **never** published in the donor directory. It is
revealed only when a response on a blood request has been **accepted**, and
then only to the two sides of that accepted response.

Being signed in is not enough, and neither is the donor having opted into
public visibility. The rule is implemented in
`app/Services/ContactVisibilityService.php` and covered by
`tests/Feature/ContactPrivacyTest.php`.

## Local development

**Requirements:** PHP 8.4+, Composer 2, Node 18+.

```bash
# Install the PHP and JavaScript dependencies
composer install
npm install

# Prepare the environment
cp .env.example .env
php artisan key:generate

# Create the database and load the demo data
touch database/database.sqlite
php artisan migrate --seed

# Start the application
php artisan serve
```

Open <http://127.0.0.1:8000> and sign in with one of the
[demo accounts](#demo-credentials).

**Useful commands**

```bash
npm run dev                       # Vite dev server with hot reload
npm run build                     # Production asset build
php artisan serve                 # Application server
php artisan test                  # Run the test suite
vendor/bin/pint                   # Format the code
vendor/bin/pint --test            # Check the formatting without changing it
php artisan migrate:fresh --seed  # Rebuild the database from scratch
php artisan bloodlagbe:verify-locations   # Check the location data
php artisan bloodlagbe:verify-seed        # Check the seeded data
```

The local `.env` uses SQLite so that nothing has to be installed. To use
PostgreSQL locally, set `DB_CONNECTION=pgsql` and the `DB_*` variables.

## Project structure

```
app/
  Console/Commands/     ExpireBloodRequests, SeedIfEmpty, verification commands
  Enums/                Role
  Http/
    Controllers/        Public, donor, requester, admin and auth controllers
    Middleware/         EnsureUserHasRole, ForceHttps, ExpireStaleRequests
    Requests/           Form request validation
  Models/               User, BloodRequest, RequestResponse, DonationHistory,
                        Division, District, Upazila
  Policies/             BloodRequestPolicy, UserPolicy, RequestResponsePolicy
  Services/             Eligibility, Matching, Response, Stats, ContactVisibility
  View/Components/      Icon, Icons and the three layouts
build/                  The Vite plugin that inlines the Lucide icons
database/
  migrations/           Users, locations, requests, responses, notifications
  seeders/              Locations, demo accounts, users, blood requests
docker/                 entrypoint.sh, nginx.conf, supervisord.conf
resources/
  views/                Blade templates for every page
  js/app.js             Alpine.js and the location picker
  css/app.css           Tailwind entry point
routes/web.php          Public, authenticated, donor, requester and admin routes
tests/Feature/          Feature tests
```

## Testing

```bash
php artisan test
```

The suite covers the policies, the registration role rules, the role
middleware, the donor contact privacy rules, the page smoke tests for every
role, the location API, the icon rendering, and the demo accounts.

## Deployment to Render

The deployment uses a Docker container on Render's free plan and an **external
PostgreSQL database on Neon**. The database is deliberately *not* declared in
`render.yaml`, because Neon is a separate account.

### Creating the Neon database

1. Go to <https://neon.tech> and click **Sign up**. A GitHub account is the
   quickest way in.
2. Once signed in, click **Create project**.
3. Name it `blood-lagbe` and pick a region close to your users. The free
   plan's `aws-ap-southeast-1` (Singapore) works well for Bangladesh.
4. Choose the **Free** plan when asked, and let Neon create the database.
5. Neon opens the **Dashboard** for your project. Find the **Connection
   details** panel.
6. Click the **Connection string** tab, then the **URI** tab.
7. **Copy the normal (non-pooled) connection string.** It looks like this:

   ```
   postgresql://YOUR_USERNAME:YOUR_PASSWORD@ep-xxxx-yyyy.us-east-2.aws.neon.tech/neondb?sslmode=require
   ```

   > Use the plain **URI** tab, **not** the **Pooled** tab. The pooled
   > connection string points at the Neon connection pooler, which does not
   > work with every client and is not what the application expects.

8. Paste that string into a text editor for now. You will paste it into
   Render in the next step.

> The connection string contains your database password. Treat it like a
> password and never commit it to Git.

### Deploying with the Render Blueprint

1. Go to <https://render.com> and click **Get Started**, then sign in with
   GitHub.
2. On the Render dashboard click **New → Blueprint**.
3. Render asks you to connect a repository. Choose the `blood-lagbe`
   repository you pushed to GitHub and grant Render access.
4. Render detects `render.yaml` in the repository root and shows a preview of
   the service it will create. It should be a single **Web Service** named
   `blood-lagbe`, running on the **Free** plan.
5. Scroll down to the **Environment Variables** section. You will see the
   variables from `render.yaml` already filled in, with `DATABASE_URL` marked
   **sync: false**, which means Render will ask you for its value.
6. Click **Add** next to `DATABASE_URL` and paste the Neon connection string
   you copied in the previous section.
7. Press **Apply** to create the service.

Render then builds the Docker image and deploys it. The build runs the
migrations automatically, and the seeder runs only when the database is empty.

> **The first deploy takes a few minutes.** The image installs PHP
> extensions, Composer packages and the npm packages. Watch the progress under
> the **Logs** tab.

### Environment variables

These are set for you by `render.yaml`. Only `DATABASE_URL` needs a value that
only you can supply.

| Variable | Value | Why |
| --- | --- | --- |
| `APP_NAME` | `Blood Lagbe` | The name shown in the browser tab and the emails. |
| `APP_ENV` | `production` | Switches off development behaviour. |
| `APP_DEBUG` | `false` | Never leak stack traces to visitors. |
| `APP_KEY` | *generated by Render* | Encrypts sessions and cookies. Render generates it for you. |
| `APP_URL` | *your Render URL* | Used to build absolute links. Set it to `https://blood-lagbe.onrender.com` (or your own name). |
| `APP_TIMEZONE` | `Asia/Dhaka` | Correct times for Bangladesh. |
| `LOG_CHANNEL` | `stderr` | Render collects the container's standard error. |
| `SESSION_DRIVER` | `database` | Sessions survive the container restarting. |
| `SESSION_SECURE_COOKIE` | `true` | The cookie is only sent over HTTPS. |
| `CACHE_STORE` | `database` | No Redis is needed on the free plan. |
| `QUEUE_CONNECTION` | `sync` | The free plan has no queue worker. |
| `DATABASE_URL` | **your Neon URI** | The PostgreSQL connection string, with `sslmode=require`. |
| `DB_CONNECTION` | `pgsql` | Selects the PostgreSQL driver. |
| `DB_SSLMODE` | `require` | Neon's TLS requirement. |
| `MAIL_MAILER` | `log` | Emails are written to the log rather than sent. |

**Generating an `APP_KEY` yourself**, if you would rather set it by hand:

```bash
php artisan key:generate --show
```

Paste the printed value into Render's `APP_KEY` field. The value must start
with `base64:`.

### Verifying the deployment

1. Wait for the deploy to finish. The **Events** list shows a green
   `Deploy live` entry when it succeeded.
2. Open your Render URL. The landing page should show the live statistics and
   the urgent-request list.
3. Open `https://YOUR-URL.onrender.com/health`. You should get:

   ```json
   {
       "status": "ok",
       "database": "ok",
       "app": "Blood Lagbe",
       "environment": "production",
       "time": "2026-01-01T12:00:00+06:00"
   }
   ```

   A `database` value of `unavailable` means the `DATABASE_URL` is wrong.

4. Sign in at `/login` with `admin@bloodlagbe.test` and the password
   `password`, then open `/admin`. You should see the statistics dashboard.
5. Check the **Logs** tab for any errors.

> The free plan sleeps after 15 minutes of inactivity, so the first request
> after a pause takes roughly 30 seconds while the container wakes up. The
> instance is also restarted once a month, which is normal.

### Common deployment errors

| Symptom | Cause | Fix |
| --- | --- | --- |
| `SQLSTATE[HY000] [1045] Access denied for user` | The Neon password in `DATABASE_URL` is wrong, or the password contains a character that was not URL-encoded. | Re-copy the URI from Neon. If the password contains `@ : / ? # &`, it must be percent-encoded. |
| `could not translate host name` or `php_network_getaddresses` | The hostname is wrong or the string was pasted with line breaks. | Paste the URI as one single line. |
| `SSL connection error` | `sslmode` was dropped from the URI. | Make sure the string ends with `?sslmode=require`. |
| `no such table: users` | The migrations did not run. | Open the **Logs** tab and look for the migration output. Manually run `php artisan migrate --force` from the Render shell. |
| `The environment file is missing` or `APP_KEY not set` | `APP_KEY` is empty. | Set it in Render: **Environment** → add `APP_KEY` with the value from `php artisan key:generate --show`. |
| `419 Page Expired` on every form | The session is not persisting, usually because `SESSION_DRIVER` is `file` and the container filesystem is ephemeral. | Set `SESSION_DRIVER=database` and `CACHE_STORE=database`. |
| The build fails at `npm ci` | `package-lock.json` is out of sync with `package.json`. | Commit both files together. |
| The build fails at `composer install` | The `composer.lock` does not match `composer.json`. | Commit both files together. |
| The site returns a 500 on every page | Usually `APP_DEBUG=false` hides the real error. | Temporarily set `APP_DEBUG=true`, read the error in the **Logs** tab, then set it back. |
| The deploy succeeds but the site is empty | The seeder only runs when the database is empty. | Check whether the Neon database already has rows in `users`. |
| `Neon is currently suspended` | The free Neon project was idle for too long. | Sign in to the Neon dashboard and resume the project. |

## Final checklist

**Before pushing**

- [ ] `composer install` completes without errors.
- [ ] `npm install` completes without errors.
- [ ] `php artisan test` passes.
- [ ] `vendor/bin/pint --test` passes.
- [ ] `npm run build` succeeds.
- [ ] `npm audit` reports no vulnerabilities.
- [ ] `php artisan migrate:fresh --seed` succeeds.
- [ ] `.env` is listed in `.gitignore` and is not committed.
- [ ] `.env.example` contains no real credentials.
- [ ] No API keys, passwords or private keys are committed.

**After deploying**

- [ ] The landing page loads and shows live statistics.
- [ ] `/health` returns `"status": "ok"` and `"database": "ok"`.
- [ ] `/login` works and shows the demo accounts.
- [ ] The admin account reaches `/admin`.
- [ ] A donor account reaches `/donor` and sees matching requests.
- [ ] A requester account reaches `/my-requests` and can publish a request.
- [ ] A request can be published, offered to, accepted, and fulfilled.
- [ ] The donor's phone number is **not** visible until the offer is accepted.

## License

Released under the MIT license. This is a portfolio project and is not
affiliated with any government hospital or health organisation in Bangladesh.
