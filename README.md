# 🚀 SlotMaster - Ultimate SaaS Appointment Booking System

![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)
![Status](https://img.shields.io/badge/Status-Production--Ready-blue?style=for-the-badge)

**Launch your own Appointment Booking SaaS today!**  
SlotMaster is a premium, multi-tenant booking solution designed for salons, barbers, doctors, consultants, and service-based businesses. Built with high-performance PHP and a stunning modern UI, it’s the perfect tool to manage appointments, customers, and revenue.

---

## 📸 Screenshots

<div align="center">
  <p align="center">
    <i>(Add your screenshots here to showcase the stunning UI)</i>
  </p>
  <img src="https://via.placeholder.com/800x450.png?text=Dashboard+Overview" alt="Dashboard" width="800">
  <br>
  <img src="https://via.placeholder.com/400x225.png?text=Mobile+Booking" alt="Mobile Booking" width="400">
  <img src="https://via.placeholder.com/400x225.png?text=Analytics+Chart" alt="Analytics" width="400">
</div>

---

## ✨ Key Features

### 🎨 **Stunning Booking Experience**

- **Modern Glassmorphism Design:** A beautiful, high-converting public booking page.
- **Interactive Wizard:** Smooth step-by-step flow (Service Selection → Date & Time → Confirmation).
- **Multi-Language Support:** Full **Arabic (RTL)** and English support.
- **Dynamic Availability:** Smart time-slot calculation based on service duration and working hours.
- **Mobile Responsive:** Optimized for all devices with a custom mobile sidebar.

### 📊 **Powerful Admin Dashboard**

- **Real-Time Analytics:** Interactive **Chart.js** graphs showing booking trends.
- **Live Stats:** Instant view of Total Revenue, Today's Appointments, and Total Bookings.
- **Recent Activity:** Monitor the latest bookings as they happen.

### 🔔 **Smart Notifications System**

- **Real-Time Alerts:** **"Ding" sound effect** and red notification badge for new bookings.
- **Email Notifications:** Automatic email alerts sent to the business owner.
- **In-App History:** A dedicated notifications center.

### 👥 **Customer CRM & Management**

- **Client Database:** Automatically builds a list of unique customers.
- **Booking History:** Track customer loyalty and last visit dates.
- **Direct Action:** One-click contact options.

### 💼 **Business Tools**

- **Service Management:** Custom prices, durations, and unlimited services.
- **Availability Control:** Set your working hours and days off.
- **Booking Workflow:** Manage statuses (Pending, Confirmed, Completed, Cancelled).
- **CSV Export:** Professional reports for Excel/Google Sheets.

---

## 🛠️ Technology Stack

- **Backend:** PHP 8.0+ (Object-Oriented, PDO)
- **Database:** MySQL 5.7+
- **Frontend:** HTML5, CSS3 (Custom Premium Design), JavaScript (Vanilla)
- **Libraries:** FontAwesome 6, Flatpickr (Calendar), Chart.js (Analytics)
- **Security:** BCRYPT Password Hashing, PDO Prepared Statements, XSS Protection.

---

## 🚀 Installation Guide

### 1. Database Setup

1. Create a new MySQL database (e.g., `slotmaster_db`).
2. Import the single SQL file located at `sql/install.sql`.

### 2. Configuration

1. Open `config/config.php`.
2. Update the database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'slotmaster_db');
   define('DB_USER', 'root');
   define('DB_PASS', ''); // Your password
   ```
3. Set your `APP_URL` (e.g., `http://localhost/slotmaster`).

### 3. Launch

- Open your browser and go to your installation URL.
- **Register** a new business account.
- Start setting up your services!

---

## 📂 Folder Structure

```
/slotmaster
├── api/                # Real-time notification endpoints
├── assets/             # CSS, JS, Images
├── config/             # Database configuration
├── documentation/      # User guides and changelogs
├── includes/           # PHP Classes (Auth, Booking, Service, etc.)
├── sql/                # Single-file database installation
├── views/              # UI Views (Dashboard, Auth, etc.)
├── booking.php         # Public Booking Page (English)
├── booking_ar.php      # Public Booking Page (Arabic RTL)
├── index.php           # Entry point
└── LICENSE             # MIT License
```

---

## 💡 Support

For support, feature requests, or customization, please contact us via our CodeCanyon profile.

---

_© 2025 SlotMaster. All rights reserved._
