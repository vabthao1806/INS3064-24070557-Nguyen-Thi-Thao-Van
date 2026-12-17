<?php
/* =========================================================
   1. KHAI BÁO DỮ LIỆU CÁ NHÂN (PHP VARIABLES)
   ========================================================= */
$fullName   = "Nguyễn Thị Thảo Vân";
$studentId  = "24070123"; // Thay bằng mã sinh viên thật của bạn
$major      = "Management Information Systems (MIS)";
$university = "Vietnam National University - International School (VNU-IS)";

// Yêu cầu: Nối chuỗi (String concatenation) - Chỗ thứ 1
$headline = $fullName . " — " . $major . " Student";

// Tiểu sử ngắn (2-3 câu)
$bio = "Hello! I am currently a sophomore majoring in Management Information Systems at VNU-IS. "
     . "I am passionate about business operations, data analysis, and bridging the gap between technology and management. "
     . "In my free time, I enjoy learning Chinese and working on creative projects.";

// Ảnh đại diện (Placeholder dùng dịch vụ tạo avatar theo tên hoặc link ảnh bất kỳ)
$avatarUrl = "https://ui-avatars.com/api/?name=Thao+Van&size=150&background=2b6cb0&color=fff&bold=true";

// Lịch sử học vấn (Ít nhất 2 mục)
$education = [
    [
        "school" => $university,
        "degree" => "Bachelor of Management Information Systems",
        "year"   => "2024 – Present"
    ],
    [
        "school" => "High School for Gifted Students", // Thay bằng tên trường THPT của bạn
        "degree" => "High School Diploma",
        "year"   => "2021 – 2024"
    ]
];

// Kỹ năng chuyên môn (Ít nhất 4 kỹ năng + mức độ thành thạo)
$skills = [
    ["name" => "SQL & Database Design", "level" => "Intermediate"],
    ["name" => "HTML5 & CSS3",          "level" => "Intermediate"],
    ["name" => "PHP Basics",            "level" => "Beginner"],
    ["name" => "Business Analysis",     "level" => "Intermediate"],
    ["name" => "Mandarin Chinese (HSK 4)", "level" => "Intermediate"]
];

// Sở thích cá nhân (Ít nhất 3 mục)
$hobbies = [
    "🧶 Hand-knitting & DIY crafts",
    "🏋️ Gym & fitness workouts",
    "🇨🇳 Studying Chinese language & culture",
    "📊 Exploring business case studies"
];

// Thiết lập múi giờ Việt Nam để hàm date() hiển thị đúng giờ hiện tại
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Yêu cầu: Nội suy biến (Variable interpolation) - Chỗ thứ 2
$footerNote = "Portfolio created by $fullName (ID: $studentId)";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $fullName ?> - Personal Portfolio</title>
    <style>
        /* =========================================================
           2. CSS STYLING (KHÔNG DÙNG FRAMEWORK NGOÀI)
           ========================================================= */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f8;
            color: #2d3748;
            line-height: 1.6;
            padding: 30px 15px;
        }
        .container {
            max-width: 820px;
            margin: 0 auto;
        }
        /* Header Profile Card */
        header.profile-card {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: #ffffff;
            padding: 35px 30px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 24px;
        }
        .avatar {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            border: 4px solid #ffffff;
            margin-bottom: 15px;
            object-fit: cover;
        }
        header h1 {
            font-size: 28px;
            margin-bottom: 6px;
        }
        .student-badge {
            display: inline-block;
            background-color: rgba(255, 255, 255, 0.2);
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 14px;
            margin-bottom: 15px;
        }
        .bio {
            max-width: 650px;
            margin: 0 auto;
            font-size: 15px;
            color: #e2e8f0;
        }
        /* Card Sections */
        section.card {
            background: #ffffff;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            margin-bottom: 20px;
        }
        section.card h2 {
            color: #1e3a8a;
            font-size: 20px;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }
        /* Education Items */
        .edu-item {
            margin-bottom: 15px;
            padding-left: 14px;
            border-left: 3px solid #3b82f6;
        }
        .edu-item:last-child {
            margin-bottom: 0;
        }
        .edu-school {
            font-weight: bold;
            font-size: 16px;
            color: #1a202c;
        }
        .edu-meta {
            font-size: 14px;
            color: #718096;
        }
        /* Skills Grid */
        .skills-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
        }
        .skill-item {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 12px 15px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .skill-level {
            font-size: 12px;
            font-weight: bold;
            padding: 3px 8px;
            border-radius: 6px;
            background-color: #dbeafe;
            color: #1e40af;
        }
        /* Hobbies List */
        ul.hobbies-list {
            list-style-type: none;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 10px;
        }
        ul.hobbies-list li {
            background-color: #f8fafc;
            padding: 10px 14px;
            border-radius: 8px;
            border-left: 3px solid #10b981;
        }
        /* Footer */
        footer {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: #64748b;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- 3. PHẦN GIỚI THIỆU CHUNG -->
    <header class="profile-card">
        <img src="<?= $avatarUrl ?>" alt="Profile Photo" class="avatar">
        <h1><?= $headline ?></h1>
        <div class="student-badge">Student ID: <?= $studentId ?></div>
        <p class="bio"><?= $bio ?></p>
    </header>

    <main>
        <!-- 4. LỊCH SỬ HỌC VẤN -->
        <section class="card">
            <h2>🎓 Education History</h2>
            <?php foreach ($education as $edu): ?>
                <div class="edu-item">
                    <div class="edu-school"><?= $edu['school'] ?></div>
                    <div class="edu-meta"><?= $edu['degree'] ?> | <?= $edu['year'] ?></div>
                </div>
            <?php endforeach; ?>
        </section>

        <!-- 5. KỸ NĂNG CHUYÊN MÔN -->
        <section class="card">
            <h2>💻 Technical Skills</h2>
            <div class="skills-list">
                <?php foreach ($skills as $skill): ?>
                    <div class="skill-item">
                        <span><?= $skill['name'] ?></span>
                        <span class="skill-level"><?= $skill['level'] ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- 6. SỞ THÍCH CÁ NHÂN -->
        <section class="card">
            <h2>✨ Hobbies & Interests</h2>
            <ul class="hobbies-list">
                <?php foreach ($hobbies as $hobby): ?>
                    <li><?= $hobby ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>

    <!-- 7. CHÂN TRANG VỚI TIMESTAMP ĐỘNG -->
    <footer>
        <p><?= $footerNote ?></p>
        <p>Last updated: <?= date('d M Y, H:i') ?></p>
    </footer>
</div>

</body>
</html>