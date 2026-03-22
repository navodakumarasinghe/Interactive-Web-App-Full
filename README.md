# 🥘 FlavorFlow - Digital Recipe Book

**FlavorFlow** is an interactive web application designed for culinary enthusiasts to explore, manage, and share recipes. This project was developed as part of a **Mini Project for BSc in ICT**.

---

## 🚀 Features

### 🔐 User Authentication

* Secure Sign-up and Login system
* Password hashing for improved security

### 👤 Session Management

* Personalized user experience (e.g., *"Hi, Username!"*)
* Secure logout functionality

### 🎨 Interactive UI

* Fully responsive design using **Bootstrap 5**
* Clean and user-friendly interface

### 📩 Contact System

* Functional contact form
* Stores user inquiries in the **MySQL database**

### 🍲 Recipe Collection

* Dynamic display of recipes retrieved from the backend

---

## 🛠️ Technologies Used

| Category | Technology                           |
| -------- | ------------------------------------ |
| Frontend | HTML5, CSS3, JavaScript, Bootstrap 5 |
| Backend  | PHP (Version 8.x recommended)        |
| Database | MySQL (MariaDB)                      |
| Server   | XAMPP / WAMP                         |

---

## 📂 Project Structure

```plaintext
project/
│── css/                # Custom Stylesheets
│── js/                 # Form Validation & UI Scripts
│── images/             # Recipe & UI Images
│── register.php        # Registration Logic
│── login.php           # Login Logic
│── logout.php          # Session Handling
│── db.php              # Database Connection
│── index.php           # Home Page
│── recipes.php         # Recipes Display Page
│── contact.php         # Contact Form
│── database.sql        # MySQL Export File
└── README.md           # Documentation
```

---

## ⚙️ Setup Instructions

Follow these steps to run the project on your local machine:

### 1️⃣ Database Configuration

1. Open **phpMyAdmin** (`http://localhost/phpmyadmin`)
2. Create a new database named:

   ```
   interactive_db
   ```
3. Click on the **Import** tab
4. Select the `database.sql` file from the project folder
5. Click **Go**

---

### 2️⃣ File Placement

1. Copy the project folder:

   ```
   Interactive_Web_App
   ```
2. Paste it into:

   ```
   C:\xampp\htdocs\
   ```

---

### 3️⃣ Run the Application

1. Start **Apache** and **MySQL** in XAMPP
2. Open your browser and go to:

   ```
   http://localhost/Interactive_Web_App/index.php
   ```

---

## ✅ Evaluation Criteria Met

* ✔️ Database Integration: MySQL connection established
* ✔️ User Authentication: Registration & Login system implemented
* ✔️ Contact Form: Data stored in database
* ✔️ Structure: Clean and organized file structure

---

## 👨‍💻 Developed By

**Navoda Kumarasinghe**
Department of Computing
Rajarata University of Sri Lanka

---

## 📌 Notes

* Ensure PHP 8.x or higher is installed
* XAMPP/WAMP server must be running
* Update database credentials in `db.php` if needed

---

⭐ *Feel free to enhance FlavorFlow and share your favorite recipes!*
