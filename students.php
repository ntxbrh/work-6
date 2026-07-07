<?php
require_once 'config.php';

// Handle delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    if (deleteStudent(intval($_GET['delete']))) {
        header("Location: students.php?msg=deleted");
        exit;
    }
}

// Get all students
$students = getAllStudents();

// Check for messages
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการนักศึกษา - Student Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Prompt', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 1000px;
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
            color: #667eea;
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

        .add-btn {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 12px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(17, 153, 142, 0.4);
        }

        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(17, 153, 142, 0.5);
        }

        .card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.25);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px dashed #eee;
            flex-wrap: wrap;
            gap: 15px;
        }

        .card-header h2 {
            color: #333;
            font-size: 1.5em;
        }

        .stats {
            display: flex;
            gap: 20px;
        }

        .stat-item {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            padding: 10px 20px;
            border-radius: 12px;
            text-align: center;
        }

        .stat-value {
            font-size: 1.5em;
            font-weight: 700;
            color: #667eea;
        }

        .stat-label {
            font-size: 0.8em;
            color: #888;
        }

        .message {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .student-list {
            display: grid;
            gap: 15px;
        }

        .student-card {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .student-card:hover {
            background: white;
            border-color: #667eea;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.15);
        }

        .student-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.8em;
            flex-shrink: 0;
        }

        .student-info {
            flex-grow: 1;
        }

        .student-name {
            font-size: 1.2em;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .student-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            color: #666;
            font-size: 0.9em;
        }

        .student-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .student-actions {
            display: flex;
            gap: 10px;
        }

        .btn-action {
            padding: 10px 18px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.9em;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-view {
            background: #e3f2fd;
            color: #1976d2;
        }

        .btn-view:hover {
            background: #1976d2;
            color: white;
        }

        .btn-edit {
            background: #fff3e0;
            color: #f57c00;
        }

        .btn-edit:hover {
            background: #f57c00;
            color: white;
        }

        .btn-delete {
            background: #ffebee;
            color: #d32f2f;
        }

        .btn-delete:hover {
            background: #d32f2f;
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 50px;
            color: #888;
        }

        .empty-state .icon {
            font-size: 4em;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .student-card {
                flex-direction: column;
                text-align: center;
            }

            .student-actions {
                width: 100%;
                justify-content: center;
            }

            .student-meta {
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <a href="index.php" class="back-btn">
                <span>←</span>
                <span>หน้าแรก</span>
            </a>
            <span class="page-title">👥 จัดการนักศึกษา</span>
            <a href="edit_profile.php" class="add-btn">
                <span>➕</span>
                <span>เพิ่มนักศึกษา</span>
            </a>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>📋 รายชื่อนักศึกษาทั้งหมด</h2>
                <div class="stats">
                    <div class="stat-item">
                        <div class="stat-value">
                            <?php echo count($students); ?>
                        </div>
                        <div class="stat-label">นักศึกษา</div>
                    </div>
                </div>
            </div>

            <?php if ($msg === 'added'): ?>
                <div class="message success">✅ เพิ่มนักศึกษาใหม่เรียบร้อยแล้ว!</div>
            <?php elseif ($msg === 'deleted'): ?>
                <div class="message success">✅ ลบนักศึกษาเรียบร้อยแล้ว!</div>
            <?php endif; ?>

            <div class="student-list">
                <?php if (empty($students)): ?>
                    <div class="empty-state">
                        <div class="icon">📭</div>
                        <p>ยังไม่มีข้อมูลนักศึกษา</p>
                        <br>
                        <a href="edit_profile.php" class="add-btn" style="display: inline-flex;">
                            <span>➕</span>
                            <span>เพิ่มนักศึกษาคนแรก</span>
                        </a>
                    </div>
                <?php else: ?>
                    <?php foreach ($students as $student): ?>
                        <div class="student-card">
                            <div class="student-avatar">👨‍🎓</div>
                            <div class="student-info">
                                <div class="student-name">
                                    <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                </div>
                                <div class="student-meta">
                                    <span>🎫
                                        <?php echo htmlspecialchars($student['student_code']); ?>
                                    </span>
                                    <span>📚
                                        <?php echo htmlspecialchars($student['major'] ?? '-'); ?>
                                    </span>
                                    <span>📅 ปี
                                        <?php echo htmlspecialchars($student['year_level'] ?? '-'); ?>
                                    </span>
                                    <span>⭐ GPA:
                                        <?php echo number_format($student['gpa'] ?? 0, 2); ?>
                                    </span>
                                </div>
                            </div>
                            <div class="student-actions">
                                <a href="profile.php?id=<?php echo $student['id']; ?>" class="btn-action btn-view">
                                    <span>👁️</span>
                                    <span>ดู</span>
                                </a>
                                <a href="edit_profile.php?id=<?php echo $student['id']; ?>" class="btn-action btn-edit">
                                    <span>✏️</span>
                                    <span>แก้ไข</span>
                                </a>
                                <a href="students.php?delete=<?php echo $student['id']; ?>" class="btn-action btn-delete"
                                    onclick="return confirm('ต้องการลบนักศึกษานี้หรือไม่?')">
                                    <span>🗑️</span>
                                    <span>ลบ</span>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>