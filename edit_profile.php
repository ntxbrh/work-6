<?php
require_once 'config.php';

$studentId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$isNew = $studentId === 0;
$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle profile image upload
    $profileImage = null;
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $profileImage = uploadProfileImage($_FILES['profile_image']);
    }

    // If editing and no new image, keep old image
    if (!$isNew && !$profileImage) {
        $oldStudent = getStudentById($studentId);
        $profileImage = $oldStudent['profile_image'] ?? null;
    }

    $data = [
        'student_code' => $_POST['student_code'] ?? '',
        'first_name' => $_POST['first_name'] ?? '',
        'last_name' => $_POST['last_name'] ?? '',
        'faculty' => $_POST['faculty'] ?? '',
        'major' => $_POST['major'] ?? '',
        'year_level' => intval($_POST['year_level'] ?? 1),
        'email' => $_POST['email'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'gpa' => floatval($_POST['gpa'] ?? 0),
        'profile_image' => $profileImage
    ];

    if ($isNew) {
        if (addStudent($data)) {
            header("Location: students.php?msg=added");
            exit;
        } else {
            $message = '❌ เกิดข้อผิดพลาดในการเพิ่มข้อมูล';
            $messageType = 'error';
        }
    } else {
        if (updateStudent($studentId, $data)) {
            $message = '✅ บันทึกการเปลี่ยนแปลงเรียบร้อยแล้ว!';
            $messageType = 'success';
            // Refresh student data
            $student = getStudentById($studentId);
        } else {
            $message = '❌ เกิดข้อผิดพลาดในการบันทึก';
            $messageType = 'error';
        }
    }
}

// Get student data
if (!isset($student)) {
    $student = $isNew ? null : getStudentById($studentId);
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isNew ? 'เพิ่มนักศึกษาใหม่' : 'แก้ไขข้อมูลนักศึกษา'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Prompt', sans-serif;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .back-btn {
            background: rgba(255, 255, 255, 0.95);
            color: #11998e;
            padding: 12px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        .page-title {
            color: white;
            font-size: 1.5em;
            font-weight: 600;
        }

        .card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.25);
        }

        .card-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px dashed #eee;
        }

        .card-header h2 {
            color: #333;
            font-size: 1.8em;
            margin-bottom: 5px;
        }

        .card-header p {
            color: #888;
        }

        /* Profile Image Upload */
        .avatar-upload {
            text-align: center;
            margin-bottom: 30px;
        }

        .avatar-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            display: inline-flex;
            justify-content: center;
            align-items: center;
            font-size: 3.5em;
            box-shadow: 0 10px 30px rgba(17, 153, 142, 0.3);
            overflow: hidden;
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .avatar-preview:hover {
            transform: scale(1.05);
        }

        .avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-preview .overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.6);
            color: white;
            padding: 8px;
            font-size: 0.35em;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .avatar-preview:hover .overlay {
            opacity: 1;
        }

        .file-input {
            display: none;
        }

        .upload-hint {
            color: #888;
            font-size: 0.9em;
            margin-top: 10px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-family: 'Prompt', sans-serif;
            font-size: 1em;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #11998e;
            box-shadow: 0 0 0 4px rgba(17, 153, 142, 0.1);
        }

        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 18px;
            border: none;
            border-radius: 12px;
            font-family: 'Prompt', sans-serif;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(17, 153, 142, 0.4);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(17, 153, 142, 0.5);
        }

        .message {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-weight: 500;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <a href="<?php echo $isNew ? 'students.php' : 'profile.php?id=' . $studentId; ?>" class="back-btn">
                <span>←</span>
                <span>กลับ</span>
            </a>
            <span class="page-title">
                <?php echo $isNew ? '➕ เพิ่มนักศึกษาใหม่' : '✏️ แก้ไขข้อมูล'; ?>
            </span>
        </div>

        <div class="card">
            <div class="card-header">
                <!-- Profile Image Upload -->
                <div class="avatar-upload">
                    <label for="profile_image" class="avatar-preview" id="avatarPreview">
                        <?php if (!empty($student['profile_image']) && file_exists($student['profile_image'])): ?>
                            <img src="<?php echo htmlspecialchars($student['profile_image']); ?>" alt="Profile">
                        <?php else: ?>
                            👨‍🎓
                        <?php endif; ?>
                        <div class="overlay">📷 เปลี่ยนรูป</div>
                    </label>
                    <input type="file" id="profile_image" name="profile_image" class="file-input" accept="image/*"
                        form="studentForm">
                    <p class="upload-hint">คลิกที่รูปเพื่ออัพโหลดรูปโปรไฟล์</p>
                </div>

                <h2><?php echo $isNew ? 'เพิ่มนักศึกษาใหม่' : 'แก้ไขข้อมูลนักศึกษา'; ?></h2>
                <p><?php echo $isNew ? 'กรอกข้อมูลนักศึกษาใหม่' : 'แก้ไขข้อมูลและกดบันทึก'; ?></p>
            </div>

            <?php if ($message): ?>
                <div class="message <?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" id="studentForm" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label for="student_code">🎫 รหัสนักศึกษา</label>
                        <input type="text" id="student_code" name="student_code"
                            value="<?php echo htmlspecialchars($student['student_code'] ?? ''); ?>"
                            placeholder="เช่น 6512345678" required>
                    </div>

                    <div class="form-group">
                        <label for="year_level">📅 ชั้นปี</label>
                        <select id="year_level" name="year_level">
                            <?php for ($i = 1; $i <= 6; $i++): ?>
                                <option value="<?php echo $i; ?>" <?php echo ($student['year_level'] ?? 1) == $i ? 'selected' : ''; ?>>
                                    ปี <?php echo $i; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">👤 ชื่อ</label>
                        <input type="text" id="first_name" name="first_name"
                            value="<?php echo htmlspecialchars($student['first_name'] ?? ''); ?>"
                            placeholder="เช่น สมชาย" required>
                    </div>

                    <div class="form-group">
                        <label for="last_name">👤 นามสกุล</label>
                        <input type="text" id="last_name" name="last_name"
                            value="<?php echo htmlspecialchars($student['last_name'] ?? ''); ?>" placeholder="เช่น ใจดี"
                            required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="faculty">🏛️ คณะ</label>
                    <input type="text" id="faculty" name="faculty"
                        value="<?php echo htmlspecialchars($student['faculty'] ?? ''); ?>"
                        placeholder="เช่น วิทยาศาสตร์และเทคโนโลยี">
                </div>

                <div class="form-group">
                    <label for="major">📚 สาขาวิชา</label>
                    <input type="text" id="major" name="major"
                        value="<?php echo htmlspecialchars($student['major'] ?? ''); ?>"
                        placeholder="เช่น วิทยาการคอมพิวเตอร์">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">📧 อีเมล</label>
                        <input type="email" id="email" name="email"
                            value="<?php echo htmlspecialchars($student['email'] ?? ''); ?>"
                            placeholder="example@email.com">
                    </div>

                    <div class="form-group">
                        <label for="phone">📱 โทรศัพท์</label>
                        <input type="text" id="phone" name="phone"
                            value="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>" placeholder="081-234-5678">
                    </div>
                </div>

                <div class="form-group">
                    <label for="gpa">⭐ เกรดเฉลี่ย (GPA)</label>
                    <input type="number" id="gpa" name="gpa" step="0.01" min="0" max="4"
                        value="<?php echo htmlspecialchars($student['gpa'] ?? '0.00'); ?>" placeholder="0.00 - 4.00">
                </div>

                <button type="submit" class="btn-submit">
                    💾 <?php echo $isNew ? 'เพิ่มนักศึกษา' : 'บันทึกการเปลี่ยนแปลง'; ?>
                </button>
            </form>
        </div>
    </div>

    <script>
        // Preview uploaded image
        document.getElementById('profile_image').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const preview = document.getElementById('avatarPreview');
                    preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview"><div class="overlay">📷 เปลี่ยนรูป</div>';
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>

</html>