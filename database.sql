CREATE DATABASE IF NOT EXISTS starlight_complaints
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE starlight_complaints;

CREATE TABLE students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    reg_no VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE staff (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    category VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE complaints (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    reference_no VARCHAR(40) NOT NULL UNIQUE,
    category VARCHAR(50) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('Pending','In Progress','Resolved','Rejected') NOT NULL DEFAULT 'Pending',
    admin_response TEXT NULL,
    assigned_staff_id INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_complaint_staff FOREIGN KEY (assigned_staff_id) REFERENCES staff(id) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_complaint_student
        FOREIGN KEY (student_id) REFERENCES students(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_complaints_status(status),
    INDEX idx_complaints_student(student_id),
    INDEX idx_complaints_staff(assigned_staff_id)
);

INSERT INTO admins (name, email, password)
VALUES ('System Administrator', 'mikeken@starlight.ac.ke',
'$2y$12$GvK0l6TY5PcYFDy1d3IrFORlzPQ2R5wa8uIxaG3HIHJHg9sS5Mjry')
ON DUPLICATE KEY UPDATE password=VALUES(password), name=VALUES(name);


INSERT INTO staff (name, email, category, password)
VALUES ('ICT Support Staff', 'ict@starlight.ac.ke', 'ICT', '$2y$12$GvK0l6TY5PcYFDy1d3IrFORlzPQ2R5wa8uIxaG3HIHJHg9sS5Mjry')
ON DUPLICATE KEY UPDATE password=VALUES(password), name=VALUES(name), category=VALUES(category);
