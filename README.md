# Vipasa Yoga — Live Yoga Booking & Studio Management Platform

A full-stack appointment booking and studio management platform for live 1:1 and group yoga sessions. Built with a native PHP 8.3+ MVC architecture (no heavy framework overhead), MySQL / MariaDB, server-rendered views, and vanilla ES6+ JavaScript & CSS3.

---

## Key Features

### Public Website & Discovery
- **Landing & Splash Pages (`/`, `/home`)**: Dynamic hero section, live studio metrics pulled from the database, certified instructor spotlights, featured programs, how-it-works flow, testimonials, blog highlights, interactive FAQ, contact form, and newsletter signup.
- **Services & Packages (`/services`)**: Browse service categories and session packages (1:1 drop-in sessions, weekly plans, monthly multi-session packages) with transparent pricing.
- **Instructors Directory (`/instructors`, `/instructors/{id}`)**: Browse active yoga trainers, specializations, experience, ratings, certificates, gallery images, and live availability.
- **Legal Pages**: Built-in `/privacy-policy`, `/terms-of-service`, and `/refund-policy` routes.

### Authentication, OAuth & RBAC
- **Account Management**: Email/phone login (`/login`), signup (`/signup`), email verification (`/verify-email`), and password reset flow (`/forgot-password`, `/reset-password`).
- **Google Sign-In**: OAuth 2.0 integration via `/auth/google` and `/auth/google/callback`.
- **Role-Based Access Control (RBAC)**: Distinct portals and middleware-enforced permissions for `client`, `instructor` (trainer), and `admin` roles.

### Progressive Client Onboarding & Health Intake
- **Stage 1 — Quick Intake (`/onboarding/get-started`)**: Fast initial profile setup before entering the client dashboard.
- **Stage 2 — Health & Safety Assessment (`/onboarding/health-assessment`)**: Required before a client's first booking, tailored by participant category (`child`, `teenager`, `adult`, `prenatal`, `postnatal`, `senior_citizen`) with medical history, pain assessment, doctor restrictions, review confirmation, and consent capture (`/api/consent`).
- **Stages 3–5 — Extended Profile (`/onboarding/wellness-profile`, `/onboarding/advanced-health`, `/onboarding/complete-profile`)**: Lifestyle, sleep, stress, medications, surgeries, fall risk, and long-term goals, tracked with profile edit history.

### Real-Time Scheduling & Client Portal (`/dashboard/*`)
- **Lazy Slot Materialization & Race-Safe Booking (`/booking/schedule`, `/booking/confirm/{ref}`)**: Generates available time slots from recurring instructor schedules and blocked dates, with atomic slot locking to prevent double-booking.
- **Client Dashboard**: Book sessions (`/dashboard/book`), manage upcoming and past bookings (`/dashboard/bookings`), request reschedules, cancel bookings, submit reviews, manage favorite instructors (`/dashboard/favorites`), and view notifications (`/dashboard/notifications`).
- **Invoices & Live Classrooms**: Join sessions via `/booking/{ref}/join` (Google Meet / Zoom links) and view/download PDF invoices via `/booking/{ref}/invoice` (`/dashboard/invoices`, `/dashboard/payments`).
- **Coupons**: Validate promotional discount codes at checkout via `/api/coupons/validate`.

### Multi-Gateway Payments & Webhooks
- **UPI QR Direct Transfer (`upi_qr`, default)**: Displays studio UPI ID and QR code, accepts UTR/reference numbers and payment proof screenshot uploads, and routes them through admin verification.
- **Razorpay & Stripe**: Supports card/netbanking/wallet checkout with signature-verified server-to-server webhooks (`/api/webhooks/razorpay`, `/api/webhooks/stripe`).
- **Mock Gateway**: `MockGateway` available for local/test flows.

### Trainer Portal (`/trainer/*`)
- **Booking & Reschedule Management**: Accept or reject pending bookings and approve or decline client reschedule requests.
- **Calendar & Availability**: Configure recurring weekly availability and manage blocked dates.
- **Students & Session Delivery**: View assigned students and health records, save session notes, attach meeting links, upload session resources, and mark sessions complete.
- **Profile & Earnings**: Track earnings (`/trainer/earnings`), view student reviews (`/trainer/reviews`), and manage trainer bio, avatar, gallery photos, and certificates (`/trainer/profile`).

### Admin Management & CMS (`/admin/*`)
- **Analytics Dashboard (`/admin`)**: Revenue summaries, booking pipeline metrics, payment status, and customer activity.
- **Operations**: Manage bookings (with meeting links, payment approval/rejection, rescheduling, and Excel export), packages, instructors, payments (approve/reject/delete), reviews moderation, calendar, notifications, and downloadable financial reports.
- **Customer Records & Exports**: Segment customers, inspect client health records (`/admin/customers/{id}/health-record`), and export to CSV or Excel.
- **Built-in CMS & Gallery (`/admin/content`, `/admin/gallery`)**: Edit landing page sections (hero, about, contact, testimonials, FAQs, programs, how-it-works, blog) and manage gallery images.
- **System Settings & Backups (`/admin/settings`)**: Manage site identity/logo, Google OAuth, payment gateways, mail configuration, security settings, and on-demand database backup downloads.

---

## Technology Stack

| Layer | Technology | Details |
| :--- | :--- | :--- |
| **Backend** | PHP 8.3+ (64-bit) | Custom MVC (`App\Core`), PSR-4 style autoloading, PDO prepared statements |
| **Database** | MySQL 8.0+ / MariaDB | InnoDB schema with migrations under `database/migrations/` |
| **Frontend** | Vanilla JS (ES6+) & CSS3 | Server-rendered PHP views enhanced with modular `fetch` API calls |
| **Exports & PDFs** | `dompdf/dompdf` (`^3.1`), `phpoffice/phpspreadsheet` (`^5.8`) | PDF invoice generation and Excel/CSV exports (pre-vendored in `vendor/`) |
| **Security** | Built-in Core & Middleware | CSRF tokens, Bcrypt passwords, `SecurityHeaders`, HTTP-only sessions, `RateLimiter`, RBAC |

---

## Getting Started

### 1. Prerequisites
- **PHP 8.3 or higher (64-bit)** (enforced by `vendor/composer/platform_check.php`) with extensions: `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `gd`, `zip`
- **MySQL 8.0+** or **MariaDB 10.4+**
- **Composer** (optional; dependencies are already vendored in `vendor/`, and `composer.phar` is included in the project root)

### 2. Installation & Local Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/vipasayoga-lgtm/Website.git
   cd Website
   ```

2. **Configure environment variables:**
   ```bash
   cp .env.example .env
   ```
   Update `.env` with your local database and app settings (note that `.env.example` defaults `DB_PORT=3307`; change to `3306` if your MySQL server runs on the default port):
   ```env
   APP_NAME="Vipasa Yoga"
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://localhost:8000
   APP_TIMEZONE=Asia/Kolkata
   APP_KEY=change-this-to-a-random-32-char-string

   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=vipasa_yoga
   DB_USER=root
   DB_PASS=
   ```

3. **Import the database:**
   Create the `vipasa_yoga` database, then import the full dump:
   ```bash
   mysql -u root -p vipasa_yoga < database/vipasa_yoga_production.sql
   ```
   Alternatively, import the base schema and seed data:
   ```bash
   mysql -u root -p vipasa_yoga < database/schema.sql
   mysql -u root -p vipasa_yoga < database/seed.sql
   ```
   If starting from `database/schema.sql`, apply any pending SQL files in `database/migrations/` (`002_*.sql` through `018_*.sql`) in order.

4. **Start the development server:**
   ```bash
   php -S localhost:8000 -t public
   ```
   Open **http://localhost:8000** in your browser.

   > **Apache Note:** Root `.htaccess` rewrites requests into `public/` and blocks direct access to sensitive paths (`.env`, `.git`, `app/`, `database/`, `storage/logs/`, `composer.*`), while `public/.htaccess` routes non-file requests through `public/index.php`.

---

## CLI Utilities & Scheduled Jobs

- **Send 24-hour and 1-hour session reminders:**
  ```bash
  php bin/send-reminders.php
  ```
- **Create an SQL database backup in `storage/backups/`:**
  ```bash
  php bin/backup-database.php
  ```

---

## Project Structure

```text
├── app/
│   ├── bootstrap.php            # Autoloader, .env loader, error/exception handler, session start
│   ├── Config/                  # app.php, database.php, routes.php
│   ├── Controllers/             # Web controllers + Admin/, Trainer/, and Api/ namespaces
│   ├── Core/                    # Auth, Csrf, Database, Env, GoogleOAuth, Mailer, Router, View, Payments/
│   ├── Middleware/              # Auth, Guest, Role, Permission, Csrf, RateLimit middlewares
│   ├── Models/                  # Database models (Booking, BookingSlot, ClientProfile, Instructor, Payment, etc.)
│   └── Views/                   # Server-rendered PHP views, layouts, partials, legal, errors
├── bin/                         # CLI runners (send-reminders.php, backup-database.php)
├── database/                    # schema.sql, seed.sql, vipasa_yoga_production.sql, migrations/
├── docs/                        # architecture.md
├── public/                      # Web root (index.php, .htaccess, assets/, uploads/)
├── storage/                     # backups/, cache/, logs/
├── vendor/                      # Pre-installed Composer dependencies (Dompdf, PhpSpreadsheet)
├── .env.example                 # Environment variable template
├── .htaccess                    # Root Apache rewrite and access rules
└── composer.json                # PHP dependency manifest
```

---

## Production Deployment Checklist

1. Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`.
2. Set a strong, unique random value for `APP_KEY`.
3. Serve over HTTPS and set `SESSION_SECURE_COOKIE=true`.
4. Configure production mail (`MAIL_DRIVER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`) and payment settings (`PAYMENT_MODE=production`, `PAYMENT_GATEWAY=upi_qr|razorpay|stripe`, plus gateway keys or UPI QR settings in `/admin/settings`).
5. If using Google Sign-In, set `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, and `GOOGLE_REDIRECT_URI` to your production callback URL (`https://yourdomain.com/auth/google/callback`).
6. Ensure `storage/` (`logs/`, `cache/`, `backups/`) and `public/uploads/` are writable by the web server user.
7. Configure cron jobs for reminders and automated backups:
   ```cron
   */15 * * * * /usr/bin/php /path/to/project/bin/send-reminders.php >> /path/to/project/storage/logs/reminders.log 2>&1
   0 2 * * * /usr/bin/php /path/to/project/bin/backup-database.php >> /path/to/project/storage/logs/backup.log 2>&1
   ```

---

## License

This project is proprietary and confidential. All rights reserved.
