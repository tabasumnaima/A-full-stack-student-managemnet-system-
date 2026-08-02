# Student Management System

A complete, beginner-friendly **Full Stack Student Management System** built with:

- **HTML5**
- **CSS3** (pure CSS, fully responsive, no framework)
- **Vanilla JavaScript** (no jQuery, no framework)
- **PHP** (sessions, prepared statements, `password_hash()`)
- **MySQL** (relational database)

## Features

### Authentication
- User registration, login and logout
- Full name / username / email / password / confirm password
- Server + client side validation (required fields, valid email, password ≥ 8 chars, password match)
- Unique username and email
- Passwords hashed with `password_hash()` (bcrypt) and verified with `password_verify()`
- SQL injection protection via MySQLi **prepared statements**
- CSRF token protection on every form
- Session-based authentication; dashboard pages are protected

### Role-Based Access
| Action               | Admin | User |
|----------------------|:-----:|:----:|
| View dashboard       |  ✔   |  ✔   |
| View students list   |  ✔   |  ✔   |
| Search students      |  ✔   |  ✔   |
| View student details |  ✔   |  ✔   |
| Add student          |  ✔   |  ✘   |
| Edit student         |  ✔   |  ✘   |
| Delete student       |  ✔   |  ✘   |

Restricted buttons are hidden for normal users **and** protected server-side.

### Student Management (CRUD)
- Add / Edit / Delete / View students
- Fields: Student Name, Roll Number, Email, Phone, Gender, Date of Birth,
  Department, Semester, Address, Registration Date
- Duplicate roll numbers are rejected
- Live search by name, roll number, department or email (AJAX, no reload)
- Pagination — 10 students per page with Previous / Next buttons

### Dashboard
- Statistics cards: Total Students, Male, Female, Departments, New Registrations (this month)
- Search bar
- Recent registrations (latest 5 students)

### UI / UX
- Fully responsive (desktop, laptop, tablet, mobile)
- Sidebar navigation + top navigation bar
- Loading spinner on login / register / add / update / delete
- Custom delete confirmation modal
- Password show/hide toggles
- Flash success / error messages
- Modern color palette and typography, hover effects, shadows, rounded corners

## Project Structure

```
StudentManagementSystem/
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   └── images/
├── includes/
│   ├── config.php       # DB connection + helpers
│   ├── auth.php         # login checks / role checks
│   ├── header.php       # shared header + topbar
│   ├── sidebar.php      # role-aware sidebar
│   ├── footer.php       # shared footer + spinner + modal
│   └── student_form.php # reusable add/edit form
├── database/
│   └── student_management_system.sql
├── index.php
├── login.php
├── register.php
├── logout.php
├── dashboard.php
├── students.php
├── add_student.php
├── edit_student.php
├── view_student.php
└── delete_student.php
```

## Requirements

- PHP **7.4 or newer** (8.x recommended)
- MySQL **5.7+** or MariaDB **10.2+**
- A local server stack such as **XAMPP**, **WAMP** or **Laragon**

## Setup Instructions

1. **Copy the project** into your web server's document root, e.g.
   - XAMPP: `C:\xampp\htdocs\student-management-system`
   - WAMP:  `C:\wamp64\www\student-management-system`

2. **Start Apache and MySQL** from the XAMPP/WAMP control panel.

3. **Create the database** by importing the SQL file:
   - Open `http://localhost/phpmyadmin`
   - Click **Import** → choose `database/student_management_system.sql` → **Go**
   - This creates the `student_management_system` database, both tables,
     the sample users and 15 sample students.

4. **Configure the database connection** (if your credentials differ)
   in `includes/config.php`:

   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'student_management_system');
   ```

5. **Open the application** in your browser:
   - `http://localhost/student-management-system`

## Default Login Credentials

| Role  | Username | Password  |
|-------|----------|-----------|
| Admin | `admin`  | `admin123` |
| User  | `user`   | `user123`  |

> New registrations always get the **user** role. To make an account an
> admin, change its `role` to `admin` in the `users` table via phpMyAdmin.

## Notes

- Registration, login, search, add, edit and delete are all protected by
  CSRF tokens and use prepared statements to prevent SQL injection.
- Passwords in the SQL file are bcrypt hashes (PHP `password_hash()` compatible).
- To reset a password, either register a new account or update the hash in
  the `users` table using PHP's `password_hash()`.
