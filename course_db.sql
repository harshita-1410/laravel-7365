CREATE DATABASE IF NOT EXISTS course_db;
USE course_db;

CREATE TABLE courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    category VARCHAR(50) NOT NULL,
    instructor VARCHAR(80) NOT NULL,
    description TEXT NOT NULL,
    duration_weeks INT NOT NULL CHECK (duration_weeks > 0),
    fee DECIMAL(8,2) NOT NULL DEFAULT 0.00 CHECK (fee >= 0),
    start_date DATE NOT NULL,
    status ENUM('Draft','Published','Archived') NOT NULL DEFAULT 'Draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
