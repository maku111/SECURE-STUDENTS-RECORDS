# Secure Student Records — BIT3360 Advanced Databases

A local XAMPP/PHP and MariaDB prototype demonstrating database security concepts including role-based access control (RBAC), PDO prepared statements, password hashing, and database audit logging via triggers[cite: 1, 2, 3, 6, 8].

## Group Members

| # | Full Name | Student ID |
| :--- | :--- | :--- |
| 1 | JOHN KASABI | 2300328 |
| 2 | MAKULECHILUPULA | 2410102 |
| 3 | WILLIAM GONDWE | 2410426 |
| 4 | SAVIOUR MWAPE | 2410082 |
| 5 | KONDWANI CHILONGO | 2410370 |

## Requirements

* XAMPP with Apache and MariaDB running
* PHP PDO MySQL extension enabled
* `secure_student_db` database with `students` and `audit_logs` tables and triggers[cite: 1, 2, 8]

## Setup & Installation

1. Copy the project folder to `C:\xampp\htdocs\secure_student_prototype\`[cite: 8].
2. Open phpMyAdmin (`http://localhost/phpmyadmin/`), select `secure_student_db`, and import/run `secure_student_db.sql` (and `setup.sql` if applicable)[cite: 1, 8].
3. Run `setup_users.php` in the browser to create the demo accounts, then **delete `setup_users.php`** afterward[cite: 8].
4. Open `http://localhost/secure_student_prototype/login.php`[cite: 8].

## Demo Logins

| Role | Username | Password | Permissions |
| :--- | :--- | :--- | :--- |
| Administrator | `admin_demo` | `AdminDemo#2026!` | View, add, edit, and delete student records; view audit logs[cite: 3, 8] |
| Receptionist | `reception_demo` | `ReceptionDemo#2026!` | View and register student records[cite: 3, 8] |
| Student | `student_demo` | `StudentDemo#2026!` | Read-only access to student records[cite: 3, 8] |

## Note

This prototype is strictly for educational demonstration on a local machine using sample data. Do not deploy it publicly or use real student information[cite: 3, 8].
