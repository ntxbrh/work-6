<?php
require_once 'config.php';

// Get site settings from database
$settings = getSiteSettings();
$title = $settings['site_title'] ?? 'ยินดีต้อนรับ';
$subtitle = $settings['site_subtitle'] ?? 'Welcome to Student Information System';
$description = $settings['site_description'] ?? '';
$content = $settings['site_content'] ?? '';
$footer = $settings['footer_text'] ?? '';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าแรก - <?php echo htmlspecialchars($title); ?></title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-x: hidden;
            padding: 20px;
        }
        
        /* Quick Menu Bar - Always visible */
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
            color: #667eea;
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
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            transform: translateY(-2px);
        }
        
        .menu-link.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        
        /* Particles */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }
        
        .particle {
            position: absolute;
            width: 10px;
            height: 10px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            animation: float 15s infinite;
        }
        
        .particle:nth-child(1) { left: 10%; animation-delay: 0s; animation-duration: 20s; }
        .particle:nth-child(2) { left: 20%; animation-delay: 2s; animation-duration: 25s; }
        .particle:nth-child(3) { left: 30%; animation-delay: 4s; animation-duration: 18s; }
        .particle:nth-child(4) { left: 40%; animation-delay: 1s; animation-duration: 22s; }
        .particle:nth-child(5) { left: 50%; animation-delay: 3s; animation-duration: 19s; }
        .particle:nth-child(6) { left: 60%; animation-delay: 5s; animation-duration: 21s; }
        .particle:nth-child(7) { left: 70%; animation-delay: 2s; animation-duration: 24s; }
        .particle:nth-child(8) { left: 80%; animation-delay: 4s; animation-duration: 17s; }
        
        @keyframes float {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100vh) rotate(720deg); opacity: 0; }
        }
        
        .container {
            background: rgba(255, 255, 255, 0.95);
            padding: 60px 50px;
            border-radius: 24px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.3);
            text-align: center;
            max-width: 650px;
            position: relative;
            z-index: 1;
            margin-top: 80px;
            animation: slideUp 0.8s ease-out;
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .logo {
            font-size: 5em;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }
        
        h1 {
            color: #333;
            font-size: 2.8em;
            margin-bottom: 15px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .subtitle {
            color: #888;
            font-size: 1.1em;
            margin-bottom: 30px;
            font-weight: 400;
        }
        
        p {
            color: #555;
            font-size: 1.2em;
            line-height: 1.9;
            margin-bottom: 40px;
        }
        
        .highlight {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.2), rgba(118, 75, 162, 0.2));
            padding: 20px 30px;
            border-radius: 16px;
            margin-bottom: 40px;
            border-left: 4px solid #667eea;
        }
        
        .highlight p {
            margin-bottom: 0;
            font-size: 1.1em;
        }
        
        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 18px 45px;
            text-decoration: none;
            border-radius: 50px;
            font-size: 1.2em;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        
        .nav-link:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
        }
        
        .footer {
            margin-top: 40px;
            color: #aaa;
            font-size: 0.9em;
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
            
            .container {
                margin: 100px 20px 20px;
                padding: 40px 30px;
            }
            
            h1 { font-size: 2em; }
            .logo { font-size: 4em; }
        }
    </style>
</head>
<body>
    <!-- Quick Menu Bar - Always Visible -->
    <div class="quick-menu">
        <div class="menu-logo">🎓 ระบบนักศึกษา</div>
        <div class="menu-links">
            <a href="index.php" class="menu-link active">
                <span>🏠</span>
                <span>หน้าแรก</span>
            </a>
            <a href="edit_home.php" class="menu-link">
                <span>⚙️</span>
                <span>แก้ไขหน้าแรก</span>
            </a>
            <a href="students.php" class="menu-link">
                <span>👥</span>
                <span>จัดการนักศึกษา</span>
            </a>
            <a href="profile.php" class="menu-link">
                <span>👤</span>
                <span>ดูโปรไฟล์</span>
            </a>
        </div>
    </div>

    <!-- Particles -->
    <div class="particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <div class="container">
        <div class="logo">🎓</div>
        
        <h1><?php echo htmlspecialchars($title); ?></h1>
        <p class="subtitle"><?php echo htmlspecialchars($subtitle); ?></p>
        
        <div class="highlight">
            <p>🌟 <?php echo nl2br(htmlspecialchars($description)); ?></p>
        </div>
        
        <p><?php echo nl2br(htmlspecialchars($content)); ?></p>
        
        <a href="profile.php" class="nav-link">
            <span>👤</span>
            <span>ดูข้อมูลนักศึกษา</span>
        </a>
        
        <div class="footer">
            <p><?php echo htmlspecialchars($footer); ?></p>
        </div>
    </div>
</body>
</html>