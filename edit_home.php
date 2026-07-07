<?php
require_once 'config.php';

// Handle form submission
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings = [
        'site_title' => $_POST['site_title'] ?? '',
        'site_subtitle' => $_POST['site_subtitle'] ?? '',
        'site_description' => $_POST['site_description'] ?? '',
        'site_content' => $_POST['site_content'] ?? '',
        'footer_text' => $_POST['footer_text'] ?? ''
    ];

    $success = true;
    foreach ($settings as $key => $value) {
        if (!updateSiteSetting($key, $value)) {
            $success = false;
        }
    }

    if ($success) {
        $message = '✅ บันทึกการเปลี่ยนแปลงเรียบร้อยแล้ว!';
        $messageType = 'success';
    } else {
        $message = '❌ เกิดข้อผิดพลาดในการบันทึก';
        $messageType = 'error';
    }
}

// Get current settings
$settings = getSiteSettings();
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขหน้าแรก</title>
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
            max-width: 700px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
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

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-family: 'Prompt', sans-serif;
            font-size: 1em;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 18px;
            border: none;
            border-radius: 12px;
            font-family: 'Prompt', sans-serif;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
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

        .form-hint {
            font-size: 0.85em;
            color: #888;
            margin-top: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <a href="index.php" class="back-btn">
                <span>←</span>
                <span>กลับหน้าแรก</span>
            </a>
            <span class="page-title">🏠 แก้ไขหน้าแรก</span>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>⚙️ ตั้งค่าหน้าแรก</h2>
                <p>แก้ไขข้อความและเนื้อหาต่างๆ ที่แสดงบนหน้าแรก</p>
            </div>

            <?php if ($message): ?>
                <div class="message <?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="site_title">📝 หัวข้อหลัก (Title)</label>
                    <input type="text" id="site_title" name="site_title"
                        value="<?php echo htmlspecialchars($settings['site_title'] ?? ''); ?>"
                        placeholder="เช่น ยินดีต้อนรับ">
                </div>

                <div class="form-group">
                    <label for="site_subtitle">📌 หัวข้อรอง (Subtitle)</label>
                    <input type="text" id="site_subtitle" name="site_subtitle"
                        value="<?php echo htmlspecialchars($settings['site_subtitle'] ?? ''); ?>"
                        placeholder="เช่น Welcome to Student Information System">
                </div>

                <div class="form-group">
                    <label for="site_description">🌟 คำอธิบายในกล่องไฮไลท์</label>
                    <textarea id="site_description" name="site_description"
                        placeholder="คำอธิบายที่จะแสดงในกล่องสีม่วง"><?php echo htmlspecialchars($settings['site_description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="site_content">📄 เนื้อหาหลัก</label>
                    <textarea id="site_content" name="site_content"
                        placeholder="เนื้อหาที่จะแสดงด้านล่างกล่องไฮไลท์"><?php echo htmlspecialchars($settings['site_content'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="footer_text">🔖 ข้อความ Footer</label>
                    <input type="text" id="footer_text" name="footer_text"
                        value="<?php echo htmlspecialchars($settings['footer_text'] ?? ''); ?>"
                        placeholder="เช่น © 2026 Workshop Project">
                    <p class="form-hint">ข้อความที่แสดงด้านล่างสุดของหน้า</p>
                </div>

                <button type="submit" class="btn-submit">
                    💾 บันทึกการเปลี่ยนแปลง
                </button>
            </form>
        </div>
    </div>
</body>

</html>