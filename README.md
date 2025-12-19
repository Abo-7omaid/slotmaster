# 🚀 SlotMaster - Ultimate SaaS Appointment Booking System

**Launch your own Appointment Booking SaaS today!**  
SlotMaster is a premium, multi-tenant booking solution designed for salons, barbers, doctors, consultants, and service-based businesses. Built with high-performance PHP and a stunning modern UI, it’s the perfect tool to manage appointments, customers, and revenue.

---

## ✨ Key Features

### 🎨 **Stunning Booking Experience**

- **Modern Glassmorphism Design:** A beautiful, high-converting public booking page.
- **Interactive Wizard:** Smooth step-by-step flow (Service Selection → Date & Time → Confirmation).
- **Dynamic Availability:** Smart time-slot calculation based on service duration and working hours.
- **Mobile Responsive:** Looks perfect on phones, tablets, and desktops.

### 📊 **Powerful Admin Dashboard**

- **Real-Time Analytics:** Interactive **Chart.js** graphs showing booking trends over the last 7 days.
- **Live Stats:** Instant view of Total Revenue, Today's Appointments, and Total Bookings.
- **Recent Activity:** Monitor the latest bookings as they happen.

### 🔔 **Smart Notifications System**

- **Real-Time Alerts:** **"Ding" sound effect** and red notification badge when a new booking arrives.
- **Email Notifications:** Automatic email alerts sent to the business owner for every new booking.
- **In-App History:** A dedicated notifications center to track all system events.

### 👥 **Customer CRM & Management**

- **Client Database:** Automatically builds a list of unique customers with their contact info.
- **Booking History:** Track how many times a customer has booked and their last visit.
- **Direct Action:** One-click email button to contact your clients.

### 💼 **Business Tools**

- **Service Management:** Create unlimited services with custom prices and durations.
- **Availability Control:** Set your working hours and days off.
- **Booking Workflow:** Mark appointments as **Completed** or **Cancelled**.
- **Revenue Tracking:** Smart revenue calculation that only counts completed appointments.
- **CSV Export:** Download your entire booking history to Excel/CSV for offline analysis.

---

## 🛠️ Technology Stack

- **Backend:** PHP 8.0+ (Object-Oriented, PDO)
- **Database:** MySQL 5.7+
- **Frontend:** HTML5, CSS3 (Custom Premium Design), JavaScript (Vanilla)
- **Libraries:** FontAwesome 6, Flatpickr (Calendar), Chart.js (Analytics)
- **Security:** BCRYPT Password Hashing, PDO Prepared Statements, XSS Protection.
  define('DB_HOST', 'localhost');
  define('DB_NAME', 'slotmaster_db');
  define('DB_USER', 'root');
  define('DB_PASS', ''); // Your password
  ```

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
├── assets/             # CSS, JS, Images
├── config/             # Database configuration
├── includes/           # PHP Classes (Auth, Booking, Service, etc.)
├── sql/                # Database import files
├── views/              # UI Views (Dashboard, Auth, etc.)
├── booking.php         # Public Booking Page
├── index.php           # Entry point
└── README.md           # Documentation
```

---

## 💡 Support

For support, feature requests, or customization, please contact us via our CodeCanyon profile.

---

_© 2025 SlotMaster. All rights reserved._
