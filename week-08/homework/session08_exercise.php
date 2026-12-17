<?php
$errors = [];
$success = false;

$name   = '';
$email  = '';
$age    = '';
$gender = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    // 1. Lấy và làm sạch khoảng trắng thừa
    $name   = trim($_POST['name'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $age    = trim($_POST['age'] ?? '');
    $gender = $_POST['gender'] ?? '';

    // 2. Validate Name: Bắt buộc, 2–50 ký tự, chỉ chứa chữ cái và khoảng trắng
    if ($name === '') {
        $errors[] = "Name is required.";
    } elseif (strlen($name) < 2 || strlen($name) > 50) {
        $errors[] = "Name must be between 2 and 50 characters.";
    } elseif (!preg_match('/^[a-zA-Z\s]+$/', $name)) {
        $errors[] = "Name must contain letters and spaces only.";
    }

    // 3. Validate Email: Bắt buộc, đúng định dạng email
    if ($email === '') {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // 4. Validate Age: Bắt buộc, số nguyên từ 18 đến 100
    if ($age === '') {
        $errors[] = "Age is required.";
    } elseif (filter_var($age, FILTER_VALIDATE_INT) === false) {
        $errors[] = "Age must be a number.";
    } else {
        $ageInt = (int)$age;
        if ($ageInt < 18 || $ageInt > 100) {
            $errors[] = "Age must be between 18 and 100.";
        }
    }

    // 5. Validate Gender: Bắt buộc, thuộc danh sách hợp lệ
    $allowedGenders = ['male', 'female', 'other'];
    if ($gender === '') {
        $errors[] = "Gender is required.";
    } elseif (!in_array($gender, $allowedGenders, true)) {
        $errors[] = "Invalid gender selected.";
    }

    // 6. Nếu không có lỗi -> đánh dấu thành công
    if (empty($errors)) {
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Session 08 - PHP Registration Review</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; line-height: 1.6; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], select { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 10px 18px; background: #0066cc; color: #fff; border: none; cursor: pointer; }
        .error-box { background: #ffe6e6; border: 1px solid #cc0000; color: #990000; padding: 12px; margin-bottom: 20px; }
        .success-box { background: #e6ffed; border: 1px solid #28a745; color: #155724; padding: 15px; margin-bottom: 20px; }
    </style>
</head>
<body>

    <h2>Student Registration Form (Midterm Review)</h2>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <strong>Please fix the following errors:</strong>
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success-box">
            <h3>Registration Successful!</h3>
            <p><strong>Name:</strong> <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Age:</strong> <?= htmlspecialchars($age, ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Gender:</strong> <?= htmlspecialchars(ucfirst($gender), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label for="email">Email Address:</label>
            <input type="text" id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label for="age">Age (18–100):</label>
            <input type="text" id="age" name="age" value="<?= htmlspecialchars($age, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label for="gender">Gender:</label>
            <select id="gender" name="gender">
                <option value="">-- Select Gender --</option>
                <option value="male"   <?= $gender === 'male'   ? 'selected' : '' ?>>Male</option>
                <option value="female" <?= $gender === 'female' ? 'selected' : '' ?>>Female</option>
                <option value="other"  <?= $gender === 'other'  ? 'selected' : '' ?>>Other</option>
            </select>
        </div>

        <button type="submit" name="register">Register</button>
    </form>

</body>
</html>