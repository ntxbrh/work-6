<?php
require_once 'config.php';

// Get student - default to first student or by ID
$studentId = isset($_GET['id']) ? intval($_GET['id']) : 1;
$student = getStudentById($studentId);

// If no student found, get first one
if (!$student) {
    $students = getAllStudents();
    if (!empty($students)) {
        $student = $students[0];
        $studentId = $student['id'];
    }
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลนักศึกษา -
        <?php echo $student ? htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) : 'Student Profile'; ?>
    </title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* Quick Menu Bar */
        .quick-menu {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.15);
            z-index: 1000;
        }

        .menu-logo {
            font-size: 1.3em;
            font-weight: 700;
            color: #11998e;
        }

        .menu-links {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .menu-link {
            background: #f0f0f0;
            color: #333;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 0.9em;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .menu-link:hover {
            background: linear-gradient(135deg, #11998e, #38ef7d);
            color: white;
            transform: translateY(-2px);
        }

        .menu-link.active {
            background: linear-gradient(135deg, #11998e, #38ef7d);
            color: white;
        }

        /* Background shapes */
        .bg-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }

        .shape {
            position: absolute;
            opacity: 0.1;
            animation: rotate 20s linear infinite;
        }

        .shape:nth-child(1) {
            width: 200px;
            height: 200px;
            top: 10%;
            left: 10%;
            border: 3px solid white;
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
        }

        .shape:nth-child(2) {
            width: 150px;
            height: 150px;
            top: 60%;
            right: 15%;
            border: 3px solid white;
            border-radius: 50%;
            animation-duration: 15s;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .profile-card {
            background: rgba(255, 255, 255, 0.98);
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.25);
            text-align: center;
            max-width: 550px;
            width: 100%;
            position: relative;
            z-index: 1;
            margin-top: 80px;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .avatar-container {
            position: relative;
            display: inline-block;
            margin-bottom: 25px;
        }

        .avatar {
            width: 140px;
            height: 140px;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 4em;
            box-shadow: 0 10px 30px rgba(17, 153, 142, 0.4);
            animation: pulse 2s infinite;
            overflow: hidden;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        @keyframes pulse {

            0%,
            100% {
                box-shadow: 0 10px 30px rgba(17, 153, 142, 0.4);
            }

            50% {
                box-shadow: 0 15px 40px rgba(17, 153, 142, 0.6);
            }
        }

        .status-badge {
            position: absolute;
            bottom: 5px;
            right: 5px;
            background: #38ef7d;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75em;
            font-weight: 600;
            box-shadow: 0 3px 10px rgba(56, 239, 125, 0.4);
        }

        h1 {
            color: #333;
            font-size: 2.2em;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .student-id {
            display: inline-block;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 8px 25px;
            border-radius: 25px;
            font-size: 1.1em;
            font-weight: 600;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(17, 153, 142, 0.3);
        }

        .info-grid {
            display: grid;
            gap: 15px;
            margin-bottom: 35px;
        }

        .info-item {
            background: #f8f9fa;
            padding: 18px 20px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .info-item:hover {
            background: #fff;
            border-color: #11998e;
            transform: translateX(5px);
            box-shadow: 0 5px 20px rgba(17, 153, 142, 0.15);
        }

        .info-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, rgba(17, 153, 142, 0.1), rgba(56, 239, 125, 0.1));
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.3em;
            flex-shrink: 0;
        }

        .info-content {
            text-align: left;
        }

        .info-label {
            color: #888;
            font-size: 0.85em;
            margin-bottom: 3px;
        }

        .info-value {
            color: #333;
            font-size: 1.05em;
            font-weight: 500;
        }

        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 35px;
            text-decoration: none;
            border-radius: 50px;
            font-size: 1.05em;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(17, 153, 142, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(17, 153, 142, 0.5);
        }

        .btn-secondary {
            background: #f0f0f0;
            color: #333;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
            transform: translateY(-3px);
        }

        .no-data {
            padding: 50px;
            color: #888;
            text-align: center;
        }

        @media (max-width: 700px) {
            .quick-menu {
                flex-direction: column;
                gap: 15px;
                padding: 15px;
            }

            .menu-links {
                justify-content: center;
            }

            .profile-card {
                margin-top: 120px;
                padding: 35px 25px;
            }

            h1 {
                font-size: 1.8em;
            }

            .avatar {
                width: 120px;
                height: 120px;
                font-size: 3em;
            }

            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <!-- Quick Menu Bar -->
    <div class="quick-menu">
        <div class="menu-logo">🎓 ระบบนักศึกษา</div>
        <div class="menu-links">
            <a href="index.php" class="menu-link">
                <span>🏠</span>
                <span>หน้าแรก</span>
            </a>
            <a href="edit_profile.php?id=<?php echo $studentId; ?>" class="menu-link">
                <span>✏️</span>
                <span>แก้ไขโปรไฟล์</span>
            </a>
            <a href="students.php" class="menu-link">
                <span>👥</span>
                <span>จัดการนักศึกษา</span>
            </a>
            <a href="profile.php" class="menu-link active">
                <span>👤</span>
                <span>ดูโปรไฟล์</span>
            </a>
        </div>
    </div>

    <!-- Background Shapes -->
    <div class="bg-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="profile-card">
        <?php if ($student): ?>
            <div class="avatar-container">
                <div class="avatar">
                    <?php if (!empty($student['profile_image']) && file_exists($student['profile_image'])): ?>
                        <img src="<?php echo htmlspecialchars($student['profile_image']); ?>"
                            alt="<?php echo htmlspecialchars($student['first_name']); ?>">
                    <?php else: ?>
                        👨‍🎓
                    <?php endif; ?>
                </div>
                <span class="status-badge">🟢 <?php echo ucfirst($student['status'] ?? 'Active'); ?></span>
            </div>

            <h1><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></h1>
            <div class="student-id">🎫 รหัส: <?php echo htmlspecialchars($student['student_code']); ?></div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-icon">🏛️</div>
                    <div class="info-content">
                        <div class="info-label">คณะ</div>
                        <div class="info-value"><?php echo htmlspecialchars($student['faculty'] ?: '-'); ?></div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">📚</div>
                    <div class="info-content">
                        <div class="info-label">สาขาวิชา</div>
                        <div class="info-value"><?php echo htmlspecialchars($student['major'] ?: '-'); ?></div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">📅</div>
                    <div class="info-content">
                        <div class="info-label">ชั้นปี</div>
                        <div class="info-value">ปี <?php echo htmlspecialchars($student['year_level'] ?: '-'); ?></div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">📧</div>
                    <div class="info-content">
                        <div class="info-label">อีเมล</div>
                        <div class="info-value"><?php echo htmlspecialchars($student['email'] ?: '-'); ?></div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">📱</div>
                    <div class="info-content">
                        <div class="info-label">โทรศัพท์</div>
                        <div class="info-value"><?php echo htmlspecialchars($student['phone'] ?: '-'); ?></div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">⭐</div>
                    <div class="info-content">
                        <div class="info-label">เกรดเฉลี่ย (GPA)</div>
                        <div class="info-value"><?php echo number_format($student['gpa'] ?? 0, 2); ?></div>
                    </div>
                </div>
            </div>

            <div class="button-group">
                <a href="edit_profile.php?id=<?php echo $studentId; ?>" class="btn btn-primary">
                    <span>✏️</span>
                    <span>แก้ไขข้อมูล</span>
                </a>
                <a href="index.php" class="btn btn-secondary">
                    <span>🏠</span>
                    <span>หน้าแรก</span>
                </a>
            </div>
        <?php else: ?>
            <div class="no-data">
                <p style="font-size:3em;margin-bottom:20px;">📭</p>
                <p>❌ ไม่พบข้อมูลนักศึกษา</p>
                <p style="color:#888;margin:10px 0;">กรุณาตั้งค่าฐานข้อมูลก่อน</p>
                <br>
                <a href="setup.php" class="btn btn-primary">🔧 ตั้งค่าฐานข้อมูล</a>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>