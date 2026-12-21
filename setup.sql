-- STUDY / DEMO PROJECT — phpMyAdmin में चलाएँ (या mysql CLI से)

CREATE DATABASE IF NOT EXISTS study_attendance_demo;
USE study_attendance_demo;

CREATE TABLE IF NOT EXISTS staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,   -- password_hash() से सेव होगा, plain text नहीं
    full_name VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    notice_date DATE NOT NULL,
    title VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id INT NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    att_date DATE NOT NULL,
    status ENUM('Present','Absent') NOT NULL,
    FOREIGN KEY (staff_id) REFERENCES staff(id)
);

-- टेस्ट स्टाफ़ (user: teacher1 / pass: demo123)
-- यह असली bcrypt हैश है, password_hash('demo123', PASSWORD_DEFAULT) के बराबर
INSERT INTO staff (user_id, password, full_name) VALUES
('teacher1', '$2b$10$1BxiDDLDxGHLyemQnOA1m.WAmcOqNijC9iiFkqO.7SjgADu.cXbyS', 'Demo Teacher');

INSERT INTO notices (notice_date, title, file_path) VALUES
(CURDATE(), 'यह एक टेस्ट नोटिस है — Demo Notice Board', NULL),
(CURDATE() - INTERVAL 2 DAY, 'Sample Holiday Notice (Demo)', NULL);
