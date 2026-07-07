<?php
// Database Setup - Creates tables with profile_image support
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>Database Setup</title>";
echo "<style>body{font-family:'Segoe UI',sans-serif;max-width:600px;margin:50px auto;padding:20px;background:#f5f5f5;}";
echo ".card{background:white;padding:30px;border-radius:15px;box-shadow:0 5px 20px rgba(0,0,0,0.1);}";
echo "h1{color:#11998e;}p{padding:10px;margin:5px 0;border-radius:8px;}";
echo ".ok{background:#d4edda;color:#155724;}.err{background:#f8d7da;color:#721c24;}.info{background:#d1ecf1;color:#0c5460;}";
echo ".btn{display:inline-block;background:#11998e;color:white;padding:15px 30px;text-decoration:none;border-radius:25px;margin-top:20px;}</style></head><body>";
echo "<div class='card'><h1>🔧 Database Setup</h1>";

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'student_db';

// Connect to MySQL
$conn = @new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    echo "<p class='err'>❌ Cannot connect to MySQL: " . $conn->connect_error . "</p>";
    echo "<p class='info'>⚠️ Please make sure MySQL is running in XAMPP</p>";
    echo "</div></body></html>";
    exit;
}
echo "<p class='ok'>✅ Connected to MySQL</p>";

// Create database
$conn->query("CREATE DATABASE IF NOT EXISTS `$dbname` DEFAULT CHARACTER SET utf8mb4");
$conn->select_db($dbname);
$conn->set_charset("utf8mb4");
echo "<p class='ok'>✅ Database '$dbname' ready</p>";

// Drop and recreate students table with profile_image column
$conn->query("DROP TABLE IF EXISTS students");

$sql = "CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(20) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    faculty VARCHAR(200) DEFAULT '',
    major VARCHAR(200) DEFAULT '',
    year_level INT DEFAULT 1,
    email VARCHAR(100) DEFAULT '',
    phone VARCHAR(20) DEFAULT '',
    gpa DECIMAL(3,2) DEFAULT 0.00,
    profile_image VARCHAR(255) DEFAULT NULL,
    status ENUM('active','inactive','graduated') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql)) {
    echo "<p class='ok'>✅ Created 'students' table (with profile_image column)</p>";
} else {
    echo "<p class='err'>❌ Error: " . $conn->error . "</p>";
}

// Create site_settings table
$conn->query("DROP TABLE IF EXISTS site_settings");

$sql = "CREATE TABLE site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql)) {
    echo "<p class='ok'>✅ Created 'site_settings' table</p>";
} else {
    echo "<p class='err'>❌ Error: " . $conn->error . "</p>";
}

// Insert sample students
$students = [
    "('6512345678', 'สมชาย', 'ใจดี', 'วิทยาศาสตร์และเทคโนโลยี', 'วิทยาการคอมพิวเตอร์', 2, 'somchai@example.com', '081-234-5678', 3.50, NULL, 'active')",
    "('6512345679', 'สมหญิง', 'รักเรียน', 'วิทยาศาสตร์และเทคโนโลยี', 'วิทยาการคอมพิวเตอร์', 2, 'somying@example.com', '081-234-5679', 3.75, NULL, 'active')",
    "('6512345680', 'สมศักดิ์', 'มานะ', 'วิศวกรรมศาสตร์', 'วิศวกรรมซอฟต์แวร์', 3, 'somsak@example.com', '081-234-5680', 3.25, NULL, 'active')",
    "('6412345681', 'สมใจ', 'ดีงาม', 'บริหารธุรกิจ', 'การตลาด', 4, 'somjai@example.com', '081-234-5681', 3.80, NULL, 'active')",
    "('6312345682', 'สมปอง', 'แสนดี', 'มนุษยศาสตร์', 'ภาษาอังกฤษ', 1, 'sompong@example.com', '081-234-5682', 3.00, NULL, 'active')"
];

$sql = "INSERT INTO students (student_code, first_name, last_name, faculty, major, year_level, email, phone, gpa, profile_image, status) VALUES " . implode(",", $students);
if ($conn->query($sql)) {
    echo "<p class='ok'>✅ Added 5 sample students</p>";
} else {
    echo "<p class='err'>❌ Error: " . $conn->error . "</p>";
}

// Insert site settings
$settings = [
    "('site_title', 'ยินดีต้อนรับ')",
    "('site_subtitle', 'Welcome to Student Information System')",
    "('site_description', 'ระบบจัดการข้อมูลนักศึกษา รองรับการดูข้อมูล เพิ่ม แก้ไข และลบข้อมูลได้')",
    "('site_content', 'คลิกปุ่มด้านล่างเพื่อดูข้อมูลนักศึกษา หรือใช้เมนูด้านบนเพื่อจัดการข้อมูล')",
    "('footer_text', '© 2026 Student Information System')"
];

$sql = "INSERT INTO site_settings (setting_key, setting_value) VALUES " . implode(",", $settings);
if ($conn->query($sql)) {
    echo "<p class='ok'>✅ Added default site settings</p>";
} else {
    echo "<p class='err'>❌ Error: " . $conn->error . "</p>";
}

// Create uploads directory
$uploads_dir = __DIR__ . '/uploads';
if (!file_exists($uploads_dir)) {
    if (mkdir($uploads_dir, 0777, true)) {
        echo "<p class='ok'>✅ Created 'uploads' folder</p>";
    }
} else {
    echo "<p class='info'>ℹ️ 'uploads' folder already exists</p>";
}

$conn->close();

echo "<hr><h2>🎉 Setup Complete!</h2>";
echo "<a href='index.php' class='btn'>→ Go to Home Page</a>";
echo "</div></body></html>";
?>