<?php
// Debug & Database Configuration
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'student_db');
define('UPLOAD_DIR', __DIR__ . '/uploads/');

// Create uploads directory if not exists
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}

// Create database connection
function getConnection()
{
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }

        $conn->set_charset("utf8mb4");
        return $conn;
    } catch (Exception $e) {
        die("<div style='background:#f8d7da;color:#721c24;padding:20px;margin:20px;border-radius:10px;'>
            <h3>❌ Database Connection Error</h3>
            <p>" . $e->getMessage() . "</p>
            <p><a href='setup.php'>→ กดที่นี่เพื่อตั้งค่า Database</a></p>
        </div>");
    }
}

// Get site settings
function getSiteSettings()
{
    try {
        $conn = getConnection();
        $settings = [];

        $result = $conn->query("SELECT setting_key, setting_value FROM site_settings");

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
        }

        $conn->close();
        return $settings;
    } catch (Exception $e) {
        return [];
    }
}

// Update site setting
function updateSiteSetting($key, $value)
{
    $conn = getConnection();
    $stmt = $conn->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = ?");
    $stmt->bind_param("ss", $value, $key);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}

// Get all students
function getAllStudents()
{
    try {
        $conn = getConnection();
        $students = [];

        $result = $conn->query("SELECT * FROM students ORDER BY id DESC");

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $students[] = $row;
            }
        }

        $conn->close();
        return $students;
    } catch (Exception $e) {
        return [];
    }
}

// Get student by ID
function getStudentById($id)
{
    try {
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $student = $result->fetch_assoc();
        $stmt->close();
        $conn->close();
        return $student;
    } catch (Exception $e) {
        return null;
    }
}

// Update student
function updateStudent($id, $data)
{
    $conn = getConnection();
    $stmt = $conn->prepare("UPDATE students SET 
        student_code = ?,
        first_name = ?,
        last_name = ?,
        faculty = ?,
        major = ?,
        year_level = ?,
        email = ?,
        phone = ?,
        gpa = ?,
        profile_image = ?
        WHERE id = ?");

    $stmt->bind_param(
        "sssssissdsi",
        $data['student_code'],
        $data['first_name'],
        $data['last_name'],
        $data['faculty'],
        $data['major'],
        $data['year_level'],
        $data['email'],
        $data['phone'],
        $data['gpa'],
        $data['profile_image'],
        $id
    );

    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}

// Add new student
function addStudent($data)
{
    $conn = getConnection();
    $stmt = $conn->prepare("INSERT INTO students (student_code, first_name, last_name, faculty, major, year_level, email, phone, gpa, profile_image) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "sssssissds",
        $data['student_code'],
        $data['first_name'],
        $data['last_name'],
        $data['faculty'],
        $data['major'],
        $data['year_level'],
        $data['email'],
        $data['phone'],
        $data['gpa'],
        $data['profile_image']
    );

    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}

// Delete student
function deleteStudent($id)
{
    $conn = getConnection();
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}

// Upload profile image
function uploadProfileImage($file)
{
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return null;
    }

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $filename = $file['name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        return null;
    }

    $newname = 'profile_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
    $destination = UPLOAD_DIR . $newname;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return 'uploads/' . $newname;
    }

    return null;
}
?>