SECURE STUDENT RECORDS – LOCAL XAMPP PROTOTYPE
BIT3360 Advanced Databases – Database Security

REQUIREMENTS
- XAMPP with Apache and MariaDB running
- PHP PDO MySQL extension enabled (normally enabled in XAMPP)
- Existing database secure_student_db
- Existing students and audit_logs tables/triggers from the practical

INSTALLATION
1. Copy this entire folder to C:\xampp\htdocs\
   The final path should be C:\xampp\htdocs\secure_student_prototype\
2. Open phpMyAdmin: http://localhost/phpmyadmin/
3. Select secure_student_db, click SQL, and run the contents of setup.sql.
   Alternatively, run setup.sql as an administrator in the MariaDB client.
4. Open http://localhost/secure_student_prototype/setup_users.php
   This creates three demonstration application users with securely hashed passwords.
5. IMPORTANT: Delete setup_users.php from the folder after it reports success.
6. Open http://localhost/secure_student_prototype/login.php

DEMO APPLICATION LOGINS
Administrator: admin_demo / AdminDemo#2026!
Receptionist: reception_demo / ReceptionDemo#2026!
Student: student_demo / StudentDemo#2026!

WHAT TO DEMONSTRATE
- Log in with each role.
- Admin sees student records, registration, delete controls and audit history.
- Receptionist can view and register, but does not see admin delete controls.
- Student can view records only.
- Try an invalid login.
- Register a sample student as receptionist and show the audit log as admin.
- The PHP application uses PDO prepared statements for user-supplied values.
- PHP checks the logged-in role before allowing add/update/delete operations.
- Passwords are stored as password_hash() output and checked with password_verify().

IMPORTANT NOTES
- The existing database accounts admin_user, reception_user and student_user are for the direct SQL privilege demonstration.
- This web prototype uses a separate restricted service account app_user. The application enforces its own roles in PHP.
- The audit trigger's USER() value will identify the app database connection (app_user), not the human web login. The app login identity is shown in the session/dashboard.
- This is a local educational prototype. Do not expose it to the internet or use real student data.
- For production, use HTTPS, environment-based secrets, stronger session controls, server-side validation, backups, and a carefully restricted database account.
