# Basic Canteen Ordering System

A web based canteen ordering application built using PHP, MySQL, HTML, CSS, and JavaScript. The application allows users to browse the menu, place food orders, select pickup slots, and track their orders, while providing an admin panel for managing food items and order status.

---

## Features

- User Registration & Login
- Browse Food Menu
- Search and Filter Menu Items
- Shopping Cart
- Pickup Slot Selection
- Order Placement & Tracking
- Admin Dashboard
- Food & Order Management

---

## Technology Stack

**Frontend:** HTML, CSS, JavaScript

**Backend:** PHP 8.x or above

**Database:** MySQL

**Development Environment:** XAMPP

---

## Project Structure

```
admin/
css/
database/
images/
includes/
index.php
login.php
signup.php
menu.php
order.php
track_order.php
```

---

## Getting Started

### 1. Clone the repository

```bash
git clone https://github.com/Saloni376/Basic-Canteen-Ordering-System.git
```

Or download the project as a ZIP file from GitHub.

### 2. Place the project

Copy the project folder into the XAMPP **htdocs** directory.

```
C:\xampp\htdocs\
```

### 3. Start XAMPP

Open the XAMPP Control Panel and start:

- Apache
- MySQL

### 4. Create the database

Open phpMyAdmin:

```
http://localhost/phpmyadmin
```

Create a database named:

```
canteen_db
```

### 5. Import the database

Import the SQL file available in the **database** folder.

### 6. Configure the database connection

Open:

```
includes/db_connect.php
```

Update the database configuration according to your local MySQL setup.

Example:

```php
$servername = "localhost";
$username = "root";
$password = "";
$database = "canteen_db";
```

> **Note:** Database credentials may differ depending on your local MySQL/XAMPP configuration.

### 7. Run the project

Open your browser and visit:

```
http://localhost/canteen_project
```

---

