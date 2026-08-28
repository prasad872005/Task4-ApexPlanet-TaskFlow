# TaskFlow – Task and Project Management System

## 📌 Project Overview

TaskFlow is a real-world web-based Task and Project Management System developed as part of the ApexPlanet Full Stack Development Internship – Task 4.

The application allows users to create and manage projects, organize tasks, track task progress, and manage their profiles. It also provides an administrator panel for managing users, projects, tasks, and viewing application analytics.

---

## 🎯 Objectives

* Develop a real-world full-stack web application.
* Implement secure user authentication.
* Implement project and task CRUD operations.
* Provide task status tracking.
* Provide search and filtering.
* Develop a user dashboard.
* Develop an administrator dashboard.
* Provide user and record management.
* Display application statistics and analytics.
* Integrate a relational database.

---

## 🚀 Features

### User Features

* User Registration
* User Login
* User Logout
* Forgot Password
* Reset Password
* User Profile
* Change Password
* User Dashboard
* Create Project
* View Projects
* Edit Project
* Delete Project
* Create Task
* View Tasks
* Edit Task
* Delete Task
* Update Task Status
* Search
* Filters

### Admin Features

* Admin Login
* Admin Dashboard
* Manage Users
* View Projects
* View Tasks
* Application Statistics
* Analytics and Charts

---

## 🛠️ Technologies Used

### Frontend

* HTML5
* CSS3
* Bootstrap
* JavaScript

### Backend

* PHP 8.2

### Database

* MySQL / MariaDB

### Development Tools

* XAMPP
* Visual Studio Code
* phpMyAdmin
* Git
* GitHub

### Libraries

* Chart.js

---

## 🗄️ Database

The application uses a relational MySQL/MariaDB database.

### Main Tables

* users
* projects
* tasks
* password_resets

### Relationships

```text
User
 |
 └── Projects
       |
       └── Tasks
```

One user can have multiple projects, and each project can contain multiple tasks.

---

## 📂 Project Structure

```text
Task4 Apexplanet/
│
├── index.php
│
├── admin/
│   ├── dashboard.php
│   ├── users.php
│   ├── projects.php
│   ├── tasks.php
│   └── analytics.php
│
├── auth/
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   ├── forgot-password.php
│   └── reset-password.php
│
├── config/
│   └── database.php
│
├── includes/
│   ├── auth-check.php
│   ├── admin-check.php
│   ├── header.php
│   ├── footer.php
│   └── navbar.php
│
├── projects/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
│
├── tasks/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   ├── delete.php
│   └── update-status.php
│
├── user/
│   ├── dashboard.php
│   ├── profile.php
│   └── change-password.php
│
└── assets/
    ├── css/
    │   └── style.css
    └── js/
        └── script.js
```

---

## ⚙️ Installation and Setup

### Step 1 – Install XAMPP

Install XAMPP with:

* Apache
* MySQL

### Step 2 – Start Services

Start:

```text
Apache
MySQL
```

### Step 3 – Create Database

Open phpMyAdmin and create the TaskFlow database.

Import or execute the required database SQL tables.

### Step 4 – Configure Database

Update:

```text
config/database.php
```

with the correct database credentials.

### Step 5 – Start PHP Server

Open PowerShell in the project directory:

```powershell
cd "C:\Users\Prasad Gadale\OneDrive\C coding\Desktop\Task4 Apexplanet"
```

Start PHP:

```powershell
C:\xampp\php\php.exe -S localhost:8000
```

### Step 6 – Open Application

Open:

```text
http://localhost:8000
```

---

## 🔐 Security

TaskFlow uses:

* Password hashing.
* PHP sessions.
* Authentication checks.
* Admin authorization.
* Secure password reset tokens.
* Token expiration.
* Automatic deletion of used reset tokens.

Passwords are not stored as plain text.

---

## 🧪 Testing

The following modules have been tested:

| Module           | Status   |
| ---------------- | -------- |
| Registration     | ✅ Passed |
| Login            | ✅ Passed |
| Logout           | ✅ Passed |
| Forgot Password  | ✅ Passed |
| Reset Password   | ✅ Passed |
| Project Creation | ✅ Passed |
| Project Editing  | ✅ Passed |
| Project Deletion | ✅ Passed |
| Task Creation    | ✅ Passed |
| Task Editing     | ✅ Passed |
| Task Deletion    | ✅ Passed |
| Task Status      | ✅ Passed |
| User Dashboard   | ✅ Passed |
| Admin Dashboard  | ✅ Passed |
| User Management  | ✅ Passed |
| Analytics        | ✅ Passed |

---

## 📊 Example Workflow

```text
Register
   ↓
Login
   ↓
User Dashboard
   ↓
Create Project
   ↓
Create Tasks
   ↓
Update Task Status
   ↓
Monitor Progress
   ↓
Admin Dashboard
   ↓
Manage Users
   ↓
View Analytics
```

---

## 🔮 Future Scope

Future improvements can include:

* Email notifications
* Task deadlines
* Task reminders
* File uploads
* Team collaboration
* Task assignment
* Real-time notifications
* Calendar integration
* REST API
* Mobile application
* Cloud deployment
* Advanced analytics

---

## 👨‍💻 Developer

**Prasad Gadale**

Computer Science Engineering Student

---

## 📜 Internship

Developed as part of the **ApexPlanet Full Stack Development Internship – Task 4**.

---

## ⭐ Conclusion

TaskFlow demonstrates the development of a practical full-stack web application with authentication, database integration, CRUD operations, dashboards, user management, and analytics.

The project demonstrates practical knowledge of frontend development, backend development, relational databases, authentication, authorization, and real-world application development.
