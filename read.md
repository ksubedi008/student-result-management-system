# 🎓 Student Result Management System (SRMS)

A modern, responsive web application built with PHP and MySQL that allows educational institutions to seamlessly manage students, classes, subjects, and examination results. 

The system features a sleek, dark-themed administrative dashboard for staff and a stylish, glassmorphism-inspired public portal for students to securely check their grades.

## ✨ Key Features

**For Administrators:**
* 📊 **Interactive Dashboard:** Get a quick overview of total registered students, active classes, subjects, and declared results.
* 🏫 **Class & Section Management:** Create and manage distinct classes organized by sections (e.g., Class 10 - Section A).
* 📚 **Subject Management:** Define subjects and link them to specific classes using the "Subject Combination" module.
* 🧑‍🎓 **Student Profiles:** Register students, assign them to classes, and manage their demographic data and account status.
* 📝 **Result Processing:** Seamlessly declare, edit, and update student marks. Includes automated duplicate-entry prevention.
* 📢 **Notice Board:** Publish and manage official announcements visible on the public portal.

**For Students:**
* 🔍 **Secure Result Portal:** A responsive, glassmorphism-styled search page to find results using a Roll ID and Class selection.
* 📄 **Digital Transcript:** View a clean, printable result card calculating total marks, percentage, and Pass/Fail status.

## 🛠️ Technology Stack

* **Frontend:** HTML5, CSS3, JavaScript
* **UI Framework:** Bootstrap 5, Bootstrap Icons
* **Data Grid:** DataTables (for searchable, sortable tables)
* **Backend:** PHP (Built with the secure PDO database extension)
* **Database:** MySQL

## 🚀 Installation & Setup

Follow these steps to run the project locally on your machine using XAMPP/WAMP, or to deploy it to a live server.

### 1. Database Setup
1. Open phpMyAdmin and create a new database (e.g., `srms_db`).
2. Navigate to the **Import** tab.
3. Upload and execute the provided `srms.sql` file to generate the required tables and structure.

### 2. Project Configuration
1. Clone or download this repository and place it in your local server directory (e.g., `htdocs` for XAMPP).
2. Open the `includes/config.php` file.
3. Update the database connection variables to match your environment:

```php
define('DB_HOST','localhost');      // Your database host
define('DB_USER','root');           // Your database username
define('DB_PASS','');               // Your database password
define('DB_NAME','srms_db');        // The database name you created