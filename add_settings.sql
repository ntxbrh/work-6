-- เพิ่ม Table สำหรับเก็บการตั้งค่าหน้าเว็บ
USE student_db;

-- สร้าง Table settings
CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- เพิ่มข้อมูลเริ่มต้น
INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_title', 'ยินดีต้อนรับ'),
('site_subtitle', 'Welcome to Student Information System'),
('site_description', 'ระบบข้อมูลนักศึกษา - Workshop การเรียนรู้ Web Server และ Database บน macOS'),
('site_content', 'เว็บไซต์นี้สร้างขึ้นเพื่อเป็นตัวอย่างในการเรียนรู้ การพัฒนาเว็บไซต์และการจัดการฐานข้อมูล'),
('footer_text', '© 2026 Workshop Project | Powered by XAMPP')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

SELECT * FROM site_settings;
