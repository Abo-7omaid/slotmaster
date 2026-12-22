# SlotMaster — Appointment Booking System

Multi-tenant **PHP 8 & MySQL** appointment booking web application designed for service-based businesses (salons, clinics, barbers, consultants). Built with object-oriented PHP, PDO prepared statements, a glassmorphism public booking page, and a responsive business dashboard.

---

## Screenshots

<p align="center">
  <img src="dashboard.png" alt="Admin Dashboard" width="85%" />
</p>
<p align="center">
  <img src="mobile.png" alt="Mobile Booking View" width="40%" />
  <img src="Booking.png" alt="Booking Flow" width="40%" />
</p>

---

## Key Features

- **Public Booking Page (`booking.php`):** Service selection, date/time scheduling, dynamic slot availability calculation based on service duration and working hours, and mobile-responsive UI.
- **Business Dashboard (`views/dashboard/`):**
  - Booking overview with analytics charts (**Chart.js**) and key metrics
  - Appointment status management and full booking list (`bookings.php`)
  - Service catalog CRUD with duration, price, currency, and active toggle (`services.php`)
  - Working hours & availability configuration (`availability.php`)
  - Customer directory & history (`customers.php`)
  - Report export (`reports.php`)
  - Notifications center with polling endpoint (`api/check_notifications.php`)
  - Business profile & settings (`settings.php`)
- **Authentication & Security:**
  - Business registration, login, and logout (`views/auth/`)
  - Password hashing with PHP's `password_hash()` / `password_verify()`
  - Session-checked API endpoints (`401 Unauthorized` when unauthenticated)
  - PDO database access layer

---

## Database Schema

Defined in `sql/install.sql` (**6 relational tables**, InnoDB, `utf8mb4`):

| Table | Purpose |
| :--- | :--- |
| `users` | Accounts with role (`admin`, `business`) |
| `business_profiles` | Business name, URL slug, contact details, logo, address |
| `services` | Service definitions, duration (minutes), price, currency, status |
| `bookings` | Scheduled customer bookings linked to services & businesses |
| `working_hours` | Per-business availability schedule |
| `notifications` | In-app notification records and unread tracking |

---

## Project Structure

```text
slotmaster/
├── api/
│   └── check_notifications.php   # JSON endpoint for unread notification count
├── assets/css/style.css          # Application styling
├── config/
│   └── config.example.php        # Sample DB & app configuration
├── documentation/                # Changelog, credits, and HTML docs
├── includes/classes/             # OOP backend classes
│   ├── Auth.php
│   ├── Availability.php
│   ├── Booking.php
│   ├── Business.php
│   ├── Database.php
│   ├── Notification.php
│   └── Service.php
├── sql/install.sql               # MySQL/MariaDB schema
├── views/
│   ├── auth/                     # Login, register, logout
│   └── dashboard/                # Dashboard pages + shared header/footer layout
├── booking.php                   # Public booking page
├── index.php                     # Entry point
└── LICENSE                       # MIT License
```

---

## Local Setup

1. **Requirements:** PHP 8.0+ (with `pdo_mysql`), MySQL 5.7+ or MariaDB 10.4+, Apache/Nginx (or PHP built-in server).
2. **Clone the repository:**
   ```bash
   git clone https://github.com/Abo-7omaid/slotmaster.git
   cd slotmaster
   ```
3. **Import the database:**
   - Create a database named `slotmaster_db`.
   - Import `sql/install.sql`.
4. **Configure the app:**
   - Copy `config/config.example.php` to `config/config.php`.
   - Set your local `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, and `APP_URL` values. *(Be sure not to commit `config/config.php` or real passwords.)*
5. **Open in browser:**
   - Navigate to your configured `APP_URL` and register a business account.

---

## License

Released under the [MIT License](LICENSE).

## Author

**Ahmed Alrubaiee** — [github.com/Abo-7omaid](https://github.com/Abo-7omaid)
