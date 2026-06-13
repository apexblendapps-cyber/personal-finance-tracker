# 💰 Personal Finance Tracker

A modern, lightweight, and responsive web application that helps users manage personal finances by tracking income, expenses, transfers, accounts, and monthly budgets.

Designed primarily for students and young professionals, the application provides financial insights through visual dashboards and spending analytics while maintaining simplicity and ease of use.

---

## ✨ Features

### 👤 User Management

* Secure user registration and login
* Password hashing using PHP security functions
* Session-based authentication
* Logout functionality

### 🏦 Account Management

* Create multiple financial accounts
* Categorize accounts using account types
* Real-time balance tracking
* Account overview dashboard

### 💸 Transaction Management

* Record Income transactions
* Record Expense transactions
* Transfer funds between accounts
* Transaction history tracking
* Category-based transaction organization

### 📊 Budget Tracking

* Set monthly budgets
* Budget usage monitoring
* Budget limit alerts
* Automatic monthly reset handling

### 📈 Analytics Dashboard

* Total Balance Overview
* Income vs Expense Summary
* Spending Analysis Charts
* Interactive visualizations using Chart.js

### 📄 Data Export

* Export transaction history to CSV
* Downloadable financial records
* Easy backup and reporting


## 🛠️ Tech Stack

### Frontend

* HTML5
* CSS3
* JavaScript (Vanilla JS)

### Backend

* PHP 8+

### Database

* MySQL

### Charts & Visualization

* Chart.js

### Local Development

* XAMPP / WAMP

---

## 🏗️ Project Structure

---

## ⚙️ Installation Guide

### Step 1: Clone Repository

```bash
git clone https://github.com/apexblendapps-cyber/personal-finance-tracker.git
```

### Step 2: Move Project

Copy the project folder to:

#### XAMPP

```text
xampp/htdocs/
```

#### WAMP

```text
wamp64/www/
```

---

### Step 3: Create Database

Open phpMyAdmin and create a new database:

```sql
personal_finance_tracker
```

---

### Step 4: Import Database

Import:

```text
personal_finance_tracker.sql
```

using phpMyAdmin.

---

### Step 5: Configure Database Connection

Open:

```php
config/db.php
```

Update credentials:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "personal_finance_tracker";
```

---

### Step 6: Start Server

Start:

* Apache
* MySQL

using XAMPP or WAMP.

---

### Step 7: Open Application

Visit:

```text
http://localhost/personal-finance-tracker
```

---

## 🗄️ Database Design

### Main Tables

| Table           | Description                         |
| --------------- | ----------------------------------- |
| USERS           | User information and authentication |
| ACCOUNT         | Financial accounts                  |
| ACCOUNTTYPE     | Account categories                  |
| TRANSACTION     | Financial transactions              |
| TRANSACTIONTYPE | Transaction categories              |
| BUDGET          | Monthly budget records              |

---

## 📊 System Workflow

```text
User
 │
 ▼
Authentication
 │
 ▼
Dashboard
 │
 ├── Dashboard
 ├── Accounts
 ├── Transactions
 └── Budget
 │
 ▼
Database
 │
 ▼
Reports & CSV Export
```

---

## 🔐 Security Features

* Session-based authentication
* Server-side validation
* Client-side validation
* Prepared SQL statements
* Input sanitization
* Duplicate email prevention

---

## 🧪 Testing

The application has been tested for:

* User Registration
* User Login
* Transaction Creation
* Budget Management
* CSV Export
* Dashboard Analytics
* Validation Handling

---

## 🚀 Future Enhancements

* Mobile Application
* Dark Mode
* PDF Report Export
* Cloud Synchronization
* Email Notifications
* Multi-Currency Support
* AI-Powered Spending Analysis
* Advanced Financial Forecasting

---

## 🎓 Academic Information

**Project Title:** Personal Finance Tracker

**Course:** Bachelor of Computer Application (B.C.A.)

**Semester:** 4th Semester

**Institution:** D.H.S.K College (Autonomous), Dibrugarh, Assam

**Department:** Computer Science

---

## 👨‍💻 Author

**Satabda Gogoi**

BCA 4th Semester

D.H.S.K College (Autonomous), Dibrugarh

---

## 📜 License

This project is developed for educational and academic purposes.

Feel free to use and modify it for learning purposes.

---

### ⭐ If you found this project useful, consider giving it a star on GitHub.
