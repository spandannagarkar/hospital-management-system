# 🏥 Hospital Management System

A complete Hospital Management System built using **PHP**, **MySQL**, **HTML**, and **CSS**, designed for managing patients, doctors, appointments, wards, and user authentication.
# 📌 Features

# 🔐 User Management

* Login & Register pages
* Basic authentication *(no password hashing as required)*

# 🧑‍⚕️ Patient Management

* Add patient details
* View patient list
* No update/delete options *(as requested)*

# 🏥 Ward Management

* `ward.php` accessible from `welcom.php`
* Shows specific ward information

# 📅 Appointment System

* Patients can schedule appointments
* `appointment.php` inside the **appointments** folder
* `appointments.php` opens from `welcom.php`

# 🗂 Admin Dashboard (`welcom.php`)

Includes:

* Patient List
* Ward
* Appointments Scheduled by Patients

---

## 🗄 Database

* Database name: **hospital_db**
* SQL export file: `database/hospital_db.sql`
* Database connection through `db.php`

---

# 🛠️ Tech Stack

 **Frontend:** HTML, CSS
 **Backend:** PHP
 **Database:** MySQL
 **Server:** XAMPP (Apache + MySQL)


PROJECT STRUCTURE 

hospital-management-system/
│── appointments/
│   ├── appointment.php
│   ├── appointments.php
│── database/
│   └── hospital_db.sql
│── css/
│── images/
│── db.php
│── welcom.php
│── register.php
│── login.php
│── list.php
│── ward.php
│── patient.php
└── README.md

How to Run the Project
1. Download XAMPP and start Apache & MySQL
2. Copy the project folder into:  xampp/htdocs/
3. Import database:
   - Open phpMyAdmin → Create database `hospital_db`
   - Import `hospital_db.sql`
4. Open browser:
   http://localhost/hospital-management-system/welcom.php

**This project demonstrates basic hospital workflow automation using PHP and MySQL as part of my academic full-stack development work.**
