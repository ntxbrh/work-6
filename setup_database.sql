-- =============================================
-- Workshop: MySQL Database Setup Script
-- สคริปต์สร้างฐานข้อมูลนักศึกษา
-- =============================================

-- ลบ Database เดิม (ถ้ามี)
DROP DATABASE IF EXISTS student_db;

-- สร้าง Database ใหม่
CREATE DATABASE student_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- เลือกใช้งาน Database
USE student_db;

-- =============================================
-- สร้าง Table: students (ข้อมูลนักศึกษา)
-- =============================================
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT 'รหัสอ้างอิงอัตโนมัติ',
    student_code VARCHAR(10) NOT NULL UNIQUE COMMENT 'รหัสนักศึกษา',
    first_name VARCHAR(100) NOT NULL COMMENT 'ชื่อ',
    last_name VARCHAR(100) NOT NULL COMMENT 'นามสกุล',
    faculty VARCHAR(150) COMMENT 'คณะ',
    major VARCHAR(150) COMMENT 'สาขาวิชา',
    year_level INT COMMENT 'ชั้นปี',
    email VARCHAR(100) COMMENT 'อีเมล',
    phone VARCHAR(20) COMMENT 'เบอร์โทรศัพท์',
    gpa DECIMAL(3, 2) COMMENT 'เกรดเฉลี่ย',
    status ENUM('active', 'inactive', 'graduated') DEFAULT 'active' COMMENT 'สถานะ',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'วันที่สร้าง',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'วันที่อัพเดท'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- INSERT: เพิ่มข้อมูลนักศึกษาตัวอย่าง
-- =============================================
INSERT INTO students (student_code, first_name, last_name, faculty, major, year_level, email, phone, gpa, status)
VALUES 
    ('6512345678', 'สมชาย', 'ใจดี', 'วิทยาศาสตร์และเทคโนโลยี', 'วิทยาการคอมพิวเตอร์', 2, 'somchai@example.com', '081-234-5678', 3.50, 'active'),
    ('6512345679', 'สมหญิง', 'รักเรียน', 'วิทยาศาสตร์และเทคโนโลยี', 'เทคโนโลยีสารสนเทศ', 1, 'somying@example.com', '082-345-6789', 3.75, 'active'),
    ('6512345680', 'สมศักดิ์', 'มานะ', 'วิศวกรรมศาสตร์', 'วิศวกรรมคอมพิวเตอร์', 3, 'somsak@example.com', '083-456-7890', 3.25, 'active'),
    ('6512345681', 'สมใจ', 'ขยัน', 'บริหารธุรกิจ', 'การจัดการ', 4, 'somjai@example.com', '084-567-8901', 3.85, 'active'),
    ('6512345682', 'สมปอง', 'เก่งมาก', 'วิทยาศาสตร์และเทคโนโลยี', 'วิทยาการคอมพิวเตอร์', 2, 'sompong@example.com', '085-678-9012', 3.60, 'active');

-- =============================================
-- SELECT: คำสั่งดึงข้อมูล (ตัวอย่าง)
-- =============================================

-- ดูข้อมูลทั้งหมด
SELECT * FROM students;

-- ดูเฉพาะรหัสนักศึกษา, ชื่อ, นามสกุล
SELECT student_code, first_name, last_name FROM students;

-- ค้นหานักศึกษาคณะวิทยาศาสตร์
SELECT * FROM students WHERE faculty = 'วิทยาศาสตร์และเทคโนโลยี';

-- ค้นหานักศึกษา GPA สูงกว่า 3.5
SELECT student_code, first_name, last_name, gpa 
FROM students 
WHERE gpa > 3.50 
ORDER BY gpa DESC;

-- นับจำนวนนักศึกษาแต่ละคณะ
SELECT faculty, COUNT(*) AS total 
FROM students 
GROUP BY faculty;

-- =============================================
-- UPDATE: ตัวอย่างคำสั่งอัพเดท
-- =============================================

-- อัพเดทอีเมลนักศึกษา
-- UPDATE students SET email = 'newemail@example.com' WHERE student_code = '6512345678';

-- อัพเดท GPA
-- UPDATE students SET gpa = 3.65 WHERE student_code = '6512345678';

-- =============================================
-- DELETE: ตัวอย่างคำสั่งลบ
-- =============================================

-- ลบนักศึกษาตามรหัส
-- DELETE FROM students WHERE student_code = '6512345682';

-- =============================================
-- แสดงผลสุดท้าย
-- =============================================
SELECT 
    student_code AS 'รหัสนักศึกษา',
    CONCAT(first_name, ' ', last_name) AS 'ชื่อ-นามสกุล',
    faculty AS 'คณะ',
    major AS 'สาขา',
    year_level AS 'ชั้นปี',
    gpa AS 'GPA',
    status AS 'สถานะ'
FROM students
ORDER BY student_code;
