# Silent Guardian Web Application

A full-stack web application for product enquiry, order management, and manager administration, built with HTML, CSS, PHP, and MySQL.

---

## Project Overview

Silent Guardian is a responsive web application designed to simulate a real-world product website with enquiry and order processing functionality.
This project demonstrates the integration of front-end and back-end technologies, including multi-page form handling, server-side validation, session management, and database administration.

---

## Features

- Product enquiry form with client-side and server-side validation
- Multi-step order flow: Enquiry → Payment → Receipt
- PHP Session & SessionStorage for cross-page data persistence
- MySQL database integration for storing and managing orders
- Manager portal: register, login, logout, order dashboard
- Responsive design (desktop, tablet, mobile)
- Custom CSS with partial Bootstrap usage (product page & enhancements)
- Web Notification API for payment success alerts
- Hamburger menu with `window.matchMedia()` responsive detection

---

## Browser APIs Used

| API | Purpose |
|-----|---------|
| **SessionStorage API** | Persists form data across pages |
| **Web Notification API** | Shows desktop notification on payment success |
| **window.matchMedia()** | Detects screen size for responsive navigation |

---

## Tech Stack

| Layer | Technology |
|-------|------------|
| Frontend | HTML5, CSS3, JavaScript (Vanilla), Bootstrap 5 (partial) |
| Backend | PHP |
| Database | MySQL (MariaDB via phpMyAdmin) |

---

## System Architecture

```
User → Enquiry Form (JS validation + SessionStorage)
     → Payment Page (PHP + SessionStorage)
     → process_order.php (server-side validation + MySQL INSERT)
     → Receipt Page

Manager → Login / Register → Manager Dashboard (MySQL queries)
```

---

## Project Structure

```
├── index.php
├── product.php
├── enquiry.php
├── about.php
├── enhancements.php
├── enhancements2.php
├── enhancements3.php
├── payment.php
├── process_order.php
├── receipt.php
├── manager.php
├── manager_login.php
├── manager_logout.php
├── manager_register.php
├── header.inc
├── footer.inc
├── settings.example.php   ← copy to settings.php and fill in DB credentials
├── Styles/
│   ├── style.css
│   ├── tablet.css
│   └── mobile.css
├── Images/
├── scripts/
│   ├── enhancements.js
│   └── part2.js
└── README.md
```

---

## Setup

1. Clone the repository
2. Copy `settings.example.php` to `settings.php` and fill in your database credentials
3. Import the database schema into MySQL
4. Run on a local PHP server (e.g. XAMPP, MAMP) or a remote host

---

## Screenshots

> (Add screenshots here)
- Homepage
- Product page
- Enquiry form
- Payment page
- Manager dashboard
- Mobile view

---

## What I Learned

- How to connect front-end forms with back-end processing
- Implementing server-side validation and data sanitisation in PHP
- Using SessionStorage to pass data between multiple pages
- Designing and managing relational databases with MySQL
- Building responsive layouts for desktop, tablet, and mobile
- Structuring a full-stack web application with a manager portal
