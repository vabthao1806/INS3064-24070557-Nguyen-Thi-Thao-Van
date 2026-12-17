<?php
session_start();

$errors = [];
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // 1. Kiểm tra Full Name
    if (trim($name) === '') {
        $errors['name'] = 'Full Name is required.';
    }

    // 2. Kiểm tra Email
    if (trim($email) === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // 3. Kiểm tra Password (>= 6 ký tự)
    if (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters.';
    }

    // 4. Kiểm tra Confirm Password
    if ($password !== $confirm_password || $confirm_password === '') {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    // 5. Kiểm tra Age (10 - 100)
    if ($age === '' || !is_numeric($age) || $age < 10 || $age > 100) {
        $errors['age'] = 'Age must be between 10 and 100.';
    }

    // 6. Kiểm tra Gender
    $valid_genders = ['Male', 'Female', 'Other'];
    if (!in_array($gender, $valid_genders)) {
        $errors['gender'] = 'Please select a gender.';
    }

    // Nếu không có lỗi -> Lưu vào Session và chuyển trang
    if (empty($errors)) {
        $_SESSION['registration'] = [
            'name'   => trim($name),
            'email'  => trim($email),
            'age'    => (int)$age,
            'gender' => $gender
        ];
        header('Location: survey.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 1: Registration</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; margin: 40px; }
        .container { max-width: 500px; margin: auto; background: #fff; padding: 25px 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #2c3e50; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: #333; }
        input[type="text"], input[type="email"], input[type="password"], input[type="number"] {
            width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
        }
        .radio-group label { display: inline-block; font-weight: normal; margin-right: 15px; }
        .error { color: #d9534f; font-size: 13px; margin-top: 4px; display: block; }
        button { width: 100%; padding: 12px; background-color: #2c3e50; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; }
        button:hover { background-color: #1a252f; }
    </style>
</head>
<body>
<div class="container">
    <h2>Step 1: User Registration</h2>
    <form method="post" action="register.php" novalidate>
        <div class="form-group">
            <label for="name">Full Name *</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>">
            <?php if (isset($errors['name'])): ?><span class="error"><?= $errors['name'] ?></span><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
            <?php if (isset($errors['email'])): ?><span class="error"><?= $errors['email'] ?></span><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password">Password (min 6 chars) *</label>
            <input type="password" id="password" name="password">
            <?php if (isset($errors['password'])): ?><span class="error"><?= $errors['password'] ?></span><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password *</label>
            <input type="password" id="confirm_password" name="confirm_password">
            <?php if (isset($errors['confirm_password'])): ?><span class="error"><?= $errors['confirm_password'] ?></span><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="age">Age (10 - 100) *</label>
            <input type="number" id="age" name="age" value="<?= htmlspecialchars($age) ?>">
            <?php if (isset($errors['age'])): ?><span class="error"><?= $errors['age'] ?></span><?php endif; ?>
        </div>

        <div class="form-group">
            <label>Gender *</label>
            <div class="radio-group">
                <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
                    <label>
                        <input type="radio" name="gender" value="<?= $g ?>" <?= ($gender === $g) ? 'checked' : '' ?>> <?= $g ?>
                    </label>
                <?php endforeach; ?>
            </div>
            <?php if (isset($errors['gender'])): ?><span class="error"><?= $errors['gender'] ?></span><?php endif; ?>
        </div>

        <button type="submit">Next: Survey &rarr;</button>
    </form>
</div>
</body>
</html>