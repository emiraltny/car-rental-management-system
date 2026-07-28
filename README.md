# 🚗 Car Rental Management System

[![PHP Version](https://img.shields.io/badge/PHP-7.4%2B%20%7C%208.x-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-3.3-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=for-the-badge)](LICENSE)

A **Full-stack PHP/MySQL Car Rental & Fleet Booking Platform with real-time currency API and role-based Admin Panel**.

This project provides an end-to-end web application solution for car rental agencies and fleet management. It features a seamless customer booking workflow, live exchange rate conversion, promotional campaign support, and a feature-rich admin & manager management console.

---

## 📋 Table of Contents

- [Key Features](#-key-features)
  - [Customer Portal](#-customer-portal)
  - [Admin & Manager Control Panel](#-admin--manager-control-panel)
- [Tech Stack](#-tech-stack)
- [Project Architecture & Directory Structure](#-project-architecture--directory-structure)
- [Getting Started](#-getting-started)
  - [Prerequisites](#prerequisites)
  - [Database Setup](#database-setup)
  - [Configuration & Running](#configuration--running)
- [License](#-license)

---

## ✨ Key Features

### 👤 Customer Portal
* **Advanced Car Search & Filter:** Filter vehicles by brand, fuel type, seating capacity, vehicle category, and pickup location.
* **Vehicle Details & Availability Check:** View detailed specifications, multi-angle images, and perform real-time date availability checks.
* **Real-time Currency Converter API:** Dynamically converts prices across **USD ($)**, **EUR (€)**, and **TRY (₺)** based on live rates from ExchangeRate-API.
* **Promotional Campaign Engine:** Applies active percentage discounts on vehicle rentals automatically.
* **Online Booking & Checkout:** Guided booking pipeline with simulated payment processing and instant status reflection.
* **Customer Dashboard:** Manage profiles, update security credentials, inspect booking history (Pending/Confirmed/Canceled), and submit testimonials.

### 🛡️ Admin & Manager Control Panel
* **Role-Based Account Management:** Differentiated administrative and manager permissions.
* **Fleet Management (CRUD):** Add, update, and manage vehicles along with image uploads, accessories, pricing, and branch assignments.
* **Branch & Brand Management:** Organize inventory by brand and pickup branch locations.
* **Reservation Lifecycle Control:** Filter and manage incoming bookings by status (New, Confirmed, Canceled).
* **Campaign & Insurance Management:** Define custom seasonal campaigns and add-on insurance plans.
* **Reviews & Inquiries:** Moderate customer testimonials, handle contact messages, and manage newsletter subscribers.

---

## 🛠️ Tech Stack

* **Backend:** PHP (PDO - PHP Data Objects for safe prepared statements)
* **Database:** MySQL
* **Frontend:** HTML5, CSS3, JavaScript (jQuery, Bootstrap 3, Slick Slider, Owl Carousel, FontAwesome)
* **API Integration:** ExchangeRate-API (REST API for live forex rates)

---

## 📂 Project Architecture & Directory Structure

```
CarRental/
├── admin/                     # Admin panel dashboard and management files
│   ├── includes/              # Admin layout headers, sidebars, configs
│   ├── img/                   # Admin media assets and vehicle uploads
│   ├── dashboard.php          # Main analytics and metric overview
│   ├── post-vehicle.php       # Add new fleet vehicle
│   └── ...                    # CRUD handlers for brands, campaigns, bookings
├── assets/                    # Public frontend assets (CSS, JS, fonts, images)
├── includes/                  # Global frontend templates & database connection
│   ├── config.php             # PDO Database configuration file
│   ├── header.php             # Navigation header
│   └── footer.php             # Global footer component
├── car-listing.php            # Vehicle catalog page with filters
├── vehicle-details.php        # Detailed view and booking form for selected car
├── my-bookings.php            # User reservation history and tracking
├── check-availability.php     # Real-time date validation API endpoint
├── payment.php                # Payment workflow handler
├── car_rental_db.sql          # Core MySQL database schema dump
├── LICENSE                    # MIT License file
└── README.md                  # Project documentation
```

---

## 🚀 Getting Started

### Prerequisites
Make sure you have a local PHP server environment installed:
* [XAMPP](https://www.apachefriends.org/) / [WAMP](https://www.wampserver.com/en/) / [MAMP](https://www.mamp.info/)
* PHP 7.4 or higher
* MySQL 5.7+ or MariaDB

### Database Setup
1. Open **phpMyAdmin** (typically at `http://localhost/phpmyadmin/`).
2. Create a new database named `car_rental_db`.
3. Click on the **Import** tab and select the `car_rental_db.sql` file included in the root directory.
4. Click **Go** to execute and import all database tables and sample data.

### Configuration & Running
1. Clone or copy the project into your local server root directory:
   * **XAMPP:** `C:/xampp/htdocs/car-rental-management-system`
   * **WAMP:** `C:/wamp64/www/car-rental-management-system`
2. Open `includes/config.php` and verify your database connection credentials:
   ```php
   define('DB_HOST','localhost');
   define('DB_USER','root');        // Your DB Username
   define('DB_PASS','');            // Your DB Password
   define('DB_NAME','car_rental_db');
   ```
3. Access the application in your browser:
   * **Customer Portal:** `http://localhost/car-rental-management-system/`
   * **Admin Panel:** `http://localhost/car-rental-management-system/admin/`

---

## 📜 License

Distributed under the MIT License. See [`LICENSE`](LICENSE) for more details.
