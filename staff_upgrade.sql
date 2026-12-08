USE starlight_complaints;
CREATE TABLE IF NOT EXISTS staff (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    category VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
ALTER TABLE complaints ADD COLUMN assigned_staff_id INT UNSIGNED NULL, ADD INDEX idx_complaints_staff(assigned_staff_id);
ALTER TABLE complaints ADD CONSTRAINT fk_complaint_staff FOREIGN KEY (assigned_staff_id) REFERENCES staff(id) ON DELETE SET NULL ON UPDATE CASCADE;
INSERT INTO staff (name,email,category,password) VALUES ('ICT Support Staff','ict@starlight.ac.ke','ICT','$2y$12$GvK0l6TY5PcYFDy1d3IrFORlzPQ2R5wa8uIxaG3HIHJHg9sS5Mjry') ON DUPLICATE KEY UPDATE password=VALUES(password),name=VALUES(name),category=VALUES(category);
