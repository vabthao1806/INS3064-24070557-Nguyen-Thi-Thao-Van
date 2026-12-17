<?php
session_start();

// Bảo vệ trang: Chưa đăng ký thì đẩy về register.php
if (!isset($_SESSION['registration'])) {
    header('Location: register.php');
    exit;
}

$errors = [];
$language = $_POST['language'] ?? 'PHP';
$experience = $_POST['experience'] ?? '';
$interests = $_POST['interests'] ?? [];

$available_languages = ['PHP', 'JavaScript', 'Python', 'Java', 'C++', 'Other'];
$available_levels = ['Beginner', 'Intermediate', 'Advanced'];
$available_interests = ['Web Development', 'Mobile Apps', 'Data Science', 'Cybersecurity', 'AI/ML'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!in_array($language, $available_languages)) {
        $errors['language'] = 'Please select a valid programming language.';
    }

    if (!in_array($experience, $available_levels)) {
        $errors['experience'] = 'Please select your experience level.';
    }

    if (empty($interests) || !is_array($interests)) {
        $errors['interests'] = 'Please select at least one interest.';
    }

    if (empty($errors)) {
        $_SESSION['survey'] = [
            'language'   => $language,
            'experience' => $experience,
            'interests'  => $interests
        ];
        header('Location: summary.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 2: Developer Survey</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; margin: 40px; }
        .container { max-width: 500px; margin: auto; background: #fff; padding: 25px 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #2c3e50; margin-bottom: 10px; }
        p.subtitle { text-align: center; color: #666; margin-bottom: 20px; font-size: 14px; }
        .form-group { margin-bottom: 18px; }
        label.section-title { display: block; font-weight: bold; margin-bottom: 6px; color: #333; }
        select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .option-list label { display: block; font-weight: normal; margin-bottom: 6px; cursor: pointer; }
        .error { color: #d9534f; font-size: 13px; margin-top: 4px; display: block; }
        button { width: 100%; padding: 12px; background-color: #2c3e50; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; }
        button:hover { background-color: #1a252f; }
    </style>
</head>
<body>
<div class="container">
    <h2>Step 2: Developer Survey</h2>
    <p class="subtitle">Welcome, <strong><?= htmlspecialchars($_SESSION['registration']['name']) ?></strong>! Tell us about your preferences.</p>

    <form method="post" action="survey.php">
        <div class="form-group">
            <label class="section-title" for="language">Favorite Programming Language *</label>
            <select id="language" name="language">
                <?php foreach ($available_languages as $lang): ?>
                    <option value="<?= $lang ?>" <?= ($language === $lang) ? 'selected' : '' ?>><?= $lang ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['language'])): ?><span class="error"><?= $errors['language'] ?></span><?php endif; ?>
        </div>

        <div class="form-group">
            <label class="section-title">Experience Level *</label>
            <div class="option-list">
                <?php foreach ($available_levels as $lvl): ?>
                    <label>
                        <input type="radio" name="experience" value="<?= $lvl ?>" <?= ($experience === $lvl) ? 'checked' : '' ?>> <?= $lvl ?>
                    </label>
                <?php endforeach; ?>
            </div>
            <?php if (isset($errors['experience'])): ?><span class="error"><?= $errors['experience'] ?></span><?php endif; ?>
        </div>

        <div class="form-group">
            <label class="section-title">Interests (Select at least 1) *</label>
            <div class="option-list">
                <?php foreach ($available_interests as $item): ?>
                    <label>
                        <input type="checkbox" name="interests[]" value="<?= $item ?>" <?= in_array($item, $interests) ? 'checked' : '' ?>> <?= $item ?>
                    </label>
                <?php endforeach; ?>
            </div>
            <?php if (isset($errors['interests'])): ?><span class="error"><?= $errors['interests'] ?></span><?php endif; ?>
        </div>

        <button type="submit">Complete &amp; View Summary &rarr;</button>
    </form>
</div>
</body>
</html>