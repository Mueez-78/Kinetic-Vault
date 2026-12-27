<h1 align="center">🔐 Kinetic Vault</h1>

<p align="center">
  <b>A contactless smart-locker rental platform.</b><br/>
  Book a locker online, pay with ToyyibPay, and unlock it from your phone through an ESP32-controlled electromagnetic lock.
</p>

<p align="center">
  <img alt="Laravel 12" src="https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white">
  <img alt="PHP 8.2+" src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white">
  <img alt="Tailwind CSS" src="https://img.shields.io/badge/Tailwind_CSS-38B2AC?logo=tailwindcss&logoColor=white">
  <img alt="SQLite" src="https://img.shields.io/badge/SQLite-default-003B57?logo=sqlite&logoColor=white">
  <img alt="ESP32" src="https://img.shields.io/badge/IoT-ESP32-E7352C?logo=espressif&logoColor=white">
  <img alt="Payments" src="https://img.shields.io/badge/Payments-ToyyibPay-1FA971">
</p>

---

## 📖 Overview

**Kinetic Vault** (UI name: *SmartLock*) is a full-stack web application plus IoT integration for renting smart lockers by the hour. A user registers, picks an available locker, pays online, and the system tells the locker's ESP32 microcontroller to open the door. While the rental runs, the platform tracks time, sends notifications, lets the user extend, and automatically detects **overstays** and bills a **penalty**. Administrators get a mobile-friendly portal for lockers, users, finance, vouchers, support reports, hardware health and audit logs.

![System architecture](docs/images/system-architecture.webp)

## ✨ Features

### 👤 User
| Feature | Details |
|---|---|
| **Registration & login** | Email/password, or **Google OAuth** (Laravel Socialite). Suspended accounts are logged out automatically. |
| **Locker discovery** | Browse lockers with live status counts, search by location, filter by size (Small / Medium / Large). |
| **Booking & checkout** | Choose a rental duration, apply a **voucher code**, review the price summary. The chosen locker is **held for 5 minutes** while the user pays. |
| **Online payment** | Hosted checkout via **ToyyibPay** (FPX / cards). One active rental per user is enforced. |
| **Contactless unlock** | Door is opened automatically after successful payment and can be re-opened from the dashboard while the rental is active. |
| **Usage monitoring** | Dashboard with the active rental, remaining time, and recent activity feed. |
| **Extend rental** | Pay for extra hours without leaving the locker. |
| **Overstay penalty** | Overdue rentals are flagged automatically; the user pays a penalty (billed per 15-minute block) to regain 15 minutes of access. |
| **Receipts & history** | Payment history, on-screen receipts, and **receipt e-mails** (`ReceiptMail`). |
| **Notifications** | In-app alert centre (mark read / mark all read / clear). |
| **Help desk** | Report an issue with a locker (category, description, attachment); read the admin's reply. |
| **Profile** | Edit info and upload a profile picture. |

### 🛠️ Admin
| Area | Details |
|---|---|
| **Dashboard** | Total lockers, active rentals, today's revenue, open reports, locker utilization bar, hardware (battery) status, recent activity. |
| **Locker management** | Add / edit / delete lockers, toggle maintenance (per locker or all at once), set per-size pricing. |
| **Emergency overrides** | **Force unlock** a locker, or **force-reset** it to *Available* (terminating its active rental). |
| **Finance** | Total / rental / penalty revenue and the latest transactions. |
| **Users** | User list with rental counts, detail view, **suspend / reactivate** accounts. |
| **Vouchers** | Create vouchers (code, discount, usage limit, expiry) and delete them. |
| **Reports / support** | View, update status and reply to user-submitted issue reports. |
| **Audit logs** | Searchable history of admin actions, payments, rentals and overrides. |
| **Settings** | Notification toggles, auto-unlock, auto-penalty, bulk maintenance mode. |

### 📡 IoT & hardware
- **ESP32** polls the server for each locker's `door_action` (`OPEN` / `IDLE` / `COMPLETED`) and acknowledges it.
- **Relay module → electromagnetic lock** performs the physical unlock.
- **Magnetic reed switch** reports door closed/open; the server notifies the renter that the locker is securely locked.
- **Battery voltage** is reported by the ESP32 and surfaced as a percentage / Online-Offline badge in the admin dashboard.

## 🏗️ Architecture

```mermaid
flowchart LR
    U[👤 User<br/>Browser / Mobile] -->|Book & pay| W[Laravel 12 Web App]
    A[🧑‍💼 Admin] -->|Admin portal| W
    W <-->|createBill / return URL| T[ToyyibPay]
    W <-->|OAuth| G[Google]
    W --> DB[(Database)]
    W -->|Receipt| M[Mail]
    E[ESP32] <-->|HTTP REST<br/>/api/*| W
    E --> R[Relay] --> L[Electromagnetic lock]
    S[Reed switch] --> E
```

**Rental lifecycle**

```
Available ──(checkout)──▶ Reserved (5 min) ──(payment ok)──▶ Occupied / Rental Active
                                                                │  door_action = OPEN
                                       ┌────────────────────────┤
                                       ▼                        ▼
                                  Extend (+hours)        end_time passes
                                                                │
                                                       Overdue + Penalty (RM / 15 min)
                                                                │ pay penalty
                                                       +15 min access → Finish → Available
```

## 🎨 UI Design

The interface is designed mobile-first. Wireframes for the main flows:

**User app — Find Lockers → Confirm Booking → Payment**

![User wireframes](docs/images/wireframes-user.png)

**Admin app — Dashboard → Finance → Lockers**

![Admin wireframes](docs/images/wireframes-admin.png)

## 🧰 Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.2+, **Laravel 12**, Eloquent ORM, Laravel Sanctum, Laravel Socialite |
| Frontend | Blade templates, Tailwind CSS (CDN in views; Tailwind 4 + Vite configured), Font Awesome, Inter font |
| Database | SQLite by default (any Laravel-supported DB works) |
| Payments | [ToyyibPay](https://toyyibpay.com) API |
| Auth | Session auth + Google OAuth 2.0 |
| IoT | ESP32, relay module, electromagnetic lock, magnetic reed switch, REST over Wi-Fi |
| Tooling | PHPUnit, Laravel Pint, Laravel IDE Helper, GitHub Actions |

## 📁 Project Structure

```
Kinetic-Vault/
├── app/
│   ├── Http/Controllers/
│   │   ├── LockerController.php       # booking, payment, extend, penalty, unlock, ESP32 endpoints
│   │   ├── AdminController.php        # dashboard, users, finance, vouchers, audit logs
│   │   ├── Admin/SettingsController.php
│   │   ├── IssueReportController.php  # help desk (user + admin)
│   │   ├── GoogleAuthController.php   # Google OAuth
│   │   ├── ULoginController.php / URegisterController.php
│   │   ├── RentalController.php / UserController.php
│   ├── Http/Middleware/CheckSuspended.php
│   ├── Mail/ReceiptMail.php
│   └── Models/  User, Locker, Rental, Payment, Penalty, Receipt, Voucher,
│                IssueReport, Notification, AuditLog, Setting
├── database/migrations/               # schema (see below)
├── database/seeders/                  # demo user + admin account
├── resources/views/
│   ├── account/  user/  admin/  emails/  layouts/
├── routes/
│   ├── web.php                        # user + admin web routes
│   └── api.php                        # ESP32 hardware endpoints
├── docs/images/                       # README images
└── public/images/                     # app icons / logos
```

## 🗄️ Data Model

| Table | Purpose |
|---|---|
| `users` | Accounts: `role` (`user` / `admin`), `status` (`active` / `suspended`), `google_id`, profile image |
| `lockers` | `locker_code`, `location`, `size`, `rate`, `status` (Available / Reserved / Occupied / Maintenance), `door_action`, `reserved_until`, `battery_voltage` |
| `rentals` | User ↔ locker booking with `start_time`, `end_time`, `status` (Pending / Active / Overdue / Completed) |
| `payments` | Rental, extension and penalty payments with ToyyibPay `bill_code` / `transaction_id` |
| `penalties` | Overstay minutes, amount and paid status |
| `receipts` | Unique receipt number per payment |
| `vouchers` | Discount code, usage limit, used count, expiry |
| `issue_reports` | Help-desk tickets, status and admin reply |
| `notifications` | In-app notification feed |
| `audit_logs` | Activity history |
| `settings` | Admin notification / automation toggles |

## 🔌 Hardware API (ESP32)

All endpoints are in `routes/api.php` and are served under `/api`.

| Method | Endpoint | Purpose |
|---|---|---|
| `GET` | `/api/locker-status/{id}` | ESP32 polls the locker's pending `door_action` (`OPEN`, `IDLE`, `COMPLETED`) and status |
| `POST` | `/api/locker-update/{id}` | ESP32 acknowledges the command → server resets `door_action` to `IDLE` |
| `POST` | `/api/locker-battery/{id}` | Reports battery `voltage` (sent every ~60 s) |
| `POST` | `/api/locker-hardware-status` | Reports `locker_code` + `door_status` (e.g. `CLOSED` from the reed switch) |

Typical unlock flow: payment succeeds → server sets `door_action = OPEN` → ESP32 sees `OPEN`, energises the relay to release the electromagnetic lock → ESP32 calls `locker-update` → door closes → reed switch triggers `locker-hardware-status` with `CLOSED`.

## 💸 Pricing & Penalty Rules

- Each locker has an hourly **rate** (set per size from the admin portal).
- **Total = rate × hours − voucher discount.**
- A locker is **reserved for 5 minutes** during checkout, then released automatically.
- Users may hold **one active rental** at a time.
- **Overstay penalty** is charged in 15-minute blocks (rounded up):

| Size | Penalty per 15 min |
|---|---|
| Small | RM 1.50 |
| Medium | RM 2.50 |
| Large | RM 3.50 |

Paying a penalty clears the overdue state and grants **15 minutes** to collect belongings.

## 🚀 Getting Started

### Prerequisites
- PHP **8.2+** with `pdo_sqlite` (or your DB driver of choice), `mbstring`, `curl`, `dom`
- [Composer](https://getcomposer.org)
- Node.js 18+ and npm
- A [ToyyibPay](https://toyyibpay.com) sandbox account (for payments)
- *(Optional)* Google Cloud OAuth credentials (for Google sign-in)

### Installation

```bash
git clone https://github.com/Mueez-78/Kinetic-Vault.git
cd Kinetic-Vault
```

```bash
composer run setup
```

`composer run setup` installs PHP dependencies, creates `.env`, generates the app key, runs migrations, installs npm packages and builds assets. If you prefer to do it by hand:

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install && npm run build
```

### Environment variables

Edit `.env` and add the payment / OAuth settings:

```dotenv
APP_URL=http://localhost:8000

# ToyyibPay (use the sandbox URL while developing)
TOYYIBPAY_URI=https://dev.toyyibpay.com/
TOYYIBPAY_SECRET=your-user-secret-key
TOYYIBPAY_CATEGORY=your-category-code

# Google OAuth (optional)
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT="${APP_URL}/auth/google/callback"

# Mail (receipts) – `log` writes e-mails to storage/logs
MAIL_MAILER=log
```

> `TOYYIBPAY_URI` must end with a trailing slash — the code appends `index.php/api/createBill` and the bill code to it.

### Run

```bash
composer run dev
```

This starts the PHP server, queue worker, log tail and Vite. Or just:

```bash
php artisan serve
```

Open <http://localhost:8000>.

### Default accounts (seeded)

| Role | Email | Password |
|---|---|---|
| Admin | `admin@gmail.com` | `admin123` |
| Test user | `test@example.com` | `password` |

> ⚠️ **Change the admin password immediately** on any non-local deployment.

Admins are redirected to `/admin/dashboard` after login. Add some lockers at `/admin/lockers` (set a size, location and rate) so users have something to rent.

### Tests

```bash
composer test
```

## 🗺️ Main Routes

| Area | Routes |
|---|---|
| Auth | `/login`, `/register`, `/auth/google/redirect`, `/auth/google/callback`, `/logout` |
| User | `/home`, `/lockers`, `/booking`, `/checkout`, `/my-rentals`, `/extend`, `/history`, `/receipt/{id}`, `/alerts`, `/report`, `/profile` |
| Payment returns | `/payment/return`, `/penalty/process`, `/penalty/return`, `/extend/return` |
| Admin | `/admin/dashboard`, `/admin/lockers`, `/admin/users`, `/admin/finance`, `/admin/vouchers`, `/admin/reports`, `/admin/audit-logs`, `/admin/settings` |
| Hardware | `/api/locker-status/{id}`, `/api/locker-update/{id}`, `/api/locker-battery/{id}`, `/api/locker-hardware-status` |

## ⚠️ Known Limitations & Roadmap

This project is a working prototype; before a production rollout consider:

- [ ] Protect `/admin/*` routes with an **admin-role middleware** (currently route-level auth is only applied to user routes).
- [ ] Authenticate **ESP32 API calls** (e.g. a device token via Sanctum) — endpoints are currently open.
- [ ] Implement a server-side **ToyyibPay callback / signature check** and re-calculate price on the server instead of trusting form input.
- [ ] Move the overdue/expiry "sweeper" from the `/home` route into a **scheduled command** (`php artisan schedule:run`).
- [ ] Replace the Tailwind CDN script with the compiled Vite build.
- [ ] Add more feature tests (booking, payment, penalty, hardware endpoints).
- [ ] Planned from the design: Touch 'n Go e-wallet, intrusion alerts, and richer revenue analytics.

## 🤝 Contributing

1. Fork the repo and create a feature branch (`git checkout -b feature/my-feature`)
2. Commit your changes
3. Push the branch and open a Pull Request

## 📄 License

Built on the [Laravel](https://laravel.com) framework, which is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
