-- Run this as a MariaDB administrator in phpMyAdmin or CMD.
USE secure_student_db;

CREATE TABLE IF NOT EXISTS app_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','receptionist','student') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Dedicated application database account; do not use root in PHP.
CREATE USER IF NOT EXISTS 'app_user'@'localhost' IDENTIFIED BY 'AppDb#ZUT2026!';
GRANT SELECT, INSERT, UPDATE, DELETE ON secure_student_db.students TO 'app_user'@'localhost';
GRANT SELECT ON secure_student_db.audit_logs TO 'app_user'@'localhost';
GRANT SELECT ON secure_student_db.app_users TO 'app_user'@'localhost';
