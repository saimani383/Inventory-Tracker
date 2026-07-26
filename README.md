#INTERN ID:CITS5404

# Inventory-Tracker

# 📦 Inventory Tracker

A web-based **Inventory Tracker** built using **PHP** and **MySQL** that helps manage inventory records efficiently. The application allows users to add, update, delete, and monitor products while maintaining accurate stock information in a centralized database.

---

## 🚀 Features

* ➕ Add new inventory items
* ✏️ Update existing product details
* ❌ Delete inventory records
* 🔍 Search and filter products
* 📊 Track product quantity and stock availability
* 💾 Store data securely using MySQL
* 🖥️ Simple and user-friendly interface

---

## 🛠️ Tech Stack

| Technology | Purpose                   |
| ---------- | ------------------------- |
| PHP        | Backend Development       |
| MySQL      | Database Management       |
| HTML5      | Structure                 |
| CSS3       | Styling                   |
| JavaScript | Client-side Interactivity |
| XAMPP/WAMP | Local Development Server  |

---

## 📂 Project Structure

```text
Inventory-Tracker/
│
├── css/                # Stylesheets
├── js/                 # JavaScript files
├── images/             # Project images/icons
├── database/           # SQL database file
├── includes/           # Database connection & reusable files
├── index.php           # Dashboard/Home page
├── add_product.php     # Add new product
├── edit_product.php    # Update product details
├── delete_product.php  # Delete product
├── view_products.php   # Display inventory
└── README.md
```

> **Note:** Your folder structure may vary. Update this section according to your project.

---

## ⚙️ Installation

### Prerequisites

* PHP 8.x or later
* MySQL
* XAMPP/WAMP/LAMP
* Web Browser

### Steps

1. Clone the repository

```bash
git clone https://github.com/your-username/Inventory-Tracker.git
```

2. Move the project to your server directory.

* XAMPP → `htdocs`
* WAMP → `www`

3. Start **Apache** and **MySQL**.

4. Create a new database in **phpMyAdmin**.

5. Import the SQL file from the `database` folder.

6. Update database credentials in your PHP configuration file if required.

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "inventory_tracker";
```

7. Open your browser and visit:

```text
http://localhost/Inventory-Tracker/
```

---

## 🎯 Objectives

* Simplify inventory management.
* Reduce manual record keeping.
* Demonstrate CRUD operations using PHP and MySQL.
* Practice database connectivity and backend development.

---

## 📈 Future Improvements

* User Authentication
* Role-based Access
* Low Stock Notifications
* Dashboard Analytics
* Barcode/QR Code Integration
* Export Reports (PDF/Excel)
* Product Categories
* Sales & Purchase Management

---

## 📚 Learning Outcomes

This project helped me improve my knowledge of:

* PHP Programming
* MySQL Database
* CRUD Operations
* Database Connectivity
* Form Validation
* Web Application Development


## 👨‍💻 Author

**Chaitanya Naga Sai Mani Panchadi**

If you found this project useful, consider giving it a ⭐ on GitHub!
