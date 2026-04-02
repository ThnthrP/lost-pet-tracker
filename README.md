# 🐱 Lost Cats Database System (Web Application)

## 📌 Overview

The Lost Cats Database System is a web-based application designed to help users report, search, and track lost cats efficiently.

This system improves accessibility and coordination by allowing users to share information about lost pets in a centralized database.

---

## 🎯 Features

- 🔐 User authentication (Register / Login)
- 🐱 Add, edit, and delete lost cat information
- 🔎 Search and filter lost cats
- 📊 Admin dashboard with reporting system
- 👨‍💼 User management
- 📍 Location-based data (province, district, subdistrict)

---

## 🖼️ Screenshots

### 🏠 Homepage
![Homepage](screenshots/homepage.png)

### 🔐 Login / Register Page
![Login](screenshots/login-page.png)

### 🐱 Add Lost Cat Form
![Add Cat 1](screenshots/add-cat-form-1.png)
![Add Cat 2](screenshots/add-cat-form-2.png)

---

### 🔎 Search & Listing Page
![Search](screenshots/search-listing.png)

### 🎛 Filter Page
![Filter](screenshots/filter-page.png)

### 📊 Filtered Results Page
![Filtered Results](screenshots/filtered-results.png)

---

### 🐱 All Cats Listing Page
![All Cats](screenshots/all-cats-listing.png)

### 📄 Cat Details Modal
![Details](screenshots/cat-details-modal.png)

---

### 🛠 Admin Dashboard
![Admin](screenshots/admin-dashboard.png)

---

### 📊 Reports Dashboard
![Report](screenshots/report-dashboard.png)

### 📊 Reports Summary Table
![Report Table](screenshots/report-summary-table.png)

### 📊 Reports Statistics (By Month / Year)
![Report Stats 1](screenshots/report-stats-1.png)
![Report Stats 2](screenshots/report-stats-2.png)

---

## 🏗️ Tech Stack

### Frontend
- HTML
- CSS
- JavaScript

### Backend
- PHP

### Database
- MySQL / MariaDB

### Server
- Apache (XAMPP)

---

## 🗂️ Project Structure

```plaintext
lost-pet-tracker/
│
├── config/                 # Database configuration
├── images/                 # Static images
├── upload/                 # Uploaded images
├── screenshots/            # README images
│
├── admin.php               # Admin panel
├── admin_info.php          # Admin information
├── cat.php                 # Cat management
├── cat_all.php             # List all cats
│
├── LostDogsAndCatsDB.sql   # Database schema
├── *.css                   # Stylesheets
│
└── README.md
```

---

## ⚙️ Installation
1. Clone the repository
git clone https://github.com/your-repo.git
2. Move project to XAMPP directory
/xampp/htdocs/your-project
3. Import the database
Open phpMyAdmin
Import file:
LostDogsAndCatsDB.sql
4. Run the project
http://localhost/your-project

---

## 👥 User Roles

### 👤 User
Register / Login
Add lost cat information
Edit / delete their data
Track status of their reports

### 🛠 Admin
Manage all cat records
Update status (Lost / Found)
View reports
Manage users
### 📊 Database (Main Tables)
user_group1
cat
breed
province, district, subdistrict
institute

---

## 🚀 Future Improvements
- 📱 Responsive design (mobile-friendly)
- 🔔 Notification system (Email / LINE)
- 📍 Google Maps integration
- 🤖 AI-based image matching for pets

---

## 👨‍🎓 Authors
- Adeelah Tanyongma
- Tanatorn Pethmunee

---

## 📄 License

This project is for educational purposes.
